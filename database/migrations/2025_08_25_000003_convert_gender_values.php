<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Convert existing gender values from 'male'/'female' to 'L'/'P'
        DB::statement("UPDATE siswa SET gender = 'L' WHERE gender = 'male'");
        DB::statement("UPDATE siswa SET gender = 'P' WHERE gender = 'female'");
    }

    public function down(): void
    {
        // Convert back from 'L'/'P' to 'male'/'female'
        DB::statement("UPDATE siswa SET gender = 'male' WHERE gender = 'L'");
        DB::statement("UPDATE siswa SET gender = 'female' WHERE gender = 'P'");
    }
};

