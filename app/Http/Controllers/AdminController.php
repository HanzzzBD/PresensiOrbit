<?php

namespace App\Http\Controllers;

use App\Models\Presensi;
use App\Models\PresensiStatus;
use App\Models\Location;
use App\Models\siswa;
use App\Exports\PresensiExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class AdminController extends Controller
{
    public function dashboard()
    {
        $status = PresensiStatus::first();
        $location = Location::first();
        $totalSiswa = siswa::count();
        $todayAttendance = Presensi::where('date', now()->toDateString())->count();
        $todayHadir = Presensi::where('date', now()->toDateString())->where('status', 'hadir')->count();
        $todayTidakHadir = Presensi::where('date', now()->toDateString())->where('status', 'tidak_hadir')->count();
        
        return view('admin.dashboard', compact('status', 'location', 'totalSiswa', 'todayAttendance', 'todayHadir', 'todayTidakHadir'));
    }

    public function toggleStatus()
    {
        try {
            Log::info('Toggle status started');
            
            $status = PresensiStatus::first();
            if (!$status) {
                Log::error('PresensiStatus not found');
                return response()->json([
                    'success' => false,
                    'message' => 'Status presensi tidak ditemukan'
                ]);
            }
            
            $newStatus = !$status->status;
            Log::info('Current status: ' . ($status->status ? 'true' : 'false') . ', New status: ' . ($newStatus ? 'true' : 'false'));
            
            // If closing attendance, mark absent students as tidak_hadir
            if (!$newStatus) {
                Log::info('Closing attendance, marking absent students');
                $this->markAbsentStudentsAsTidakHadir();
            }
            
            $status->update(['status' => $newStatus]);
            Log::info('Status updated successfully');
            
            return response()->json([
                'success' => true,
                'status' => $status->status,
                'message' => $status->status ? 'Presensi dibuka' : 'Presensi ditutup - Siswa yang tidak hadir otomatis ditandai tidak hadir'
            ]);
        } catch (\Exception $e) {
            Log::error('Error in toggleStatus: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengubah status: ' . $e->getMessage()
            ]);
        }
    }

    private function markAbsentStudentsAsTidakHadir()
    {
        $today = now()->toDateString();
        
        // Get all students
        $allStudents = siswa::all();
        
        foreach ($allStudents as $student) {
            // Check if student already has attendance record for today
            $existingAttendance = Presensi::where('email', $student->email)
                ->where('date', $today)
                ->first();
            
            // If no attendance record exists, mark as tidak_hadir
            if (!$existingAttendance) {
                Presensi::create([
                    'email' => $student->email,
                    'date' => $today,
                    'kelas' => $student->kelas,
                    'time' => null,
                    'latitude' => null,
                    'longitude' => null,
                    'status' => 'tidak_hadir',
                ]);
            }
        }
    }

    public function attendanceList(Request $request)
    {
        $query = Presensi::with('siswa');
        
        // Filter by date
        $selectedDate = $request->filled('date') ? $request->date : now()->toDateString();
        $query->where('date', $selectedDate);
        
        // Filter by student name
        if ($request->filled('search')) {
            $query->whereHas('siswa', function($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $attendances = $query->orderBy('date', 'desc')
                           ->orderBy('time', 'desc')
                           ->get();
        
        // Get all students for alfa marking
        $allStudents = siswa::orderBy('nama_lengkap')->get();
        
        // Create a collection of all students with their attendance status
        $allStudentsWithAttendance = collect();
        
        foreach ($allStudents as $student) {
            $attendance = $attendances->where('email', $student->email)->first();
            
            if (!$attendance) {
                // Student hasn't attended yet, create a placeholder
                $attendance = new Presensi([
                    'email' => $student->email,
                    'date' => $selectedDate,
                    'kelas' => $student->kelas,
                    'time' => null,
                    'latitude' => null,
                    'longitude' => null,
                    'status' => 'belum_hadir',
                ]);
                $attendance->siswa = $student;
            }
            
            $allStudentsWithAttendance->push($attendance);
        }
        
        // Apply search filter to the collection
        if ($request->filled('search')) {
            $allStudentsWithAttendance = $allStudentsWithAttendance->filter(function ($attendance) use ($request) {
                return stripos($attendance->siswa->nama_lengkap, $request->search) !== false;
            });
        }
        
        // Apply status filter to the collection
        if ($request->filled('status')) {
            if ($request->status === 'belum_hadir') {
                $allStudentsWithAttendance = $allStudentsWithAttendance->filter(function ($attendance) {
                    return $attendance->status === 'belum_hadir';
                });
            } else {
                $allStudentsWithAttendance = $allStudentsWithAttendance->filter(function ($attendance) use ($request) {
                    return $attendance->status === $request->status;
                });
            }
        }
        
        // Paginate the collection
        $perPage = 20;
        $currentPage = request()->get('page', 1);
        $paginatedAttendances = new \Illuminate\Pagination\LengthAwarePaginator(
            $allStudentsWithAttendance->forPage($currentPage, $perPage),
            $allStudentsWithAttendance->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );
        
        return view('admin.attendance-list', compact('paginatedAttendances', 'allStudents', 'selectedDate'));
    }

    public function markTidakHadir(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:siswa,email',
            'date' => 'required|date',
        ]);
        $existingTidakHadir = Presensi::where('email', $request->email)
            ->where('date', $request->date)
            ->where('status', 'tidak_hadir')
            ->first();
        if ($existingTidakHadir) {
            return response()->json(['success' => false, 'message' => 'Siswa sudah ditandai sebagai tidak hadir pada tanggal tersebut']);
        }
        $existingAttendance = Presensi::where('email', $request->email)
            ->where('date', $request->date)
            ->first();
        if ($existingAttendance) {
            $existingAttendance->update(['status' => 'tidak_hadir']);
        } else {
            $siswa = siswa::where('email', $request->email)->first();
            Presensi::create([
                'email' => $request->email,
                'date' => $request->date,
                'kelas' => $siswa->kelas,
                'time' => null,
                'latitude' => null,
                'longitude' => null,
                'status' => 'tidak_hadir',
            ]);
        }
        return response()->json(['success' => true, 'message' => 'Siswa berhasil ditandai sebagai tidak hadir']);
    }

    public function markHadir(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:siswa,email',
            'date' => 'required|date',
        ]);

        // Check if already has attendance record
        $existingAttendance = Presensi::where('email', $request->email)
            ->where('date', $request->date)
            ->first();

        if ($existingAttendance) {
            // Update existing record to hadir
            $existingAttendance->update(['status' => 'hadir']);
        } else {
            // Create new hadir record
            $siswa = siswa::where('email', $request->email)->first();
            Presensi::create([
                'email' => $request->email,
                'date' => $request->date,
                'kelas' => $siswa->kelas,
                'time' => now()->toTimeString(),
                'latitude' => null,
                'longitude' => null,
                'status' => 'hadir',
            ]);
        }

        return response()->json(['success' => true, 'message' => 'Siswa berhasil ditandai sebagai hadir']);
    }

    public function locationSettings()
    {
        $location = Location::first();
        return view('admin.location-settings', compact('location'));
    }

    public function updateLocation(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius_meter' => 'required|integer|min:1|max:10000',
        ]);

        $location = Location::first();
        if ($location) {
            $location->update($request->all());
        } else {
            Location::create($request->all());
        }

        return redirect()->back()->with('success', 'Pengaturan lokasi berhasil diperbarui');
    }

    public function exportPage()
    {
        return view('admin.export');
    }

    public function exportAttendance(Request $request)
    {
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        $status = $request->get('status');
        
        $filename = 'presensi_' . date('Y-m-d_H-i-s') . '.xlsx';
        
        if ($startDate && $endDate) {
            $filename = 'presensi_' . $startDate . '_to_' . $endDate . '.xlsx';
        }
        
        if ($status) {
            $filename = 'presensi_' . $status . '_' . date('Y-m-d_H-i-s') . '.xlsx';
        }
        
        return Excel::download(new PresensiExport($startDate, $endDate, $status), $filename);
    }

    public function markAbsentAsTidakHadir(Request $request)
    {
        $date = $request->get('date', now()->toDateString());
        
        // Get all students
        $allStudents = siswa::all();
        $markedCount = 0;
        
        foreach ($allStudents as $student) {
            // Check if student already has attendance record for the date
            $existingAttendance = Presensi::where('email', $student->email)
                ->where('date', $date)
                ->first();
            
            // If no attendance record exists, mark as tidak_hadir
            if (!$existingAttendance) {
                Presensi::create([
                    'email' => $student->email,
                    'date' => $date,
                    'kelas' => $student->kelas,
                    'time' => null,
                    'latitude' => null,
                    'longitude' => null,
                    'status' => 'tidak_hadir',
                ]);
                
                $markedCount++;
            }
        }
        
        return response()->json([
            'success' => true,
            'message' => "Berhasil menandai {$markedCount} siswa sebagai tidak hadir untuk tanggal {$date}"
        ]);
    }
} 