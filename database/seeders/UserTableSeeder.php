<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $users = [
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@edunexa.ng',
                'password' => 'SuperAdmin@123',
                'role' => 'superadmin',
                'status' => 'Active',
            ],
            [
                'name' => 'Admin',
                'email' => 'admin@edunexa.ng',
                'password' => 'admin123',
                'role' => 'admin',
                'status' => 'Active',
            ],
            [
                'name' => 'Head',
                'email' => 'head@edunexa.ng',
                'password' => 'head123',
                'role' => 'head',
                'status' => 'Active',
            ],
            [
                'name' => 'Admission Officer',
                'email' => 'admission@edunexa.ng',
                'password' => 'admission123',
                'role' => 'admission_officer',
                'status' => 'Active',
            ],
            [
                'name' => 'Financial Officer',
                'email' => 'finance@edunexa.ng',
                'password' => 'finance123',
                'role' => 'finance_officer',
                'status' => 'Active',
            ],
            [
                'name' => 'Exam Officer',
                'email' => 'exam@edunexa.ng',
                'password' => 'exam123',
                'role' => 'exam_officer',
                'status' => 'Active',
            ],
            [
                'name' => 'Academic Officer',
                'email' => 'academic@edunexa.ng',
                'password' => 'academic123',
                'role' => 'academic_officer',
                'status' => 'Active',
            ],
            [
                'name' => 'Patron',
                'email' => 'patron@edunexa.ng',
                'password' => 'patron123',
                'role' => 'patron',
                'status' => 'Active',
            ],
        ];

        foreach ($users as $userData) {
            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => Hash::make($userData['password']),
                    'role' => $userData['role'],
                    'status' => $userData['status'] ?? 'Active',
                ]
            );

            $user->fill([
                'name' => $userData['name'],
                'role' => $userData['role'],
                'status' => $userData['status'] ?? 'Active',
            ]);
            $user->save();

            if (Schema::hasTable('roles') && Schema::hasTable('model_has_roles')) {
                $role = Role::where('slug', $userData['role'])->first();

                if ($role && ! $user->accessRoles()->where('roles.id', $role->id)->exists()) {
                    $user->accessRoles()->attach($role->id);
                }
            }
        }
    }
}
