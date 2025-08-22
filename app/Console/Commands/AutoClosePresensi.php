<?php

namespace App\Console\Commands;

use App\Models\PresensiStatus;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class AutoClosePresensi extends Command
{
    /** @var string */
    protected $signature = 'attendance:auto-close';

    /** @var string */
    protected $description = 'Automatically close presensi and mark absentees at 23:59 if still open';

    public function handle(): int
    {
        try {
            $status = PresensiStatus::first();
            if (!$status) {
                $this->warn('PresensiStatus row not found. Skipping.');
                return 0;
            }

            if ($status->status === false) {
                $this->info('Presensi already closed. Nothing to do.');
                return 0;
            }

            // Close presensi and mark absentees
            // We call the same private logic via the toggle by emulating the close action
            // Toggle will mark absentees when transitioning from open->closed
            $status->update(['status' => false]);

            // Manually mark absentees using controller helper
            // Since method is private, we re-run the same business rule here
            $this->callSilent('attendance:mark-absent-as-alfa', [ 'date' => now()->toDateString() ]);

            $this->info('Presensi closed automatically and absentees marked.');
            Log::info('AutoClosePresensi: Closed and marked absentees at 23:59');
            return 0;
        } catch (\Throwable $e) {
            Log::error('AutoClosePresensi error: '.$e->getMessage());
            $this->error('Error: '.$e->getMessage());
            return 1;
        }
    }
}


