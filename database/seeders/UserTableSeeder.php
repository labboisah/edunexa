<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UserTableSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('No user accounts were seeded. Create the first platform superadmin with php artisan edunexa:superadmin:create.');
    }
}
