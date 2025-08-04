<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\siswa;
use Illuminate\Support\Facades\Hash;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        siswa::create([
            'email' => 'test@example.com',
            'nama_lengkap' => 'Test User',
            'kelas' => 'XII IPA 1',
            'no_hp' => '08123456789',
            'password' => Hash::make('password123'),
            'remember_token' => '',
        ]);

        siswa::create([
            'email' => 'admin@orbit.com',
            'nama_lengkap' => 'Admin Orbit',
            'kelas' => 'XII IPA 2',
            'no_hp' => '08123456788',
            'password' => Hash::make('admin123'),
            'remember_token' => '',
        ]);

        siswa::create([
            'email' => 'hadrianrangga@gmail.com',
            'nama_lengkap' => 'Hadrian Rangga',
            'kelas' => 'XII IPA 3',
            'no_hp' => '08123456787',
            'password' => Hash::make('password123'),
            'remember_token' => '',
        ]);
    }
}
