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
            'name' => 'SMKN 4 Bandung',
            'latitude' => -6.917778, // Example coordinates (Jakarta)
            'longitude' => 107.617778,
            'radius_meter' => 25, // 100 meter radius
        ]);
    }
}
