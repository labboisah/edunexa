<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Services\RegistrationLimit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use KernelBridge\LicensingClient\Exceptions\KernelBridgeApiException;
use KernelBridge\LicensingClient\Exceptions\KernelBridgeUnavailableException;
use KernelBridge\LicensingClient\Services\DeploymentProfileException;
use KernelBridge\LicensingClient\Services\LicenseCacheService;
use KernelBridge\LicensingClient\Services\LicenseVerificationService;

final class SubscriptionController extends Controller
{
    public function show(LicenseCacheService $licenses, RegistrationLimit $registrationLimits): View
    {
        abort_unless(Auth::user()?->isSuperAdmin(), 403);

        $state = $licenses->state();
        $modules = [];
        foreach ((array) config('entitlement_framework.modules', []) as $slug => $module) {
            $moduleKey = config("entitlement_framework.module_capabilities.{$slug}");
            $modules[] = [
                'slug' => $slug,
                'name' => $module['name'] ?? $slug,
                'description' => $module['description'] ?? '',
                'grant' => is_string($moduleKey) ? $licenses->entitlementDecision($moduleKey) : ['status' => 'malformed'],
                'features' => collect((array) ($module['features'] ?? []))->map(function (array $feature) use ($licenses, $slug): array {
                    $key = 'edunexa.feature.'.$slug.'.'.($feature['key'] ?? '');

                    return [
                        'name' => $feature['name'] ?? $key,
                        'grant' => $licenses->entitlementDecision($key),
                    ];
                })->all(),
            ];
        }

        $locallyCounted = [
            'edunexa.limit.max_administrators', 'edunexa.limit.max_teachers', 'edunexa.limit.max_students',
            'edunexa.limit.max_classes', 'edunexa.limit.max_subjects', 'edunexa.limit.max_programmes', 'edunexa.limit.max_class_subjects',
            'edunexa.limit.max_payments',
        ];
        $limits = [];
        foreach ((array) config('entitlement_framework.limit_capabilities', []) as $key => $definition) {
            $grant = $licenses->limitGrant($key);
            $used = in_array($key, $locallyCounted, true) ? $registrationLimits->usage($key) : null;
            $limits[] = [
                'key' => $key,
                'definition' => $definition,
                'grant' => $grant,
                'used' => $used,
                'remaining' => $used !== null && ($grant['status'] ?? null) === 'finite'
                    ? max(0, (int) $grant['value'] - $used)
                    : null,
            ];
        }

        return view('superadmin.subscription', [
            'state' => $state,
            'licenseStatus' => $licenses->status(),
            'modules' => $modules,
            'limits' => $limits,
        ]);
    }

    public function refresh(LicenseVerificationService $verification): RedirectResponse
    {
        abort_unless(Auth::user()?->isSuperAdmin(), 403);

        try {
            $verification->verify(true);
        } catch (KernelBridgeApiException|KernelBridgeUnavailableException|DeploymentProfileException $exception) {
            return redirect()->route('superadmin.subscription.show')->withErrors([
                'subscription_refresh' => $exception->getMessage(),
            ]);
        }

        return redirect()->route('superadmin.subscription.show')->with('subscription_status', 'Subscription entitlements refreshed from KernelBridge.');
    }
}
