<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule tasks (Laravel 11+ style)
Schedule::command('attendance:auto-close')
    ->dailyAt('23:59')
    ->timezone('Asia/Jakarta')
    ->description('Auto-close presensi and mark absentees at 23:59 WIB');
