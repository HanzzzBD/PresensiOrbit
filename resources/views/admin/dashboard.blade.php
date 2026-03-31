@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Admin Dashboard</h1>
    </div>

    <!-- Content Row -->
    <div class="row">
        <!-- Total Students Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Siswa</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalSiswa }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Today's Hadir Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Hadir Hari Ini</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $todayHadir }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Today's Tidak Hadir Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Tidak Hadir Hari Ini</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $todayTidakHadir }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-times-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Attendance Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Presensi Hari Ini</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $todayAttendance }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Status Row -->
    <div class="row">
        <!-- Attendance Status Card -->
        <div class="col-xl-6 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Status Presensi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <span class="badge badge-{{ $status->status ? 'success' : 'danger' }}">
                                    {{ $status->status ? 'Dibuka' : 'Ditutup' }}
                                </span>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-toggle-on fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Location Status Card -->
        <div class="col-xl-6 col-md-6 mb-4">
            <div class="card border-left-secondary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                                Lokasi Presensi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                @if($location)
                                    <span class="badge badge-success">Dikonfigurasi</span>
                                @else
                                    <span class="badge badge-danger">Belum Dikonfigurasi</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-map-marker-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Control Panel -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Kontrol Presensi</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Status Presensi</h6>
                            <button id="toggleStatus" class="btn btn-{{ $status->status ? 'danger' : 'success' }} btn-lg">
                                <i class="fas fa-{{ $status->status ? 'times' : 'check' }} mr-2"></i>
                                {{ $status->status ? 'Tutup Presensi' : 'Buka Presensi' }}
                            </button>
                            <div id="statusMessage" class="mt-3"></div>
                        </div>
                        <div class="col-md-6">
                            <h6>Pengaturan Lokasi</h6>
                            <a href="{{ route('admin.location-settings') }}" class="btn btn-info btn-lg">
                                <i class="fas fa-cog mr-2"></i>
                                Pengaturan Lokasi
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Aksi Cepat</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <a href="{{ route('admin.attendance-list') }}" class="btn btn-primary btn-block">
                                <i class="fas fa-list mr-2"></i>
                                Lihat Daftar Presensi
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('admin.export-attendance') }}" class="btn btn-success btn-block">
                                <i class="fas fa-download mr-2"></i>
                                Export Data Presensi
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('admin.student-attendance-summary') }}" class="btn btn-warning btn-block">
                                <i class="fas fa-chart-bar mr-2"></i>
                                Laporan Presensi
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reset All Attendance Data to Zero -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4 border-danger reset-data-section">
                <div class="card-header py-3 bg-danger text-white">
                    <h6 class="m-0 font-weight-bold">Reset Semua Data Presensi Menjadi 0</h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        <strong>PERINGATAN KRITIS:</strong> Tindakan ini akan menghapus SEMUA data presensi dan tidak dapat dibatalkan! Pastikan Anda telah membackup data sebelum melanjutkan.
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Reset Semua Data Presensi</h6>
                            <p>Hapus semua data presensi dari sistem</p>
                            <button id="resetAllBtn" class="btn btn-danger btn-lg">
                                <i class="fas fa-trash-alt mr-2"></i>Hapus Semua Data Presensi
                            </button>
                        </div>
                        
                        <div class="col-md-6">
                            <br>
                            <h6>Reset Data Presensi Berdasarkan Rentang Tanggal</h6>
                            <p>Hapus data presensi untuk rentang tanggal tertentu</p>
                            
                            <div class="form-group date-range-inputs">
                                <label>Rentang Tanggal:</label>
                                <div class="row">
                                    <div class="col-6">
                                        <input type="date" id="resetStartDate" class="form-control mb-2" value="{{ date('Y-m-d', strtotime('-7 days')) }}" placeholder="Tanggal Mulai">
                                    </div>
                                    <div class="col-6">
                                        <input type="date" id="resetEndDate" class="form-control mb-2" value="{{ date('Y-m-d') }}" placeholder="Tanggal Akhir">
                                    </div>
                                </div>
                            </div>
                            
                            <button id="resetDateRangeBtn" class="btn btn-warning btn-lg">
                                <i class="fas fa-calendar-times mr-2"></i>Hapus Data Presensi Rentang Tanggal
                            </button>
                        </div>
                    </div>
                    
                    <div id="resetAllMessage" class="mt-3"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Password Confirmation Modals -->
    
    <!-- Modal Reset All Data -->
    <div id="resetAllModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h5>
                    <i class="fas fa-exclamation-triangle mr-2"></i>Konfirmasi Reset Semua Data
                </h5>
                <span class="close" onclick="closeModal('resetAllModal')">&times;</span>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    <strong>PERINGATAN KRITIS:</strong> Tindakan ini akan menghapus SEMUA data presensi dan tidak dapat dibatalkan!
                </div>
                
                <p>Untuk melanjutkan, masukkan password Anda:</p>
                
                <div class="form-group">
                    <label for="resetAllPassword">Password:</label>
                    <input type="password" class="form-control" id="resetAllPassword" placeholder="Masukkan password" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('resetAllModal')">
                    <i class="fas fa-times mr-2"></i>Batal
                </button>
                <button type="button" class="btn btn-danger" onclick="confirmResetAll()">
                    <i class="fas fa-trash-alt mr-2"></i>Hapus Semua Data
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Reset Date Range -->
    <div id="resetDateRangeModal" class="modal">
        <div class="modal-content">
            <div class="modal-header warning">
                <h5>
                    <i class="fas fa-calendar-times mr-2"></i>Konfirmasi Reset Data Rentang Tanggal
                </h5>
                <span class="close" onclick="closeModal('resetDateRangeModal')">&times;</span>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    <strong>PERINGATAN:</strong> Tindakan ini akan menghapus data presensi untuk rentang tanggal yang dipilih!
                </div>
                
                <p>Rentang tanggal: <strong id="dateRangeText"></strong></p>
                <p>Untuk melanjutkan, masukkan password Anda:</p>
                
                <div class="form-group">
                    <label for="resetDateRangePassword">Password:</label>
                    <input type="password" class="form-control" id="resetDateRangePassword" placeholder="Masukkan password" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('resetDateRangeModal')">
                    <i class="fas fa-times mr-2"></i>Batal
                </button>
                <button type="button" class="btn btn-warning" onclick="confirmResetDateRange()">
                    <i class="fas fa-calendar-times mr-2"></i>Hapus Data Rentang Tanggal
                </button>
            </div>
        </div>
    </div>

    <!-- Location Information -->
    @if($location)
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Lokasi Presensi</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Nama Lokasi:</strong> {{ $location->name }}</p>
                            <p><strong>Latitude:</strong> {{ $location->latitude }}</p>
                            <p><strong>Longitude:</strong> {{ $location->longitude }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Radius:</strong> {{ $location->radius_meter }} meter</p>
                            <p><strong>Status:</strong> 
                                <span class="badge badge-{{ $status->status ? 'success' : 'danger' }}">
                                    {{ $status->status ? 'Dibuka' : 'Ditutup' }}
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- JavaScript functionality is now handled by external file: admin-dashboard.js -->
@endsection 
