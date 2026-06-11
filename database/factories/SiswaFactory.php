<?php

namespace Database\Factories;

use App\Models\siswa;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SiswaFactory extends Factory
{
    protected $model = siswa::class;

    public function definition(): array
    {
        return [
            'email' => fake()->unique()->safeEmail(),
            'nama_lengkap' => fake()->name(),
            'kelas' => fake()->randomElement(['X RPL', 'XI TKJ', 'XII MM']),
            'divisi' => fake()->randomElement(['RPL', 'TKJ', 'MM']),
            'no_hp' => fake()->numerify('08##########'),
            'gender' => fake()->randomElement(['L', 'P']),
            'password' => Hash::make('password'),
            'remember_token' => Str::random(10),
            'avatar' => null,
        ];
    }
}
