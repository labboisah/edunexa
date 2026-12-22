<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class CreateSuperAdmin extends Command
{
    protected $signature = 'edunexa:superadmin:create';

    protected $description = 'Create a superadmin account using interactive prompts';

    public function handle(): int
    {
        foreach (['users', 'roles', 'model_has_roles'] as $table) {
            if (! Schema::hasTable($table)) {
                $this->error("Required table [$table] is missing. Run the database migrations first.");

                return 1;
            }
        }

        $name = trim((string) $this->ask('Superadmin name'));
        while ($name === '') {
            $this->error('Name is required.');
            $name = trim((string) $this->ask('Superadmin name'));
        }

        $email = strtolower(trim((string) $this->ask('Superadmin email')));
        while (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Enter a valid email address.');
            $email = strtolower(trim((string) $this->ask('Superadmin email')));
        }

        if (User::where('email', $email)->exists()) {
            $this->error('A user with that email already exists. No account was created.');

            return 1;
        }

        $password = $this->secret('Superadmin password (at least 8 characters)');
        while (! is_string($password) || strlen($password) < 8) {
            $this->error('Password must contain at least 8 characters.');
            $password = $this->secret('Superadmin password (at least 8 characters)');
        }

        $passwordConfirmation = $this->secret('Confirm password');
        while ($password !== $passwordConfirmation) {
            $this->error('The passwords do not match.');
            $password = $this->secret('Superadmin password (at least 8 characters)');
            $passwordConfirmation = $this->secret('Confirm password');
        }

        $user = DB::transaction(function () use ($name, $email, $password) {
            $role = Role::firstOrCreate(
                ['slug' => 'superadmin'],
                ['name' => 'Super Administrator', 'description' => 'Full access to every database-backed permission']
            );

            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
                'role' => 'superadmin',
            ]);
            $user->forceFill(['status' => 'Active', 'email_verified_at' => now()])->save();

            $user->accessRoles()->sync([$role->id]);

            return $user;
        });

        $this->info("Superadmin account created for {$user->name} ({$user->email}).");

        return 0;
    }
}
