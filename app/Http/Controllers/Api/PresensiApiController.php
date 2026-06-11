<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\RespondsWithApi;
use App\Http\Controllers\Controller;
use App\Http\Controllers\PresensiController;
use App\Models\Location;
use App\Models\Presensi;
use App\Models\PresensiStatus;
use App\Models\siswa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PresensiApiController extends Controller
{
    use RespondsWithApi;

    public function status(): JsonResponse
    {
        $status = PresensiStatus::query()->first();
        $location = Location::query()->first();

        return $this->success([
            'is_open' => (bool) ($status?->status ?? false),
            'location' => $location ? $this->locationPayload($location) : null,
        ]);
    }

    public function checkLocation(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]);

        $location = Location::query()->first();

        if (!$location) {
            return $this->success([
                'within_radius' => false,
                'distance' => null,
                'radius' => null,
            ], 'Lokasi presensi belum dikonfigurasi.');
        }

        $distance = PresensiController::calculateDistance(
            $validated['lat'],
            $validated['lng'],
            $location->latitude,
            $location->longitude
        );

        $withinRadius = $distance <= $location->radius_meter;

        return $this->success([
            'within_radius' => $withinRadius,
            'distance' => round($distance, 2),
            'radius' => $location->radius_meter,
            'location' => $this->locationPayload($location),
        ], $withinRadius ? 'Anda berada dalam area presensi.' : 'Anda berada di luar area presensi.');
    }

    public function submit(Request $request): JsonResponse
    {
        /** @var siswa $student */
        $student = $request->user();

        $validated = $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $status = PresensiStatus::query()->first();
        if (!$status || !$status->status) {
            return $this->error('Presensi belum dibuka oleh admin.', 409);
        }

        $today = now()->toDateString();
        $existingAttendance = Presensi::query()
            ->where('email', $student->email)
            ->whereDate('date', $today)
            ->first();

        if ($existingAttendance) {
            return $this->error('Anda sudah melakukan presensi hari ini.', 409);
        }

        $distance = null;
        $location = Location::query()->first();

        if ($location) {
            $distance = PresensiController::calculateDistance(
                $validated['latitude'],
                $validated['longitude'],
                $location->latitude,
                $location->longitude
            );

            if ($distance > $location->radius_meter) {
                return $this->error('Anda berada di luar area presensi.', 422, [
                    'distance' => round($distance, 2),
                    'radius' => $location->radius_meter,
                ]);
            }
        }

        $attendance = Presensi::query()->create([
            'email' => $student->email,
            'date' => $today,
            'kelas' => $student->kelas,
            'time' => now()->toTimeString(),
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'distance_meters' => $distance ? round($distance, 2) : null,
            'status' => 'hadir',
        ]);

        return $this->success([
            'attendance' => $this->attendancePayload($attendance),
        ], 'Presensi berhasil disimpan.', 201);
    }

    private function locationPayload(Location $location): array
    {
        return [
            'id' => $location->id,
            'name' => $location->name,
            'latitude' => $location->latitude,
            'longitude' => $location->longitude,
            'radius_meter' => $location->radius_meter,
        ];
    }

    private function attendancePayload(Presensi $presensi): array
    {
        return [
            'id' => $presensi->id,
            'email' => $presensi->email,
            'kelas' => $presensi->kelas,
            'date' => optional($presensi->date)->toDateString(),
            'time' => $presensi->time && method_exists($presensi->time, 'format') ? $presensi->time->format('H:i:s') : (string) $presensi->time,
            'latitude' => $presensi->latitude,
            'longitude' => $presensi->longitude,
            'distance_meters' => $presensi->distance_meters,
            'status' => $presensi->status,
        ];
    }
}



