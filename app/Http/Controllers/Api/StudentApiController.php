<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\RespondsWithApi;
use App\Http\Controllers\Controller;
use App\Models\Presensi;
use App\Models\siswa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentApiController extends Controller
{
    use RespondsWithApi;

    public function dashboard(Request $request): JsonResponse
    {
        /** @var siswa $student */
        $student = $request->user();

        $todayRecord = Presensi::query()
            ->where('email', $student->email)
            ->whereDate('date', now()->toDateString())
            ->first();

        return $this->success([
            'user' => $this->studentPayload($student),
            'summary' => [
                'total_presensi' => Presensi::query()->where('email', $student->email)->count(),
                'presensi_hari_ini' => $todayRecord ? 1 : 0,
            ],
            'today_attendance' => $todayRecord ? $this->attendancePayload($todayRecord) : null,
        ]);
    }

    public function profile(Request $request): JsonResponse
    {
        /** @var siswa $student */
        $student = $request->user();

        return $this->success([
            'user' => $this->studentPayload($student),
        ]);
    }

    public function updateProfile(Request $request): JsonResponse
    {
        /** @var siswa $student */
        $student = $request->user();

        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'kelas' => 'required|string|max:50',
            'divisi' => 'nullable|in:RPL,TKJ,MM',
            'no_hp' => 'required|string|max:15',
            'gender' => 'nullable|in:L,P',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'remove_avatar' => 'nullable|boolean',
        ]);

        $updateData = [
            'nama_lengkap' => $validated['nama_lengkap'],
            'kelas' => $validated['kelas'],
            'divisi' => $validated['divisi'] ?? null,
            'no_hp' => $validated['no_hp'],
            'gender' => $validated['gender'] ?? null,
        ];

        if ($request->hasFile('avatar')) {
            if (!empty($student->avatar) && $this->isNotDefaultAvatar($student->avatar) && Storage::disk('public')->exists($student->avatar)) {
                Storage::disk('public')->delete($student->avatar);
            }

            $updateData['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        if (!$request->hasFile('avatar') && $request->boolean('remove_avatar')) {
            if (!empty($student->avatar) && $this->isNotDefaultAvatar($student->avatar) && Storage::disk('public')->exists($student->avatar)) {
                Storage::disk('public')->delete($student->avatar);
            }

            $updateData['avatar'] = null;
        }

        $student->fill($updateData);
        $student->save();

        return $this->success([
            'user' => $this->studentPayload($student->fresh()),
        ], 'Profil berhasil diperbarui.');
    }

    public function history(Request $request): JsonResponse
    {
        /** @var siswa $student */
        $student = $request->user();

        $query = Presensi::query()->where('email', $student->email);

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        } elseif ($request->filled('start_date')) {
            $query->where('date', '>=', $request->start_date);
        } elseif ($request->filled('end_date')) {
            $query->where('date', '<=', $request->end_date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $records = (clone $query)
            ->orderBy('date', 'desc')
            ->orderBy('time', 'desc')
            ->paginate(20)
            ->withQueryString();

        return $this->success([
            'records' => $records->getCollection()
                ->map(fn (Presensi $presensi) => $this->attendancePayload($presensi))
                ->values(),
            'meta' => $this->paginationMeta($records),
            'stats' => [
                'total_presensi' => (clone $query)->count(),
                'total_hadir' => (clone $query)->where('status', 'hadir')->count(),
                'total_tidak_hadir' => (clone $query)->where('status', 'tidak_hadir')->count(),
            ],
            'filters' => [
                'start_date' => $request->get('start_date'),
                'end_date' => $request->get('end_date'),
                'status' => $request->get('status'),
            ],
        ]);
    }

    private function studentPayload(siswa $student): array
    {
        return [
            'email' => $student->email,
            'nama_lengkap' => $student->nama_lengkap,
            'kelas' => $student->kelas,
            'divisi' => $student->divisi,
            'no_hp' => $student->no_hp,
            'gender' => $student->gender,
            'avatar' => $student->avatar,
            'avatar_url' => $this->avatarUrl($student->avatar),
        ];
    }

    private function attendancePayload(Presensi $presensi): array
    {
        return [
            'id' => $presensi->id,
            'email' => $presensi->email,
            'kelas' => $presensi->kelas,
            'date' => optional($presensi->date)->toDateString(),
            'time' => $this->formatTime($presensi->time),
            'latitude' => $presensi->latitude,
            'longitude' => $presensi->longitude,
            'distance_meters' => $presensi->distance_meters,
            'status' => $presensi->status,
        ];
    }

    private function formatTime(mixed $time): ?string
    {
        if ($time === null) {
            return null;
        }

        return method_exists($time, 'format') ? $time->format('H:i:s') : (string) $time;
    }

    private function avatarUrl(?string $avatar): ?string
    {
        if (!$avatar) {
            return null;
        }

        if (str_contains($avatar, 'assets/img/')) {
            return asset($avatar);
        }

        return asset('storage/'.$avatar);
    }

    private function isNotDefaultAvatar(string $avatar): bool
    {
        return !str_contains($avatar, 'assets/img/');
    }
}
