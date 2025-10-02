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
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->string('admin_email');
            $table->string('admin_name')->nullable();
            $table->enum('action', [
                'update_location',
                'create_student',
                'update_student',
                'delete_student',
                'reset_day',
                'reset_range',
                'reset_all',
            ]);
            $table->enum('entity_type', ['location','siswa','reset'])->nullable();
            $table->string('entity_id')->nullable();
            $table->text('notes')->nullable();
            $table->json('meta_before')->nullable();
            $table->json('meta_after')->nullable();
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};


