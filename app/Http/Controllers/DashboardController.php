<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Presensi;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

class DashboardController extends Controller
{
    public function index(){
        $siswa = Auth::guard('siswa')->user();

        $totalPresensi = 0;
        $presensiHariIni = 0;

        if ($siswa) {
            $totalPresensi = Presensi::where('email', $siswa->email)->count();
            $presensiHariIni = Presensi::where('email', $siswa->email)
                ->whereDate('date', now()->toDateString())
                ->count();
        }

        return view('dashboard.dashboard', compact('totalPresensi', 'presensiHariIni'));
    }
}
