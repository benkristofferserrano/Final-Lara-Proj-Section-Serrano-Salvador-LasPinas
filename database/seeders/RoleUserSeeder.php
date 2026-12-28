<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class RoleUserSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin Account
        User::updateOrCreate(
            ['email' => 'admin@schoolorg.com'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('Admin@12345'),
                'role' => 'admin',
            ]
        );

        // Create Staff Account
        User::updateOrCreate(
            ['email' => 'staff@schoolorg.com'],
            [
                'name' => 'Organization Staff',
                'password' => Hash::make('Staff@12345'),
                'role' => 'staff',
            ]
        );
    }
}
