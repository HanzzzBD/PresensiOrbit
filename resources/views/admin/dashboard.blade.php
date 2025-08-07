@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard Admin</h1>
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
                            <p>Kontrol apakah siswa dapat melakukan presensi atau tidak</p>
                            <button id="toggleStatus" class="btn btn-{{ $status->status ? 'danger' : 'success' }} btn-lg">
                                <i class="fas fa-{{ $status->status ? 'times' : 'check' }} mr-2"></i>
                                {{ $status->status ? 'Tutup Presensi' : 'Buka Presensi' }}
                            </button>
                            <div id="statusMessage" class="mt-3"></div>
                        </div>
                        <div class="col-md-6">
                            <h6>Pengaturan Lokasi</h6>
                            <p>Atur lokasi dan radius presensi</p>
                            <a href="{{ route('admin.location-settings') }}" class="btn btn-info btn-lg">
                                <i class="fas fa-cog mr-2"></i>
                                Pengaturan Lokasi
                            </a>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <h6>Mark Siswa Tidak Hadir</h6>
                            <p>Tandai siswa yang tidak hadir sebagai tidak hadir untuk hari ini</p>
                            <button id="markTidakHadirBtn" class="btn btn-danger btn-lg">
                                <i class="fas fa-times mr-2"></i>
                                Tandai Siswa Tidak Hadir
                            </button>
                            <div id="markTidakHadirMessage" class="mt-3"></div>
                            <p>Ketika presensi ditutup, siswa yang belum hadir akan otomatis ditandai sebagai tidak hadir</p>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle mr-2"></i>
                                <strong>Otomatis:</strong> Siswa yang tidak hadir akan otomatis ditandai tidak hadir saat presensi ditutup
                            </div>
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
                            <a href="#" class="btn btn-warning btn-block">
                                <i class="fas fa-chart-bar mr-2"></i>
                                Laporan Presensi
                            </a>
                        </div>
                    </div>
                </div>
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.getElementById('toggleStatus');
    const statusMessage = document.getElementById('statusMessage');
    const markTidakHadirBtn = document.getElementById('markTidakHadirBtn');
    const markTidakHadirMessage = document.getElementById('markTidakHadirMessage');

    toggleBtn.addEventListener('click', function() {
        toggleBtn.disabled = true;
        toggleBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...';

        fetch('/admin/toggle-status', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                statusMessage.innerHTML = `<div class="alert alert-success">${data.message}</div>`;
                
                // Update button appearance
                if (data.status) {
                    toggleBtn.classList.remove('btn-success');
                    toggleBtn.classList.add('btn-danger');
                    toggleBtn.innerHTML = '<i class="fas fa-times mr-2"></i>Tutup Presensi';
                } else {
                    toggleBtn.classList.remove('btn-danger');
                    toggleBtn.classList.add('btn-success');
                    toggleBtn.innerHTML = '<i class="fas fa-check mr-2"></i>Buka Presensi';
                }
            } else {
                statusMessage.innerHTML = '<div class="alert alert-danger">Terjadi kesalahan</div>';
            }
        })
        .catch(error => {
            console.error('Error toggling status:', error);
            statusMessage.innerHTML = '<div class="alert alert-danger">Terjadi kesalahan saat mengubah status</div>';
        })
        .finally(() => {
            toggleBtn.disabled = false;
        });
    });

    // Mark tidak_hadir button functionality
    markTidakHadirBtn.addEventListener('click', function() {
        if (confirm('Apakah Anda yakin ingin menandai semua siswa yang tidak hadir sebagai tidak hadir?')) {
            markTidakHadirBtn.disabled = true;
            markTidakHadirBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...';

            fetch('/admin/mark-absent-as-tidak-hadir', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    markTidakHadirMessage.innerHTML = `<div class="alert alert-success">${data.message}</div>`;
                    // Reload page after 2 seconds to show updated statistics
                    setTimeout(() => {
                        location.reload();
                    }, 2000);
                } else {
                    markTidakHadirMessage.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
                }
            })
            .catch(error => {
                console.error('Error marking tidak hadir:', error);
                markTidakHadirMessage.innerHTML = '<div class="alert alert-danger">Terjadi kesalahan saat menandai tidak hadir</div>';
            })
            .finally(() => {
                markTidakHadirBtn.disabled = false;
                markTidakHadirBtn.innerHTML = '<i class="fas fa-times mr-2"></i>Tandai Siswa Tidak Hadir';
            });
        }
    });
});
</script>
@endsection 