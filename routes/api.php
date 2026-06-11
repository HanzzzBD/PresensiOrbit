<?php

use App\Http\Controllers\Api\AdminApiController;
use App\Http\Controllers\Api\AdminAuthApiController;
use App\Http\Controllers\Api\PresensiApiController;
use App\Http\Controllers\Api\StudentApiController;
use App\Http\Controllers\Api\StudentAuthApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('siswa')->group(function () {
    Route::post('/login', [StudentAuthApiController::class, 'login'])->name('api.siswa.login');
    Route::post('/register', [StudentAuthApiController::class, 'registrationDisabled'])->name('api.siswa.register');

    Route::middleware('auth.api:siswa')->group(function () {
        Route::get('/me', [StudentAuthApiController::class, 'me'])->name('api.siswa.me');
        Route::post('/logout', [StudentAuthApiController::class, 'logout'])->name('api.siswa.logout');
        Route::get('/dashboard', [StudentApiController::class, 'dashboard'])->name('api.siswa.dashboard');
        Route::get('/profile', [StudentApiController::class, 'profile'])->name('api.siswa.profile');
        Route::match(['post', 'put'], '/profile', [StudentApiController::class, 'updateProfile'])->name('api.siswa.profile.update');
        Route::get('/riwayat-presensi', [StudentApiController::class, 'history'])->name('api.siswa.history');

        Route::prefix('presensi')->group(function () {
            Route::get('/status', [PresensiApiController::class, 'status'])->name('api.siswa.presensi.status');
            Route::post('/location-check', [PresensiApiController::class, 'checkLocation'])->name('api.siswa.presensi.location-check');
            Route::post('/', [PresensiApiController::class, 'submit'])->name('api.siswa.presensi.submit');
        });
    });
});

Route::prefix('admin')->group(function () {
    Route::post('/login', [AdminAuthApiController::class, 'login'])->name('api.admin.login');

    Route::middleware('auth.api:admin')->group(function () {
        Route::get('/me', [AdminAuthApiController::class, 'me'])->name('api.admin.me');
        Route::post('/logout', [AdminAuthApiController::class, 'logout'])->name('api.admin.logout');
        Route::get('/dashboard', [AdminApiController::class, 'dashboard'])->name('api.admin.dashboard');

        Route::prefix('attendances')->group(function () {
            Route::get('/', [AdminApiController::class, 'attendanceList'])->name('api.admin.attendances.index');
            Route::post('/toggle-status', [AdminApiController::class, 'toggleStatus'])->name('api.admin.attendances.toggle-status');
            Route::post('/mark-hadir', [AdminApiController::class, 'markHadir'])->name('api.admin.attendances.mark-hadir');
            Route::post('/mark-tidak-hadir', [AdminApiController::class, 'markTidakHadir'])->name('api.admin.attendances.mark-tidak-hadir');
            Route::post('/mark-absent', [AdminApiController::class, 'markAbsentAsTidakHadir'])->name('api.admin.attendances.mark-absent');
            Route::get('/export', [AdminApiController::class, 'exportAttendance'])->name('api.admin.attendances.export');
        });

        Route::get('/location', [AdminApiController::class, 'location'])->name('api.admin.location.show');
        Route::match(['post', 'put'], '/location', [AdminApiController::class, 'updateLocation'])->name('api.admin.location.update');
        Route::get('/attendance-summary', [AdminApiController::class, 'studentAttendanceSummary'])->name('api.admin.attendance-summary');
        Route::get('/students', [AdminApiController::class, 'students'])->name('api.admin.students.index');
        Route::post('/students', [AdminApiController::class, 'createStudent'])->name('api.admin.students.store');
        Route::post('/register', [AdminApiController::class, 'createStudent'])->name('api.admin.register');
        Route::get('/students/{email}', [AdminApiController::class, 'showStudent'])->name('api.admin.students.show');
        Route::match(['post', 'put'], '/students/{email}', [AdminApiController::class, 'updateStudent'])->name('api.admin.students.update');
        Route::delete('/students/{email}', [AdminApiController::class, 'destroyStudent'])->name('api.admin.students.destroy');
        Route::post('/reset/day/{action}', [AdminApiController::class, 'resetPresensiDay'])->name('api.admin.reset.day');
        Route::post('/reset/week/{action}', [AdminApiController::class, 'resetPresensiWeek'])->name('api.admin.reset.week');
        Route::post('/reset/all', [AdminApiController::class, 'resetAllPresensiToZero'])->name('api.admin.reset.all');
        Route::get('/activity-logs', [AdminApiController::class, 'activityLogs'])->name('api.admin.activity-logs');
        Route::get('/reset-logs', [AdminApiController::class, 'resetLogs'])->name('api.admin.reset-logs');
    });
});

