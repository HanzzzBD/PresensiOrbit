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
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Auth;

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
            // Create record only if not exists; safe for concurrent runs
            Presensi::firstOrCreate(
                [
                    'email' => $student->email,
                    'date' => $today,
                ],
                [
                    'kelas' => $student->kelas,
                    'time' => null,
                    'latitude' => null,
                    'longitude' => null,
                    'status' => 'tidak_hadir',
                ]
            );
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
                    'distance_meters' => null,
                    'status' => 'belum_hadir',
                ]);
                $attendance->siswa = $student;
            } else {
                // Calculate distance if not already stored and attendance has coordinates
                if (is_null($attendance->distance_meters) && $attendance->latitude && $attendance->longitude) {
                    $location = \App\Models\Location::first();
                    if ($location) {
                        $distance = \App\Http\Controllers\PresensiController::calculateDistance(
                            $attendance->latitude,
                            $attendance->longitude,
                            $location->latitude,
                            $location->longitude
                        );
                        $attendance->distance_meters = round($distance, 2);
                        // Update the database record
                        $attendance->save();
                    }
                }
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

        // Prepare summary counts (independent of current page)
        $totalHadirCount = $allStudentsWithAttendance->where('status', 'hadir')->count();
        $totalTidakHadirCount = $allStudentsWithAttendance->where('status', 'tidak_hadir')->count();
        $totalBelumHadirCount = $allStudentsWithAttendance->where('status', 'belum_hadir')->count();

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

        return view(
            'admin.attendance-list',
            compact(
                'paginatedAttendances',
                'allStudents',
                'selectedDate',
                'totalHadirCount',
                'totalTidakHadirCount',
                'totalBelumHadirCount'
            )
        );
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

    public function studentAttendanceSummary(Request $request)
    {
        $query = siswa::with(['presensi' => function($q) use ($request) {
            $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
            $endDate = $request->get('end_date', now()->toDateString());
            $q->whereBetween('date', [$startDate, $endDate]);
        }]);

        // Filter by student name
        if ($request->filled('search')) {
            $query->where('nama_lengkap', 'like', '%' . $request->search . '%');
        }

        // Filter by class
        if ($request->filled('kelas')) {
            $query->where('kelas', $request->kelas);
        }

        $students = $query->orderBy('nama_lengkap')->get();

        // Calculate attendance statistics for each student
        $studentsWithStats = $students->map(function ($student) use ($request) {
            $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
            $endDate = $request->get('end_date', now()->toDateString());

            // Calendar weeks in range (unchanged display)
            $start = \Carbon\Carbon::parse($startDate)->startOfWeek(\Carbon\Carbon::THURSDAY);
            $end = \Carbon\Carbon::parse($endDate)->endOfWeek(\Carbon\Carbon::WEDNESDAY);
            $totalWeeks = $start->diffInWeeks($end) + 1;

            // Daily counts (kept for columns)
            $totalDays = \Carbon\Carbon::parse($startDate)->diffInDays(\Carbon\Carbon::parse($endDate)) + 1;

            $hadirCount = $student->presensi->where('status', 'hadir')->count();
            $tidakHadirCount = $student->presensi->where('status', 'tidak_hadir')->count();
            $belumHadirCount = $totalDays - $hadirCount - $tidakHadirCount;

            // Weekly percentage: only weeks that have any record (hadir/tidak_hadir)
            // Convert to base collections/arrays to avoid Eloquent collection merge expecting models
            $weeksPresent = $student->presensi
                ->where('status', 'hadir')
                ->map(function ($p) { return \Carbon\Carbon::parse($p->date)->format('o-W'); })
                ->unique()
                ->values()
                ->all();

            $weeksAbsent = $student->presensi
                ->where('status', 'tidak_hadir')
                ->map(function ($p) { return \Carbon\Carbon::parse($p->date)->format('o-W'); })
                ->unique()
                ->values()
                ->all();

            $weeksWithAnyRecord = count(array_unique(array_merge($weeksPresent, $weeksAbsent)));

            $attendancePercentage = $weeksWithAnyRecord > 0 ? (int) round((count($weeksPresent) / $weeksWithAnyRecord) * 100) : 0;

            return [
                'student' => $student,
                'total_weeks' => (int) $totalWeeks,
                'hadir_count' => $hadirCount,
                'tidak_hadir_count' => $tidakHadirCount,
                'belum_hadir_count' => $belumHadirCount,
                'attendance_percentage' => $attendancePercentage
            ];
        });

        // Global metrics (independent of pagination)
        $totalStudentsCount = $studentsWithStats->count();
        $averageAttendancePercentage = $totalStudentsCount > 0
            ? (int) round($studentsWithStats->avg('attendance_percentage'))
            : 0;
        $above80Count = $studentsWithStats->where('attendance_percentage', '>', 80)->count();
        $below50Count = $studentsWithStats->where('attendance_percentage', '<', 50)->count();

        // Paginate mapped collection
        $perPage = 20;
        $currentPage = request()->get('page', 1);
        $paginatedStudentsWithStats = new \Illuminate\Pagination\LengthAwarePaginator(
            $studentsWithStats->forPage($currentPage, $perPage),
            $studentsWithStats->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        // Get unique classes for filter
        $classes = siswa::distinct()->pluck('kelas')->sort();

        return view(
            'admin.student-attendance-summary',
            compact(
                'paginatedStudentsWithStats',
                'classes',
                'totalStudentsCount',
                'averageAttendancePercentage',
                'above80Count',
                'below50Count'
            )
        );
    }

    public function students(Request $request)
    {
        $query = siswa::query();
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%")
                  ->orWhere('kelas', 'like', "%$search%")
                  ->orWhere('divisi', 'like', "%$search%");
            });
        }
        $students = $query->orderBy('nama_lengkap')->paginate(20);
        return view('admin.students', compact('students'));
    }

    public function deleteStudent(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:siswa,email',
        ]);

        siswa::where('email', $request->email)->delete();

        return redirect()->back()->with('success', 'Siswa berhasil dihapus');
    }

    public function editStudent($email)
    {
        $student = siswa::where('email', $email)->firstOrFail();
        return view('admin.edit-student', compact('student'));
    }

    public function updateStudent(Request $request, $email)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email' => 'required|email|unique:siswa,email,' . $email . ',email',
            'kelas' => 'required|string|max:50',
            'divisi' => 'nullable|in:RPL,TKJ,MM',
            'gender' => 'nullable|in:L,P',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'divisi.in' => 'Divisi harus salah satu dari: RPL, TKJ, MM',
        ]);

        $student = siswa::where('email', $email)->firstOrFail();

        $data = $request->only(['nama_lengkap', 'email', 'kelas', 'divisi', 'gender']);

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists
            if ($student->avatar && file_exists(storage_path('app/public/' . $student->avatar))) {
                unlink(storage_path('app/public/' . $student->avatar));
            }

            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $data['avatar'] = $avatarPath;
        }

        $student->update($data);

        return redirect()->route('admin.students')->with('success', 'Data siswa berhasil diperbarui');
    }

    /**
     * Reset presensi for a specific day based on action.
     * Action: 'hadir' | 'tidak_hadir' | 'belum_hadir'
     * Optional query param: date=YYYY-MM-DD (defaults to today)
     */
    public function resetPresensiDay(string $action, Request $request)
    {
        $allowedActions = ['hadir', 'tidak_hadir', 'belum_hadir'];
        if (!in_array($action, $allowedActions, true)) {
            return redirect()->back()->with('error', 'Aksi reset tidak valid');
        }

        $start = $request->get('start_date');
        $end = $request->get('end_date');

        try {
            if ($start && $end) {
                $startDate = Carbon::parse($start);
                $endDate = Carbon::parse($end);
                $this->applyResetForRange($action, $startDate, $endDate);
                return redirect()->back()->with('success', "Reset presensi (rentang hari) berhasil ({$startDate->toDateString()} s/d {$endDate->toDateString()}): {$action}");
            }

            $date = $request->get('date', now()->toDateString());
            $this->applyResetForRange($action, Carbon::parse($date), Carbon::parse($date));
            return redirect()->back()->with('success', "Reset presensi hari {$date} berhasil: {$action}");
        } catch (\Throwable $e) {
            Log::error('Error resetPresensiDay: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal mereset presensi: ' . $e->getMessage());
        }
    }

    /**
     * Reset presensi for the current week based on action.
     * Action: 'hadir' | 'tidak_hadir' | 'belum_hadir'
     * Week definition aligned with summary (Thu–Wed).
     * Optional query params: start_date, end_date to override range.
     */
    public function resetPresensiWeek(string $action, Request $request)
    {
        $allowedActions = ['hadir', 'tidak_hadir', 'belum_hadir'];
        if (!in_array($action, $allowedActions, true)) {
            return redirect()->back()->with('error', 'Aksi reset tidak valid');
        }

        $start = $request->get('start_date');
        $end = $request->get('end_date');

        if ($start && $end) {
            $startDate = Carbon::parse($start);
            $endDate = Carbon::parse($end);
        } else {
            // Use Thursday to Wednesday week window to match reporting
            $startDate = Carbon::now()->startOfWeek(Carbon::THURSDAY);
            $endDate = Carbon::now()->endOfWeek(Carbon::WEDNESDAY);
        }

        try {
            $this->applyResetForRange($action, $startDate, $endDate);
            return redirect()->back()->with('success', "Reset presensi minggu berhasil ({$startDate->toDateString()} s/d {$endDate->toDateString()}): {$action}");
        } catch (\Throwable $e) {
            Log::error('Error resetPresensiWeek: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal mereset presensi mingguan: ' . $e->getMessage());
        }
    }

    /**
     * Apply reset action for all students within a date range inclusive.
     */
    private function applyResetForRange(string $action, Carbon $startDate, Carbon $endDate): void
    {
        if ($action === 'belum_hadir') {
            if ($startDate->isSameDay($endDate)) {
                // Fill all missing for the single day so Belum Hadir becomes 0
                $dateString = $startDate->toDateString();
                $students = siswa::all();
                foreach ($students as $student) {
                    $existing = Presensi::where('email', $student->email)
                        ->where('date', $dateString)
                        ->first();
                    if (!$existing) {
                        Presensi::create([
                            'email' => $student->email,
                            'date' => $dateString,
                            'kelas' => $student->kelas,
                            'time' => null,
                            'latitude' => null,
                            'longitude' => null,
                            'status' => 'tidak_hadir',
                        ]);
                    }
                }
                return;
            }
            // Range reset (e.g., week or custom range): delete records so total weeks with any record becomes 0
            Presensi::whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])->delete();
            return;
        }

        $students = siswa::all();

        // Iterate dates
        $period = CarbonPeriod::create($startDate->copy()->startOfDay(), '1 day', $endDate->copy()->startOfDay());

        foreach ($period as $date) {
            $dateString = $date->toDateString();
            foreach ($students as $student) {
                $existing = Presensi::where('email', $student->email)
                    ->where('date', $dateString)
                    ->first();

                if (!$existing) {
                    // On reset, do NOT create new records for missing dates
                    continue;
                }

                if ($action === 'hadir') {
                    $existing->update([
                        'status' => 'hadir',
                        'time' => $existing->time ?: now()->toTimeString(),
                        'latitude' => $existing->latitude,
                        'longitude' => $existing->longitude,
                    ]);
                } else { // tidak_hadir
                    $existing->update([
                        'status' => 'tidak_hadir',
                        'time' => null,
                        'latitude' => null,
                        'longitude' => null,
                    ]);
                }
            }
        }
    }

    /**
     * Reset all attendance data to 0 (delete all records)
     * This will completely clear all attendance data
     */
    public function resetAllPresensiToZero(Request $request)
    {
        try {
            // Verify admin password first
            if (!$this->verifyAdminPassword($request)) {
                return redirect()->back()->with('error', 'Password admin salah! Operasi tidak diizinkan.');
            }

            // Get date range if provided
            $startDate = $request->get('start_date');
            $endDate = $request->get('end_date');

            if ($startDate && $endDate) {
                $start = Carbon::parse($startDate);
                $end = Carbon::parse($endDate);

                // Delete records within the specified range
                $deletedCount = Presensi::whereBetween('date', [$start->toDateString(), $end->toDateString()])->delete();

                return redirect()->back()->with('success', "Berhasil menghapus {$deletedCount} data presensi dari {$start->toDateString()} sampai {$end->toDateString()}. Data presensi telah direset menjadi 0.");
            } else {
                // Delete all attendance records
                $deletedCount = Presensi::count();
                Presensi::truncate();

                return redirect()->back()->with('success', "Berhasil menghapus semua data presensi ({$deletedCount} records). Data presensi telah direset menjadi 0.");
            }
        } catch (\Throwable $e) {
            Log::error('Error resetAllPresensiToZero: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal mereset data presensi: ' . $e->getMessage());
        }
    }

    /**
     * Verify admin password for critical operations
     */
    private function verifyAdminPassword(Request $request): bool
    {
        $password = $request->get('admin_password');

        if (!$password) {
            Log::warning('No admin password provided for critical operation');
            return false;
        }

        // Get the current admin user from auth guard
        $admin = Auth::guard('admin')->user();
        if (!$admin) {
            Log::warning('No authenticated admin user found');
            return false;
        }

        $isValid = Hash::check($password, $admin->password);
        Log::info('Admin password verification result: ' . ($isValid ? 'valid' : 'invalid'));

        return $isValid;
    }
}
