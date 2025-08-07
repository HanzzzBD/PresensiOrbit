<?php

namespace App\Console\Commands;

use App\Models\Presensi;
use App\Models\siswa;
use Illuminate\Console\Command;

class MarkAbsentStudentsAsAlfa extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'attendance:mark-absent-as-alfa {date? : The date to mark absent students (default: today)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mark students who have not attended as alfa for a specific date';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $date = $this->argument('date') ?: now()->toDateString();
        
        $this->info("Marking absent students as alfa for date: {$date}");
        
        // Get all students
        $allStudents = siswa::all();
        $markedCount = 0;
        
        foreach ($allStudents as $student) {
            // Check if student already has attendance record for the date
            $existingAttendance = Presensi::where('email', $student->email)
                ->where('date', $date)
                ->first();
            
            // If no attendance record exists, mark as alfa
            if (!$existingAttendance) {
                Presensi::create([
                    'email' => $student->email,
                    'date' => $date,
                    'kelas' => $student->kelas,
                    'time' => null,
                    'latitude' => null,
                    'longitude' => null,
                    'status' => 'tidak_adir',
                ]);
                
                $markedCount++;
                $this->line("Marked {$student->nama_lengkap} ({$student->email}) as alfa");
            }
        }
        
        $this->info("Completed! Marked {$markedCount} students as alfa for {$date}");
        
        return 0;
    }
}
