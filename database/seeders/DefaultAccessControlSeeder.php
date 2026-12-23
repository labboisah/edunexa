<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DefaultAccessControlSeeder extends Seeder
{
    /**
     * Seed the default database-backed roles, permissions, role grants, and
     * matching legacy user-role assignments through the canonical RBAC sync.
     */
    public function run(): void
    {
        $exitCode = Artisan::call('rbac:sync-legacy', ['--execute' => true]);
        $output = trim(Artisan::output());

        if ($output !== '') {
            $this->command?->line($output);
        }

        if ($exitCode !== 0) {
            throw new RuntimeException('Default access-control seeding failed. Ensure migrations have created the RBAC tables, then run php artisan rbac:sync-legacy --execute for details.');
        }

        $merged = DB::transaction(function (): array {
            $mentor = Role::where('slug', 'mentor')->firstOrFail();
            $patron = Role::where('slug', 'patron')->first();
            $transferred = 0;

            if ($patron) {
                $assignments = DB::table('model_has_roles')->where('role_id', $patron->id)->get(['model_type', 'model_id']);
                foreach ($assignments as $assignment) {
                    $transferred += DB::table('model_has_roles')->insertOrIgnore([
                        'role_id' => $mentor->id,
                        'model_type' => $assignment->model_type,
                        'model_id' => $assignment->model_id,
                    ]);
                }
                DB::table('model_has_roles')->where('role_id', $patron->id)->delete();
                $patron->delete();
            }

            $legacyUsers = User::whereRaw('LOWER(role) = ?', ['patron'])->update(['role' => 'mentor']);

            return ['assignments' => $transferred, 'legacy_users' => $legacyUsers];
        });

        $this->command?->info("Merged {$merged['assignments']} Patron assignments into Mentor, updated {$merged['legacy_users']} legacy user roles, and removed the Patron role.");
    }
}
