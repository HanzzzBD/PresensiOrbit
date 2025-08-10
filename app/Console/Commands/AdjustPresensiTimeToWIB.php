<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class AdjustPresensiTimeToWIB extends Command
{
    protected $signature = 'attendance:adjust-wib';

    protected $description = 'Shift presensi time values by +7 hours to convert legacy UTC data to WIB';

    public function handle(): int
    {
        $this->info('Adjusting presensi time by +7 hours (UTC -> WIB) for status=hadir...');

        $sql = "UPDATE presensi
                SET 
                  date = CASE 
                           WHEN TIME_TO_SEC(time) + 7*3600 >= 86400 
                             THEN DATE_ADD(date, INTERVAL 1 DAY)
                           ELSE date
                         END,
                  time = SEC_TO_TIME( (TIME_TO_SEC(time) + 7*3600) % 86400 )
                WHERE time IS NOT NULL AND status = 'hadir'";

        $affected = DB::statement($sql);

        $this->info('Adjustment executed. Please re-export to verify.');
        return 0;
    }
}

