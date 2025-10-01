<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RiwayatPresensiController;



Route::middleware(['guest.siswa'])->group(function(){
    Route::get('/', function () {
        return view('auth.login');
    });
    Route::post('/proseslogin', [AuthController::class, 'proseslogin'] );
    Route::get('/register', [RegisterController::class, 'showRegisterForm'] );
    Route::post('/register', [RegisterController::class, 'register'] );
});

Route::middleware(['auth.siswa'])->group(function(){
    Route::get('/dashboard', [DashboardController::class, 'index'] )->name('index');
    Route::get('/proseslogout', [AuthController::class, 'proseslogout'])->name('siswa.logout');

    // Presensi routes
    Route::get('/presensi', [PresensiController::class, 'index'])->name('presensi.index');
    Route::get('/check-status', [PresensiController::class, 'checkStatus'])->name('presensi.check-status');
    Route::post('/check-location', [PresensiController::class, 'checkLocation'])->name('presensi.check-location');
    Route::post('/submit-presensi', [PresensiController::class, 'submit'])->name('presensi.submit');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Riwayat Presensi routes
    Route::get('/riwayat-presensi', [RiwayatPresensiController::class, 'index'])->name('riwayat-presensi.index');
});

// Admin Authentication Routes
Route::prefix('admin')->group(function(){
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login']);
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
});

// Admin routes (protected by admin authentication)
Route::prefix('admin')->middleware(['auth.admin'])->group(function(){
    Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('admin.register');
    Route::post('/register', [RegisterController::class, 'register'])->name('admin.register.post');
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/attendance-list', [AdminController::class, 'attendanceList'])->name('admin.attendance-list');
    Route::get('/location-settings', [AdminController::class, 'locationSettings'])->name('admin.location-settings');
    Route::post('/update-location', [AdminController::class, 'updateLocation'])->name('admin.update-location');
    Route::get('/export', [AdminController::class, 'exportPage'])->name('admin.export');
    Route::get('/export-attendance', [AdminController::class, 'exportAttendance'])->name('admin.export-attendance');
    Route::post('/toggle-status', [AdminController::class, 'toggleStatus'])->name('admin.toggle-status');
    Route::post('/mark-tidak-hadir', [AdminController::class, 'markTidakHadir'])->name('admin.mark-tidak-hadir');
    Route::post('/mark-hadir', [AdminController::class, 'markHadir'])->name('admin.mark-hadir');
    Route::post('/mark-absent-as-tidak-hadir', [AdminController::class, 'markAbsentAsTidakHadir'])->name('admin.mark-absent-as-tidak-hadir');
    Route::get('/student-attendance-summary', [AdminController::class, 'studentAttendanceSummary'])->name('admin.student-attendance-summary');
    // Student management
    Route::get('/students', [AdminController::class, 'students'])->name('admin.students');
    Route::post('/students/delete', [AdminController::class, 'deleteStudent'])->name('admin.students.delete');
    Route::get('/students/{email}/edit', [AdminController::class, 'editStudent'])->name('admin.students.edit');
    Route::put('/students/{email}', [AdminController::class, 'updateStudent'])->name('admin.students.update');
    // Reset presensi (admin)
    Route::post('/reset/day/{action}', [AdminController::class, 'resetPresensiDay'])->name('admin.reset.day');
    Route::post('/reset/week/{action}', [AdminController::class, 'resetPresensiWeek'])->name('admin.reset.week');
    Route::post('/reset-all-to-zero', [AdminController::class, 'resetAllPresensiToZero'])->name('admin.reset.all-to-zero');

    // Reset logs
    Route::get('/activity-logs', [AdminController::class, 'activityLogs'])->name('admin.activity-logs');
    Route::get('/reset-logs', [AdminController::class, 'resetLogs'])->name('admin.reset-logs');
});
