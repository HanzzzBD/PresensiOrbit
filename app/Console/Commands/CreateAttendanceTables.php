<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateAttendanceTables extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:create-attendance-tables';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create attendance system tables manually';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Creating attendance tables...');

        // Create locations table
        if (!Schema::hasTable('locations')) {
            Schema::create('locations', function ($table) {
                $table->id();
                $table->string('name');
                $table->decimal('latitude', 10, 8);
                $table->decimal('longitude', 11, 8);
                $table->integer('radius_meter');
                $table->timestamps();
            });
            $this->info('Locations table created successfully.');
        } else {
            $this->info('Locations table already exists.');
        }

        // Create presensi table
        if (!Schema::hasTable('presensi')) {
            Schema::create('presensi', function ($table) {
                $table->id();
                $table->string('email');
                $table->string('kelas');
                $table->date('date');
                $table->time('time');
                $table->decimal('latitude', 10, 8);
                $table->decimal('longitude', 11, 8);
                $table->timestamps();
                
                $table->foreign('email')->references('email')->on('siswa')->onDelete('cascade');
                $table->unique(['email', 'date']);
            });
            $this->info('Presensi table created successfully.');
        } else {
            $this->info('Presensi table already exists.');
        }

        // Create presensi_status table
        if (!Schema::hasTable('presensi_status')) {
            Schema::create('presensi_status', function ($table) {
                $table->id();
                $table->boolean('status')->default(false);
                $table->timestamps();
            });
            $this->info('Presensi status table created successfully.');
        } else {
            $this->info('Presensi status table already exists.');
        }

        $this->info('All attendance tables created successfully!');
        $this->info('Please run the seeder manually: php artisan db:seed --class=PresensiSeeder');
    }
}
