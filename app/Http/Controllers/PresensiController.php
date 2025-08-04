<?php

namespace App\Http\Controllers;

use App\Models\Presensi;
use App\Models\PresensiStatus;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PresensiController extends Controller
{
    public function index()
    {
        $status = PresensiStatus::first();
        $location = Location::first();
        
        return view('presensi.index', compact('status', 'location'));
    }

    public function checkStatus()
    {
        $status = PresensiStatus::first();
        return response()->json(['isOpen' => $status->status]);
    }

    public function checkLocation(Request $request)
    {
        $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]);

        $location = Location::first();
        
        if (!$location) {
            return response()->json(['withinRadius' => false, 'message' => 'Lokasi presensi belum dikonfigurasi']);
        }

        $distance = $this->calculateDistance(
            $request->lat,
            $request->lng,
            $location->latitude,
            $location->longitude
        );

        $withinRadius = $distance <= $location->radius_meter;

        return response()->json([
            'withinRadius' => $withinRadius,
            'distance' => round($distance, 2),
            'radius' => $location->radius_meter,
            'message' => $withinRadius ? 'Anda berada dalam area presensi' : 'Anda berada di luar area presensi'
        ]);
    }

    public function submit(Request $request)
    {
        try {
            $request->validate([
                'latitude' => 'required|numeric',
                'longitude' => 'required|numeric',
            ]);

            // Check if attendance is open
            $status = PresensiStatus::first();
            if (!$status->status) {
                return response()->json(['success' => false, 'message' => 'Presensi belum dibuka oleh admin']);
            }

            // Check if already attended today
            $today = now()->toDateString();
            $existingAttendance = Presensi::where('email', Auth::guard('siswa')->user()->email)
                ->where('date', $today)
                ->first();

            if ($existingAttendance) {
                return response()->json(['success' => false, 'message' => 'Anda sudah melakukan presensi hari ini']);
            }

            // Check location
            $location = Location::first();
            if ($location) {
                $distance = $this->calculateDistance(
                    $request->latitude,
                    $request->longitude,
                    $location->latitude,
                    $location->longitude
                );

                if ($distance > $location->radius_meter) {
                    return response()->json(['success' => false, 'message' => 'Anda berada di luar area presensi']);
                }
            }

            // Create attendance record
            Presensi::create([
                'email' => Auth::guard('siswa')->user()->email,
                'date' => $today,
                'kelas' => Auth::guard('siswa')->user()->kelas,
                'time' => now()->toTimeString(),
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
            ]);

            return response()->json(['success' => true, 'message' => 'Presensi berhasil disimpan']);
        } catch (\Exception $e) {
            \Log::error('Error submitting presensi: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan saat mengirim presensi: ' . $e->getMessage()]);
        }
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
