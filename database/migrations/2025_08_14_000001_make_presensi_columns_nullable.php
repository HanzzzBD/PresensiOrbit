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
        // No-op: handled by 2025_08_06_045542_update_presensi_table_allow_null_time.php
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No-op: reverse is managed by 2025_08_06_045542_update_presensi_table_allow_null_time.php
    }
};


