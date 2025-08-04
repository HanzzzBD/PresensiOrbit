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
        Schema::create('presensi_status', function (Blueprint $table) {
            $table->id();
            $table->boolean('status')->default(false); // false = ditutup, true = dibuka
            $table->timestamps();
        });
        
        // Insert default status (closed)
        DB::table('presensi_status')->insert([
            'status' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presensi_status');
    }
};
