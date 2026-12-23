<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Programme;
use App\Models\SectionClass;
use App\Models\SectionClassStudentPayment;
use App\Models\SectionClassSubject;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use KernelBridge\LicensingClient\Services\LicenseCacheService;

final class RegistrationLimit
{
    public function __construct(private readonly LicenseCacheService $licenses) {}

    public function register(string $capabilityKey, callable $operation): mixed
    {
        $definition = (array) config("entitlement_framework.limit_capabilities.{$capabilityKey}");
        if ($definition === []) {
            throw new \LogicException("Unknown EduNexa registration limit '$capabilityKey'.");
        }

        $grant = $this->licenses->limitGrant($capabilityKey);
        $status = $grant['status'] ?? 'malformed';
        if ($status === 'unlimited') {
            return $operation();
        }
        if ($status === 'absent') {
            throw ValidationException::withMessages([
                'registration_limit' => 'This subscription does not include a verified usage limit. Refresh the license or ask KernelBridge to correct the plan.',
            ]);
        }
        if ($status === 'disabled') {
            $limit = 0;
        } elseif ($status === 'finite') {
            if (($grant['unit'] ?? null) !== $definition['unit']
                || ($grant['scope'] ?? null) !== $definition['scope']) {
                throw $this->invalidGrant();
            }
            $value = $grant['value'] ?? null;
            if (! is_numeric($value) || (float) $value < 0 || floor((float) $value) !== (float) $value) {
                throw $this->invalidGrant();
            }
            $limit = (int) $value;
        } else {
            throw $this->invalidGrant();
        }

        return DB::transaction(function () use ($capabilityKey, $limit, $definition, $operation) {
            $now = now();
            DB::table('edunexa_quota_locks')->insertOrIgnore([
                'capability_key' => $capabilityKey,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $lock = DB::table('edunexa_quota_locks')->where('capability_key', $capabilityKey)->lockForUpdate()->first();
            abort_unless($lock, 503, 'Usage limit locking is unavailable. Try again shortly.');

            $used = $this->usage($capabilityKey);
            if ($used >= $limit) {
                throw ValidationException::withMessages([
                    'registration_limit' => "The subscription limit of {$limit} {$definition['unit']} has been reached. Change the plan or remove an unused record before registering another.",
                ]);
            }

            return $operation();
        }, 3);
    }

    public function usage(string $capabilityKey): int
    {
        return match ($capabilityKey) {
            'edunexa.limit.max_administrators' => User::whereHas('accessRoles', fn ($query) => $query->where('slug', 'admin'))->count(),
            'edunexa.limit.max_teachers' => Teacher::count(),
            'edunexa.limit.max_students' => Student::count(),
            'edunexa.limit.max_classes' => SectionClass::count(),
            'edunexa.limit.max_subjects' => Subject::count(),
            'edunexa.limit.max_programmes' => Programme::count(),
            'edunexa.limit.max_class_subjects' => SectionClassSubject::count(),
            'edunexa.limit.max_payments' => Payment::count() + SectionClassStudentPayment::count(),
            default => throw new \LogicException("Unknown EduNexa registration usage counter '$capabilityKey'."),
        };
    }

    private function invalidGrant(): ValidationException
    {
        return ValidationException::withMessages([
            'registration_limit' => 'The subscription usage limit could not be verified. Refresh the license or ask KernelBridge to correct the plan.',
        ]);
    }
}
