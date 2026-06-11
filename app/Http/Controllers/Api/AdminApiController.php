<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\AdminController as WebAdminController;
use App\Http\Controllers\Api\Concerns\RespondsWithApi;
use App\Http\Controllers\PresensiController;
use App\Models\ActivityLog;
use App\Models\Location;
use App\Models\Presensi;
use App\Models\PresensiStatus;
use App\Models\siswa;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AdminApiController extends WebAdminController
{
    use RespondsWithApi;

    public function dashboard(): JsonResponse
    {
        $status = PresensiStatus::query()->first();
        $location = Location::query()->first();
        $today = now()->toDateString();

        return $this->success([
            'status' => [
                'is_open' => (bool) ($status?->status ?? false),
            ],
            'location' => $location ? $this->locationPayload($location) : null,
            'summary' => [
                'total_siswa' => siswa::query()->count(),
                'today_attendance' => Presensi::query()->where('date', $today)->count(),
                'today_hadir' => Presensi::query()->where('date', $today)->where('status', 'hadir')->count(),
                'today_tidak_hadir' => Presensi::query()->where('date', $today)->where('status', 'tidak_hadir')->count(),
            ],
        ]);
    }

    public function toggleStatus(): JsonResponse
    {
        try {
            $status = PresensiStatus::query()->first();

            if (!$status) {
                return $this->error('Status presensi tidak ditemukan.', 404);
            }

            $newStatus = !$status->status;

            if (!$newStatus) {
                $this->markAbsentStudentsAsTidakHadir();
            }

            $status->update(['status' => $newStatus]);

            return $this->success([
                'status' => [
                    'is_open' => $status->status,
                ],
            ], $status->status ? 'Presensi dibuka.' : 'Presensi ditutup dan siswa yang belum hadir ditandai tidak hadir.');
        } catch (\Throwable $e) {
            Log::error('API toggleStatus error: '.$e->getMessage());

            return $this->error('Terjadi kesalahan saat mengubah status presensi.', 500);
        }
    }

    public function attendanceList(Request $request): JsonResponse
    {
        $query = Presensi::query()->with('siswa');

        $selectedDate = $request->filled('date') ? $request->date : now()->toDateString();
        $query->where('date', $selectedDate);

        if ($request->filled('search')) {
            $query->whereHas('siswa', function ($builder) use ($request): void {
                $builder->where('nama_lengkap', 'like', '%'.$request->search.'%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $attendances = $query
            ->orderBy('date', 'desc')
            ->orderBy('time', 'desc')
            ->get();

        $allStudents = siswa::query()->orderBy('nama_lengkap')->get();
        $allStudentsWithAttendance = collect();

        foreach ($allStudents as $student) {
            $attendance = $attendances->where('email', $student->email)->first();

            if (!$attendance) {
                $attendance = new Presensi([
                    'email' => $student->email,
                    'date' => $selectedDate,
                    'kelas' => $student->kelas,
                    'time' => null,
                    'latitude' => null,
                    'longitude' => null,
                    'distance_meters' => null,
                    'status' => 'belum_hadir',
                ]);
                $attendance->setRelation('siswa', $student);
            } elseif (is_null($attendance->distance_meters) && $attendance->latitude && $attendance->longitude) {
                $location = Location::query()->first();

                if ($location) {
                    $distance = PresensiController::calculateDistance(
                        $attendance->latitude,
                        $attendance->longitude,
                        $location->latitude,
                        $location->longitude
                    );

                    $attendance->distance_meters = round($distance, 2);
                    $attendance->save();
                }
            }

            $allStudentsWithAttendance->push($attendance);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $allStudentsWithAttendance = $allStudentsWithAttendance->filter(function (Presensi $attendance) use ($search): bool {
                return stripos($attendance->siswa->nama_lengkap, $search) !== false;
            });
        }

        if ($request->filled('status')) {
            $allStudentsWithAttendance = $allStudentsWithAttendance->filter(function (Presensi $attendance) use ($request): bool {
                return $attendance->status === $request->status;
            });
        }

        $perPage = (int) $request->get('per_page', 20);
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $paginatedAttendances = new LengthAwarePaginator(
            $allStudentsWithAttendance->forPage($currentPage, $perPage)->values(),
            $allStudentsWithAttendance->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return $this->success([
            'records' => $paginatedAttendances->getCollection()
                ->map(fn (Presensi $attendance) => $this->attendancePayload($attendance))
                ->values(),
            'meta' => $this->paginationMeta($paginatedAttendances),
            'summary' => [
                'hadir' => $allStudentsWithAttendance->where('status', 'hadir')->count(),
                'tidak_hadir' => $allStudentsWithAttendance->where('status', 'tidak_hadir')->count(),
                'belum_hadir' => $allStudentsWithAttendance->where('status', 'belum_hadir')->count(),
            ],
            'filters' => [
                'date' => $selectedDate,
                'search' => $request->get('search'),
                'status' => $request->get('status'),
            ],
        ]);
    }

    public function markTidakHadir(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|email|exists:siswa,email',
            'date' => 'required|date',
        ]);

        $existingTidakHadir = Presensi::query()
            ->where('email', $validated['email'])
            ->where('date', $validated['date'])
            ->where('status', 'tidak_hadir')
            ->first();

        if ($existingTidakHadir) {
            return $this->error('Siswa sudah ditandai sebagai tidak hadir pada tanggal tersebut.', 409);
        }

        $attendance = Presensi::query()
            ->where('email', $validated['email'])
            ->where('date', $validated['date'])
            ->first();

        if ($attendance) {
            $attendance->update(['status' => 'tidak_hadir']);
        } else {
            $student = siswa::query()->where('email', $validated['email'])->firstOrFail();

            $attendance = Presensi::query()->create([
                'email' => $validated['email'],
                'date' => $validated['date'],
                'kelas' => $student->kelas,
                'time' => null,
                'latitude' => null,
                'longitude' => null,
                'status' => 'tidak_hadir',
            ]);
        }

        $attendance->loadMissing('siswa');

        return $this->success([
            'attendance' => $this->attendancePayload($attendance),
        ], 'Siswa berhasil ditandai sebagai tidak hadir.');
    }

    public function markHadir(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|email|exists:siswa,email',
            'date' => 'required|date',
        ]);

        $attendance = Presensi::query()
            ->where('email', $validated['email'])
            ->where('date', $validated['date'])
            ->first();

        if ($attendance) {
            $attendance->update(['status' => 'hadir']);
        } else {
            $student = siswa::query()->where('email', $validated['email'])->firstOrFail();

            $attendance = Presensi::query()->create([
                'email' => $validated['email'],
                'date' => $validated['date'],
                'kelas' => $student->kelas,
                'time' => now()->toTimeString(),
                'latitude' => null,
                'longitude' => null,
                'status' => 'hadir',
            ]);
        }

        $attendance->loadMissing('siswa');

        return $this->success([
            'attendance' => $this->attendancePayload($attendance),
        ], 'Siswa berhasil ditandai sebagai hadir.');
    }

    public function location(): JsonResponse
    {
        $location = Location::query()->first();

        return $this->success([
            'location' => $location ? $this->locationPayload($location) : null,
        ]);
    }

    public function updateLocation(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius_meter' => 'required|integer|min:1|max:10000',
        ]);

        $location = Location::query()->first();
        $before = $location?->toArray();

        if ($location) {
            $location->update($validated);
        } else {
            $location = Location::query()->create($validated);
        }

        try {
            $this->logActivity(
                request: $request,
                action: 'update_location',
                entityType: 'location',
                entityId: (string) $location->id,
                notes: 'Admin memperbarui pengaturan lokasi',
                metaBefore: $before,
                metaAfter: $location->toArray()
            );
        } catch (\Throwable $e) {
            Log::warning('API updateLocation log failed: '.$e->getMessage());
        }

        return $this->success([
            'location' => $this->locationPayload($location->fresh()),
        ], 'Pengaturan lokasi berhasil diperbarui.');
    }

    public function markAbsentAsTidakHadir(Request $request): JsonResponse
    {
        $date = $request->get('date', now()->toDateString());
        $allStudents = siswa::query()->get();
        $markedCount = 0;

        foreach ($allStudents as $student) {
            $existingAttendance = Presensi::query()
                ->where('email', $student->email)
                ->where('date', $date)
                ->first();

            if (!$existingAttendance) {
                Presensi::query()->create([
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

        return $this->success([
            'marked_count' => $markedCount,
            'date' => $date,
        ], "Berhasil menandai {$markedCount} siswa sebagai tidak hadir.");
    }

    public function studentAttendanceSummary(Request $request): JsonResponse
    {
        $query = siswa::query()->with(['presensi' => function ($builder) use ($request): void {
            if ($request->filled('start_date') && $request->filled('end_date')) {
                $builder->whereBetween('date', [$request->start_date, $request->end_date]);
            }
        }]);

        if ($request->filled('search')) {
            $query->where('nama_lengkap', 'like', '%'.$request->search.'%');
        }

        if ($request->filled('kelas')) {
            $query->where('kelas', $request->kelas);
        }

        $students = $query->orderBy('nama_lengkap')->get();

        $studentsWithStats = $students->map(function (siswa $student) use ($request): array {
            if ($request->filled('start_date') && $request->filled('end_date')) {
                $startDate = $request->start_date;
                $endDate = $request->end_date;
            } else {
                $firstPresensi = Presensi::query()->orderBy('date', 'asc')->first();
                $lastPresensi = Presensi::query()->orderBy('date', 'desc')->first();

                if ($firstPresensi && $lastPresensi) {
                    $startDate = optional($firstPresensi->date)->toDateString();
                    $endDate = optional($lastPresensi->date)->toDateString();
                } else {
                    $startDate = now()->startOfMonth()->toDateString();
                    $endDate = now()->toDateString();
                }
            }

            $start = Carbon::parse($startDate)->startOfWeek(Carbon::THURSDAY);
            $end = Carbon::parse($endDate)->endOfWeek(Carbon::WEDNESDAY);
            $totalWeeks = $start->diffInWeeks($end) + 1;
            $totalDays = Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate)) + 1;

            $hadirCount = $student->presensi->where('status', 'hadir')->count();
            $tidakHadirCount = $student->presensi->where('status', 'tidak_hadir')->count();
            $belumHadirCount = $totalDays - $hadirCount - $tidakHadirCount;

            $weeksPresent = $student->presensi
                ->where('status', 'hadir')
                ->map(fn (Presensi $presensi) => Carbon::parse($presensi->date)->format('o-W'))
                ->unique()
                ->values()
                ->all();

            $weeksAbsent = $student->presensi
                ->where('status', 'tidak_hadir')
                ->map(fn (Presensi $presensi) => Carbon::parse($presensi->date)->format('o-W'))
                ->unique()
                ->values()
                ->all();

            $weeksWithAnyRecord = count(array_unique(array_merge($weeksPresent, $weeksAbsent)));
            $attendancePercentage = $weeksWithAnyRecord > 0
                ? (int) round((count($weeksPresent) / $weeksWithAnyRecord) * 100)
                : 0;

            return [
                'student' => $this->studentPayload($student),
                'total_weeks' => (int) $totalWeeks,
                'hadir_count' => $hadirCount,
                'tidak_hadir_count' => $tidakHadirCount,
                'belum_hadir_count' => $belumHadirCount,
                'attendance_percentage' => $attendancePercentage,
            ];
        });

        $perPage = (int) $request->get('per_page', 20);
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $paginatedStudents = new LengthAwarePaginator(
            $studentsWithStats->forPage($currentPage, $perPage)->values(),
            $studentsWithStats->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return $this->success([
            'records' => $paginatedStudents->items(),
            'meta' => $this->paginationMeta($paginatedStudents),
            'summary' => [
                'total_students' => $studentsWithStats->count(),
                'average_attendance_percentage' => $studentsWithStats->count() > 0
                    ? (int) round($studentsWithStats->avg('attendance_percentage'))
                    : 0,
                'above_80_count' => $studentsWithStats->where('attendance_percentage', '>', 80)->count(),
                'below_50_count' => $studentsWithStats->where('attendance_percentage', '<', 50)->count(),
            ],
            'classes' => siswa::query()->distinct()->pluck('kelas')->sort()->values(),
        ]);
    }

    public function students(Request $request): JsonResponse
    {
        $query = siswa::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($builder) use ($search): void {
                $builder->where('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('kelas', 'like', "%{$search}%")
                    ->orWhere('divisi', 'like', "%{$search}%");
            });
        }

        $students = $query->orderBy('nama_lengkap')->paginate((int) $request->get('per_page', 20))->withQueryString();

        return $this->success([
            'records' => $students->getCollection()
                ->map(fn (siswa $student) => $this->studentPayload($student))
                ->values(),
            'meta' => $this->paginationMeta($students),
        ]);
    }

    public function createStudent(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:siswa,email',
            'nama_lengkap' => 'required|string|max:255',
            'kelas' => 'required|string|max:50',
            'divisi' => 'nullable|in:RPL,TKJ,MM',
            'no_hp' => 'nullable|string|max:15',
            'gender' => 'nullable|in:L,P',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $student = siswa::query()->create([
            'email' => $validated['email'],
            'nama_lengkap' => $validated['nama_lengkap'],
            'kelas' => $validated['kelas'],
            'divisi' => $validated['divisi'] ?? null,
            'no_hp' => $validated['no_hp'] ?? null,
            'gender' => $validated['gender'] ?? null,
            'password' => $validated['password'],
            'remember_token' => '',
        ]);

        try {
            $this->logActivity(
                request: $request,
                action: 'create_student',
                entityType: 'siswa',
                entityId: (string) $student->email,
                notes: 'Admin menambahkan siswa baru',
                metaBefore: null,
                metaAfter: Arr::except($student->toArray(), ['password', 'remember_token'])
            );
        } catch (\Throwable $e) {
            Log::warning('API createStudent log failed: '.$e->getMessage());
        }

        return $this->success([
            'student' => $this->studentPayload($student),
        ], 'Siswa berhasil ditambahkan.', 201);
    }

    public function showStudent(string $email): JsonResponse
    {
        $student = siswa::query()->where('email', $email)->firstOrFail();

        return $this->success([
            'student' => $this->studentPayload($student),
        ]);
    }

    public function updateStudent(Request $request, $email): JsonResponse
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email' => 'required|email|unique:siswa,email,'.$email.',email',
            'kelas' => 'required|string|max:50',
            'divisi' => 'nullable|in:RPL,TKJ,MM',
            'no_hp' => 'nullable|string|max:15',
            'gender' => 'nullable|in:L,P',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $student = siswa::query()->where('email', $email)->firstOrFail();
        $before = Arr::except($student->toArray(), ['password', 'remember_token']);

        $data = Arr::only($validated, ['nama_lengkap', 'email', 'kelas', 'divisi', 'no_hp', 'gender']);

        if ($request->hasFile('avatar')) {
            if ($student->avatar && $this->isStorageAvatar($student->avatar) && Storage::disk('public')->exists($student->avatar)) {
                Storage::disk('public')->delete($student->avatar);
            }

            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $student->update($data);

        try {
            $after = Arr::except($student->fresh()->toArray(), ['password', 'remember_token']);
            [$diffBefore, $diffAfter] = $this->onlyChangedFields($before, $after, ['avatar']);

            $this->logActivity(
                request: $request,
                action: 'update_student',
                entityType: 'siswa',
                entityId: (string) $student->email,
                notes: 'Admin memperbarui data siswa',
                metaBefore: $diffBefore,
                metaAfter: $diffAfter
            );
        } catch (\Throwable $e) {
            Log::warning('API updateStudent log failed: '.$e->getMessage());
        }

        return $this->success([
            'student' => $this->studentPayload($student->fresh()),
        ], 'Data siswa berhasil diperbarui.');
    }

    public function destroyStudent(Request $request, string $email): JsonResponse
    {
        $student = siswa::query()->where('email', $email)->firstOrFail();
        $before = Arr::except($student->toArray(), ['password', 'remember_token']);
        $student->delete();

        try {
            $this->logActivity(
                request: $request,
                action: 'delete_student',
                entityType: 'siswa',
                entityId: (string) ($before['email'] ?? $email),
                notes: 'Admin menghapus data siswa',
                metaBefore: $before,
                metaAfter: null
            );
        } catch (\Throwable $e) {
            Log::warning('API destroyStudent log failed: '.$e->getMessage());
        }

        return $this->success(message: 'Siswa berhasil dihapus.');
    }

    public function resetPresensiDay(string $action, Request $request): JsonResponse
    {
        $allowedActions = ['hadir', 'tidak_hadir', 'belum_hadir'];

        if (!in_array($action, $allowedActions, true)) {
            return $this->error('Aksi reset tidak valid.', 422);
        }

        try {
            if ($request->filled('start_date') && $request->filled('end_date')) {
                $startDate = Carbon::parse($request->start_date);
                $endDate = Carbon::parse($request->end_date);
                $affectedBefore = Presensi::query()
                    ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
                    ->count();

                $this->applyResetForRange($action, $startDate, $endDate);
                $affectedAfter = Presensi::query()
                    ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
                    ->count();

                $this->logReset(
                    $request,
                    'reset_range',
                    $startDate,
                    $endDate,
                    max($affectedBefore, $affectedAfter)
                );

                return $this->success([
                    'action' => $action,
                    'start_date' => $startDate->toDateString(),
                    'end_date' => $endDate->toDateString(),
                ], 'Reset presensi rentang tanggal berhasil.');
            }

            $date = Carbon::parse($request->get('date', now()->toDateString()));
            $this->applyResetForRange($action, $date, $date);
            $this->logReset($request, 'reset_day', $date, $date);

            return $this->success([
                'action' => $action,
                'date' => $date->toDateString(),
            ], 'Reset presensi harian berhasil.');
        } catch (\Throwable $e) {
            Log::error('API resetPresensiDay error: '.$e->getMessage());

            return $this->error('Gagal mereset presensi.', 500);
        }
    }

    public function resetPresensiWeek(string $action, Request $request): JsonResponse
    {
        $allowedActions = ['hadir', 'tidak_hadir', 'belum_hadir'];

        if (!in_array($action, $allowedActions, true)) {
            return $this->error('Aksi reset tidak valid.', 422);
        }

        try {
            [$startDate, $endDate] = $this->resolveWeekRange($request);
            $affectedBefore = Presensi::query()
                ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
                ->count();

            $this->applyResetForRange($action, $startDate, $endDate);
            $affectedAfter = Presensi::query()
                ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
                ->count();

            $this->logReset($request, 'reset_range', $startDate, $endDate, max($affectedBefore, $affectedAfter), 'weekly reset');

            return $this->success([
                'action' => $action,
                'start_date' => $startDate->toDateString(),
                'end_date' => $endDate->toDateString(),
            ], 'Reset presensi mingguan berhasil.');
        } catch (\Throwable $e) {
            Log::error('API resetPresensiWeek error: '.$e->getMessage());

            return $this->error('Gagal mereset presensi mingguan.', 500);
        }
    }

    public function resetLogs(Request $request): JsonResponse
    {
        $request->merge([
            'entity_type' => 'reset',
        ]);

        return $this->activityLogs($request);
    }

    public function resetAllPresensiToZero(Request $request): JsonResponse
    {
        try {
            if (!$this->verifyAdminPassword($request)) {
                return $this->error('Password admin salah. Operasi tidak diizinkan.', 403);
            }

            if ($request->filled('start_date') && $request->filled('end_date')) {
                $startDate = Carbon::parse($request->start_date);
                $endDate = Carbon::parse($request->end_date);

                $deletedCount = Presensi::query()
                    ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
                    ->delete();

                $this->logReset($request, 'reset_range', $startDate, $endDate, $deletedCount, 'reset_all_to_zero (range)');

                return $this->success([
                    'deleted_count' => $deletedCount,
                    'start_date' => $startDate->toDateString(),
                    'end_date' => $endDate->toDateString(),
                ], 'Data presensi pada rentang tanggal berhasil dihapus.');
            }

            $deletedCount = Presensi::query()->count();
            Presensi::query()->truncate();
            $this->logReset($request, 'reset_all', null, null, $deletedCount, 'reset_all_to_zero');

            return $this->success([
                'deleted_count' => $deletedCount,
            ], 'Semua data presensi berhasil dihapus.');
        } catch (\Throwable $e) {
            Log::error('API resetAllPresensiToZero error: '.$e->getMessage());

            return $this->error('Gagal mereset seluruh data presensi.', 500);
        }
    }

    public function activityLogs(Request $request): JsonResponse
    {
        $query = ActivityLog::query()->orderByDesc('created_at');

        if ($request->filled('admin')) {
            $query->where(function ($builder) use ($request): void {
                $builder->where('admin_email', 'like', '%'.$request->admin.'%')
                    ->orWhere('admin_name', 'like', '%'.$request->admin.'%');
            });
        }

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('entity_type')) {
            $query->where('entity_type', $request->entity_type);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $logs = $query->paginate((int) $request->get('per_page', 20))->withQueryString();

        return $this->success([
            'records' => $logs->getCollection()
                ->map(fn (ActivityLog $log) => $this->activityLogPayload($log))
                ->values(),
            'meta' => $this->paginationMeta($logs),
        ]);
    }

    private function attendancePayload(Presensi $attendance): array
    {
        $student = $attendance->relationLoaded('siswa') ? $attendance->siswa : $attendance->siswa()->first();
        $date = optional($attendance->date)->toDateString();

        return [
            'id' => $attendance->id,
            'email' => $attendance->email,
            'date' => $date ?: (string) $attendance->date,
            'time' => $attendance->time && method_exists($attendance->time, 'format')
                ? $attendance->time->format('H:i:s')
                : ($attendance->time ? (string) $attendance->time : null),
            'kelas' => $attendance->kelas,
            'latitude' => $attendance->latitude,
            'longitude' => $attendance->longitude,
            'distance_meters' => $attendance->distance_meters,
            'status' => $attendance->status,
            'student' => $student ? $this->studentPayload($student) : null,
        ];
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

    private function locationPayload(Location $location): array
    {
        return [
            'id' => $location->id,
            'name' => $location->name,
            'latitude' => $location->latitude,
            'longitude' => $location->longitude,
            'radius_meter' => $location->radius_meter,
            'created_at' => optional($location->created_at)?->toISOString(),
            'updated_at' => optional($location->updated_at)?->toISOString(),
        ];
    }

    private function activityLogPayload(ActivityLog $log): array
    {
        return [
            'id' => $log->id,
            'admin_email' => $log->admin_email,
            'admin_name' => $log->admin_name,
            'action' => $log->action,
            'entity_type' => $log->entity_type,
            'entity_id' => $log->entity_id,
            'notes' => $log->notes,
            'meta_before' => $log->meta_before,
            'meta_after' => $log->meta_after,
            'ip_address' => $log->ip_address,
            'user_agent' => $log->user_agent,
            'created_at' => optional($log->created_at)?->toISOString(),
        ];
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

    private function isStorageAvatar(?string $avatar): bool
    {
        return $avatar !== null && !str_contains($avatar, 'assets/img/');
    }
}


