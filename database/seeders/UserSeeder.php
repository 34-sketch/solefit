<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin User
        User::updateOrCreate(
            ['email' => 'admin@solefit.com'],
            [
                'name' => 'Admin User',
                'email' => 'admin@solefit.com',
                'password' => Hash::make('password'),
                'role_id' => Role::ADMIN,
                'email_verified_at' => now(),
            ]
        );

        // Staff User
        User::updateOrCreate(
            ['email' => 'staff@solefit.com'],
            [
                'name' => 'Staff User',
                'email' => 'staff@solefit.com',
                'password' => Hash::make('password'),
                'role_id' => Role::STAFF,
                'email_verified_at' => now(),
            ]
        );

        // Customer User
        User::updateOrCreate(
            ['email' => 'customer@solefit.com'],
            [
                'name' => 'John Doe',
                'email' => 'customer@solefit.com',
                'password' => Hash::make('password'),
                'role_id' => Role::CUSTOMER,
                'email_verified_at' => now(),
            ]
        );
    }
}
