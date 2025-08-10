<?php

namespace App\Exports;

use App\Models\Presensi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Font;

class PresensiExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithColumnFormatting
{
    protected $startDate;
    protected $endDate;
    protected $status;

    public function __construct($startDate = null, $endDate = null, $status = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->status = $status;
    }

    public function collection()
    {
        $query = Presensi::query();

        if ($this->startDate && $this->endDate) {
            $query->whereBetween('date', [$this->startDate, $this->endDate]);
        }

        if ($this->status && $this->status !== 'belum_hadir') {
            $query->where('status', $this->status);
        }

        $attendances = $query->orderBy('date', 'desc')->orderBy('time', 'desc')->get();
        
        // If no date range specified, get today's data and include all students
        if (!$this->startDate && !$this->endDate) {
            $today = now()->toDateString();
            $attendances = Presensi::where('date', $today)->get();
            
            // Get all students
            $allStudents = \App\Models\siswa::orderBy('nama_lengkap')->get();
            $allStudentsWithAttendance = collect();
            
            foreach ($allStudents as $student) {
                $attendance = $attendances->where('email', $student->email)->first();
                
                if (!$attendance) {
                    // Student hasn't attended yet, create a placeholder
                    $attendance = new Presensi([
                        'email' => $student->email,
                        'date' => $today,
                        'kelas' => $student->kelas,
                        'time' => null,
                        'latitude' => null,
                        'longitude' => null,
                        'status' => 'belum_hadir',
                    ]);
                }
                
                $allStudentsWithAttendance->push($attendance);
            }
            
            // Handle belum_hadir filter
            if ($this->status === 'belum_hadir') {
                return $allStudentsWithAttendance->filter(function ($attendance) {
                    return $attendance->status === 'belum_hadir';
                });
            }
            
            return $allStudentsWithAttendance;
        }

        // Handle belum_hadir filter for date ranges
        if ($this->status === 'belum_hadir') {
            $today = $this->startDate ?: now()->toDateString();
            $allStudents = \App\Models\siswa::orderBy('nama_lengkap')->get();
            $allStudentsWithAttendance = collect();
            
            foreach ($allStudents as $student) {
                $attendance = $attendances->where('email', $student->email)->first();
                
                if (!$attendance) {
                    // Student hasn't attended yet, create a placeholder
                    $attendance = new Presensi([
                        'email' => $student->email,
                        'date' => $today,
                        'kelas' => $student->kelas,
                        'time' => null,
                        'latitude' => null,
                        'longitude' => null,
                        'status' => 'belum_hadir',
                    ]);
                    $allStudentsWithAttendance->push($attendance);
                }
            }
            
            return $allStudentsWithAttendance;
        }

        return $attendances;
    }

    public function headings(): array
    {
        return [
            'No',
            'Email Siswa',
            'Nama Lengkap',
            'Kelas',
            'Tanggal',
            'Waktu',
            'Latitude',
            'Longitude',
            'Status',
            'Jarak dari Lokasi (m)',
            'Waktu Presensi'
        ];
    }

    public function map($presensi): array
    {
        static $no = 1;
        
        // Get student name from siswa table
        $siswa = \App\Models\siswa::where('email', $presensi->email)->first();
        $namaLengkap = $siswa ? $siswa->nama_lengkap : 'Tidak ditemukan';
        $kelas = $siswa ? $siswa->kelas : 'Tidak ditemukan';
        
        // Calculate distance from location
        $location = \App\Models\Location::first();
        $distance = 'N/A';
        if ($location && $presensi->latitude && $presensi->longitude) {
            $distance = $this->calculateDistance(
                $presensi->latitude,
                $presensi->longitude,
                $location->latitude,
                $location->longitude
            );
            $distance = round($distance, 2);
        }

        // Format date and time using robust parsing (handles extra spaces, different precisions, or '-')
        $dateString = $presensi->date ? trim((string) $presensi->date) : '';
        $timeString = $presensi->time ? trim((string) $presensi->time) : '';

        $tanggalCarbon = null;
        if ($dateString !== '' && $dateString !== '-' && $dateString !== '0000-00-00') {
            try {
                $tanggalCarbon = Carbon::parse($dateString);
            } catch (\Throwable $e) {
                $tanggalCarbon = null;
            }
        }

        $waktuCarbon = null;
        if ($timeString !== '' && $timeString !== '-' && strtolower($timeString) !== 'n/a') {
            try {
                // Try generic parse first
                $waktuCarbon = Carbon::parse($timeString);
            } catch (\Throwable $e) {
                // Fallbacks for strict formats
                foreach (['H:i:s.u', 'H:i:s', 'H:i'] as $fmt) {
                    try {
                        $waktuCarbon = Carbon::createFromFormat($fmt, $timeString);
                        break;
                    } catch (\Throwable $ignore) {}
                }
            }
        }

        $waktuPresensiCarbon = null;
        if ($tanggalCarbon && $waktuCarbon) {
            try {
                $waktuPresensiCarbon = Carbon::parse($tanggalCarbon->toDateString().' '.$waktuCarbon->format('H:i:s'));
            } catch (\Throwable $e) {
                $waktuPresensiCarbon = null;
            }
        }

        // Status text
        $statusText = match($presensi->status) {
            'hadir' => 'Hadir',
            'tidak_hadir' => 'Tidak Hadir',
            'belum_hadir' => 'Belum Hadir',
            default => 'Tidak Diketahui'
        };

        return [
            $no++,
            $presensi->email,
            $namaLengkap,
            $kelas,
            $tanggalCarbon ? ExcelDate::dateTimeToExcel($tanggalCarbon) : null,
            $waktuCarbon ? ExcelDate::dateTimeToExcel($waktuCarbon) : null,
            $presensi->latitude ?? '-',
            $presensi->longitude ?? '-',
            $statusText,
            $distance,
            $waktuPresensiCarbon ? ExcelDate::dateTimeToExcel($waktuPresensiCarbon) : null
        ];
    }

    public function columnFormats(): array
    {
        // Force Indonesian locale in Excel with [$-421]
        return [
            'E' => "[$-421] dd mmmm yyyy",                 // Tanggal
            'F' => "hh:mm:ss \"WIB\"",                   // Jam Presensi + label WIB
            'K' => "[$-421] dd mmmm yyyy hh:mm:ss \"WIB\"", // Waktu Presensi lengkap + label WIB
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Style header row
        $sheet->getStyle('A1:K1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4E73DF'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Style data rows
        $sheet->getStyle('A2:K' . ($sheet->getHighestRow()))->applyFromArray([
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Add borders
        $sheet->getStyle('A1:K' . ($sheet->getHighestRow()))->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ]);

        return $sheet;
    }

    private function calculateDistance($lat1, $lng1, $lat2, $lng2)
    {
        $earthRadius = 6371000; // Earth's radius in meters

        $latDelta = deg2rad($lat2 - $lat1);
        $lngDelta = deg2rad($lng2 - $lng1);

        $a = sin($latDelta / 2) * sin($latDelta / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($lngDelta / 2) * sin($lngDelta / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c; // Distance in meters
    }
} 