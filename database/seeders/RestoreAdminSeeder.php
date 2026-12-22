<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class RestoreAdminSeeder extends Seeder
{
    public function run(): void
    {
        $password = config('services.restore_admin_password');

        if (!$password) {
            throw new RuntimeException('RESTORE_ADMIN_PASSWORD is missing.');
        }

        User::updateOrCreate(
            ['email' => 'admin@restaurant.test'],
            [
                'name' => 'Admin',
                'phone' => '03000000000',
                'password' => Hash::make($password),
                'role' => 'admin',
            ]
        );
    }
}
