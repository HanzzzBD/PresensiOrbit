<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Location;
use App\Models\PresensiStatus;
use Illuminate\Support\Facades\DB;

class PresensiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create default location (Jakarta coordinates)
        if (DB::table('locations')->count() == 0) {
            Location::create([
                'name' => 'SMKN 4 Bandung',
                'latitude' => -6.2088,
                'longitude' => 106.8456,
                'radius_meter' => 100,
            ]);
        }

        // Create default attendance status (closed)
        if (DB::table('presensi_status')->count() == 0) {
            // Use raw SQL to avoid timestamp issues
            DB::statement("INSERT INTO presensi_status (id, status) VALUES (1, 0)");
        }

        $this->command->info('Presensi data seeded successfully!');
    }
} 