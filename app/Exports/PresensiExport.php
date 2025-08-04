<?php

namespace App\Exports;

use App\Models\Presensi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Font;

class PresensiExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate = null, $endDate = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        $query = Presensi::query();

        if ($this->startDate && $this->endDate) {
            $query->whereBetween('date', [$this->startDate, $this->endDate]);
        }

        return $query->orderBy('date', 'desc')->orderBy('time', 'desc')->get();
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
        if ($location) {
            $distance = $this->calculateDistance(
                $presensi->latitude,
                $presensi->longitude,
                $location->latitude,
                $location->longitude
            );
            $distance = round($distance, 2);
        }

        // Format date and time
        $tanggal = date('d/m/Y', strtotime($presensi->date));
        $waktu = date('H:i:s', strtotime($presensi->time));
        $waktuPresensi = date('d/m/Y H:i:s', strtotime($presensi->date . ' ' . $presensi->time));

        return [
            $no++,
            $presensi->email,
            $namaLengkap,
            $kelas,
            $tanggal,
            $waktu,
            $presensi->latitude,
            $presensi->longitude,
            'Hadir',
            $distance,
            $waktuPresensi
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