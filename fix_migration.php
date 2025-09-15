<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    // Check if the migration record already exists
    $exists = DB::table('migrations')
        ->where('migration', '2025_08_03_050952_create_sessions_table')
        ->exists();
    
    if (!$exists) {
        // Insert the migration record
        DB::table('migrations')->insert([
            'migration' => '2025_08_03_050952_create_sessions_table',
            'batch' => 1
        ]);
        echo "Migration record added successfully!\n";
    } else {
        echo "Migration record already exists!\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
