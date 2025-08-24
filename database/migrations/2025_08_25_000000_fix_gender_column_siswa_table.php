<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('siswa', function (Blueprint $table) {
            // Drop the existing gender column
            $table->dropColumn('gender');
        });

        Schema::table('siswa', function (Blueprint $table) {
            // Recreate the gender column with correct enum values
            $table->enum('gender', ['L', 'P'])->nullable()->after('no_hp');
        });
    }

    public function down(): void
    {
        Schema::table('siswa', function (Blueprint $table) {
            // Drop the gender column
            $table->dropColumn('gender');
        });

        Schema::table('siswa', function (Blueprint $table) {
            // Recreate the gender column with original enum values
            $table->enum('gender', ['male', 'female'])->nullable()->after('no_hp');
        });
    }
};

