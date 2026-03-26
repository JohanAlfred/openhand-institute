<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@institute.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '+94712345678',
            'address' => 'Colombo, Sri Lanka',
            'is_active' => true,
        ]);

        // Staff user
        User::create([
            'name' => 'Staff Member',
            'email' => 'staff@institute.com',
            'password' => Hash::make('password123'),
            'role' => 'staff',
            'phone' => '+94712345679',
            'address' => 'Colombo, Sri Lanka',
            'is_active' => true,
        ]);

        // Teacher user
        User::create([
            'name' => 'Teacher User',
            'email' => 'teacher@institute.com',
            'password' => Hash::make('password123'),
            'role' => 'teacher',
            'phone' => '+94712345680',
            'address' => 'Colombo, Sri Lanka',
            'is_active' => true,
        ]);

        // Student user
        User::create([
            'name' => 'Student User',
            'email' => 'student@institute.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'phone' => '+94712345681',
            'address' => 'Colombo, Sri Lanka',
            'is_active' => true,
        ]);

        // Parent user
        User::create([
            'name' => 'Parent User',
            'email' => 'parent@institute.com',
            'password' => Hash::make('password123'),
            'role' => 'parent',
            'phone' => '+94712345682',
            'address' => 'Colombo, Sri Lanka',
            'is_active' => true,
        ]);
    }
}