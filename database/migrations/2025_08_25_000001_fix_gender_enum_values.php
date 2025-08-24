<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Use raw SQL to modify the enum values safely
        DB::statement("ALTER TABLE siswa MODIFY COLUMN gender ENUM('L', 'P') NULL");
    }

    public function down(): void
    {
        // Revert back to original enum values
        DB::statement("ALTER TABLE siswa MODIFY COLUMN gender ENUM('male', 'female') NULL");
    }
};

