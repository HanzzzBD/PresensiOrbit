<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UpdateStatusColumnSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Update status column to use new enum values
        DB::statement("ALTER TABLE presensi MODIFY COLUMN status ENUM('hadir', 'tidak_hadir') DEFAULT 'hadir'");
        
        // Update existing data from 'alfa' to 'tidak_hadir'
        DB::table('presensi')->where('status', 'alfa')->update(['status' => 'tidak_hadir']);
        
        $this->command->info('Status column updated successfully!');
    }
} 