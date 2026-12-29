<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class RoleUserSeeder extends Seeder
{
    public function run(): void
    {
        // Create or update Admin Account
        $admin = User::updateOrCreate(
            ['email' => 'admin@schoolorg.com'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('Admin@12345'),
                'role' => 'admin',
            ]
        );

        // Mark Admin as verified
        $admin->forceFill([
            'email_verified_at' => now(),
        ])->save();

        // Create or update Staff Account
        $staff = User::updateOrCreate(
            ['email' => 'staff@schoolorg.com'],
            [
                'name' => 'Organization Staff',
                'password' => Hash::make('Staff@12345'),
                'role' => 'staff',
            ]
        );

        // Mark Staff as verified
        $staff->forceFill([
            'email_verified_at' => now(),
        ])->save();
    }
}
