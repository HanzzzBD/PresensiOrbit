<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('presensi_new', function (Blueprint $table) {
            $table->id();
            $table->string('email');
            $table->string('kelas');
            $table->date('date');
            $table->time('time')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->enum('status', ['hadir', 'tidak_hadir'])->default('hadir');
            $table->timestamps();
            
            $table->unique(['email', 'date']);
            $table->foreign('email')->references('email')->on('siswa')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presensi_new');
    }
};
