<?php

namespace App\Http\Controllers;

use App\Models\Presensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RiwayatPresensiController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::guard('siswa')->user();
        
        // Filter by date range
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        
        $query = Presensi::where('email', $user->email);
        
        if ($startDate && $endDate) {
            $query->whereBetween('date', [$startDate, $endDate]);
        } elseif ($startDate) {
            $query->where('date', '>=', $startDate);
        } elseif ($endDate) {
            $query->where('date', '<=', $endDate);
        }
        
        // Get presensi records with pagination
        $presensiRecords = $query->orderBy('date', 'desc')
                                ->orderBy('time', 'desc')
                                ->paginate(20);
        
        // Calculate statistics using the same filtered query
        $totalPresensi = $query->count();
        $totalHadir = (clone $query)->where('status', 'hadir')->count();
        $totalTidakHadir = (clone $query)->where('status', 'tidak_hadir')->count();
        
        return view('riwayat-presensi.index', compact(
            'presensiRecords', 
            'totalPresensi', 
            'totalHadir', 
            'totalTidakHadir',
            'startDate',
            'endDate'
        ));
    }
}
