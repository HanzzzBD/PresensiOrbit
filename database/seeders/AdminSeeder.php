<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Super Admin
        Admin::create([
            'name' => 'Super Administrator',
            'email' => 'superadmin@orbit.com',
            'username' => 'superadmin',
            'password' => Hash::make('superadmin123'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        // Create Regular Admin
        Admin::create([
            'name' => 'Administrator',
            'email' => 'admin@orbit.com',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Create Additional Admin
        Admin::create([
            'name' => 'Admin Staff',
            'email' => 'staff@orbit.com',
            'username' => 'staff',
            'password' => Hash::make('staff123'),
            'role' => 'admin',
            'is_active' => true,
        ]);
    }
}
