<?php

namespace App\Http\Controllers;

use App\Models\Presensi;
use App\Models\PresensiStatus;
use App\Models\Location;
use App\Models\siswa;
use App\Exports\PresensiExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class AdminController extends Controller
{
    public function dashboard()
    {
        $status = PresensiStatus::first();
        $location = Location::first();
        $totalSiswa = siswa::count();
        $todayAttendance = Presensi::where('date', now()->toDateString())->count();
        
        return view('admin.dashboard', compact('status', 'location', 'totalSiswa', 'todayAttendance'));
    }

    public function toggleStatus()
    {
        $status = PresensiStatus::first();
        $status->update(['status' => !$status->status]);
        
        return response()->json([
            'success' => true,
            'status' => $status->status,
            'message' => $status->status ? 'Presensi dibuka' : 'Presensi ditutup'
        ]);
    }

    public function attendanceList(Request $request)
    {
        $query = Presensi::with('siswa');
        
        // Filter by date
        if ($request->filled('date')) {
            $query->where('date', $request->date);
        }
        
        // Filter by student name
        if ($request->filled('search')) {
            $query->whereHas('siswa', function($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->search . '%');
            });
        }
        
        $attendances = $query->orderBy('date', 'desc')
                           ->orderBy('time', 'desc')
                           ->paginate(20);
        
        return view('admin.attendance-list', compact('attendances'));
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
        
        $filename = 'presensi_' . date('Y-m-d_H-i-s') . '.xlsx';
        
        if ($startDate && $endDate) {
            $filename = 'presensi_' . $startDate . '_to_' . $endDate . '.xlsx';
        }
        
        return Excel::download(new PresensiExport($startDate, $endDate), $filename);
    }
} 