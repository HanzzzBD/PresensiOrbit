<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Use raw SQL to avoid requiring doctrine/dbal on production
        DB::statement('ALTER TABLE presensi MODIFY `time` TIME NULL');
        DB::statement('ALTER TABLE presensi MODIFY `latitude` DECIMAL(10,8) NULL');
        DB::statement('ALTER TABLE presensi MODIFY `longitude` DECIMAL(11,8) NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('ALTER TABLE presensi MODIFY `time` TIME NOT NULL');
        DB::statement('ALTER TABLE presensi MODIFY `latitude` DECIMAL(10,8) NOT NULL');
        DB::statement('ALTER TABLE presensi MODIFY `longitude` DECIMAL(11,8) NOT NULL');
    }
};


