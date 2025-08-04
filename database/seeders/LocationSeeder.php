<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Location;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Location::create([
            'name' => 'Kantor Orbit',
            'latitude' => -6.2088, // Example coordinates (Jakarta)
            'longitude' => 106.8456,
            'radius_meter' => 100, // 100 meter radius
        ]);
    }
}
