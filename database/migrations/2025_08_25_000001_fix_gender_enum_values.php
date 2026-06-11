<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite' || !Schema::hasColumn('siswa', 'gender')) {
            return;
        }

        // Use raw SQL to modify the enum values safely
        DB::statement("ALTER TABLE siswa MODIFY COLUMN gender ENUM('L', 'P') NULL");
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite' || !Schema::hasColumn('siswa', 'gender')) {
            return;
        }

        // Revert back to original enum values
        DB::statement("ALTER TABLE siswa MODIFY COLUMN gender ENUM('male', 'female') NULL");
    }
};
