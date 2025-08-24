<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CheckTableStructure extends Command
{
    protected $signature = 'table:check {table}';
    protected $description = 'Check table structure';

    public function handle()
    {
        $table = $this->argument('table');
        
        if (!Schema::hasTable($table)) {
            $this->error("Table {$table} does not exist!");
            return 1;
        }

        $columns = Schema::getColumnListing($table);
        $this->info("Columns in table {$table}:");
        
        foreach ($columns as $column) {
            $columnType = Schema::getColumnType($table, $column);
            $this->line("- {$column}: {$columnType}");
        }

        // Check specific column details
        if (in_array('gender', $columns)) {
            $this->info("\nGender column details:");
            $result = DB::select("SHOW COLUMNS FROM {$table} LIKE 'gender'");
            if (!empty($result)) {
                $column = $result[0];
                $this->line("Type: {$column->Type}");
                $this->line("Null: {$column->Null}");
                $this->line("Default: {$column->Default}");
                $this->line("Extra: {$column->Extra}");
            }
        }

        return 0;
    }
}

