@extends('layouts.user')

@section('content')
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
    <a href="{{ route('presensi.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-calendar-check fa-sm text-white-50"></i> Presensi Sekarang
    </a>
</div>

<!-- Content Row -->
<div class="row">
    <!-- Total Presensi Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Presensi</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalPresensi ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Presensi Hari Ini Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Presensi Hari Ini</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $presensiHariIni ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Presensi Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Status Presensi</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="statusPresensi">
                            <span class="badge badge-secondary">Memeriksa...</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-toggle-on fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Lokasi Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Status Lokasi</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="statusLokasi">
                            <span class="badge badge-secondary">Memeriksa...</span>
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

<!-- Content Row -->
<div class="row">
    <!-- Welcome Card -->
    <div class="col-xl-8 col-lg-7">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Selamat Datang di Sistem Presensi Orbit</h6>
            </div>
            <div class="card-body">
                <p>Selamat datang di sistem presensi berbasis lokasi. Sistem ini memungkinkan Anda untuk melakukan presensi dengan memverifikasi lokasi Anda berada dalam radius yang ditentukan.</p>
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="font-weight-bold">Fitur Utama:</h6>
                        <ul>
                            <li>Presensi berbasis lokasi</li>
                            <li>Verifikasi radius otomatis</li>
                            <li>Riwayat presensi lengkap</li>
                            <li>Notifikasi real-time</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6 class="font-weight-bold">Cara Menggunakan:</h6>
                        <ol>
                            <li>Pastikan GPS aktif</li>
                            <li>Klik menu "Presensi"</li>
                            <li>Izinkan akses lokasi</li>
                            <li>Klik tombol "Hadir"</li>
                        </ol>
                    </div>
                </div>
                <div class="text-center mt-3">
                    <a href="{{ route('presensi.index') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-calendar-check mr-2"></i>Mulai Presensi
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-xl-4 col-lg-5">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Aksi Cepat</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('presensi.index') }}" class="btn btn-primary btn-block">
                        <i class="fas fa-calendar-check mr-2"></i>Presensi Sekarang
                    </a>
                    <button class="btn btn-info btn-block" onclick="checkStatus()">
                        <i class="fas fa-sync-alt mr-2"></i>Cek Status
                    </button>
                    <button class="btn btn-success btn-block" onclick="checkLocation()">
                        <i class="fas fa-map-marker-alt mr-2"></i>Cek Lokasi
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Check initial status
    checkStatus();
    
    // Refresh status every 30 seconds
    setInterval(checkStatus, 30000);
});

function checkStatus() {
    fetch('/check-status')
        .then(res => res.json())
        .then(data => {
            const statusElement = document.getElementById('statusPresensi');
            if (data.isOpen) {
                statusElement.innerHTML = '<span class="badge badge-success">Dibuka</span>';
            } else {
                statusElement.innerHTML = '<span class="badge badge-danger">Ditutup</span>';
            }
        })
        .catch(error => {
            console.error('Error checking status:', error);
            document.getElementById('statusPresensi').innerHTML = '<span class="badge badge-warning">Error</span>';
        });
}

function checkLocation() {
    if (!navigator.geolocation) {
        alert('Geolocation tidak didukung di browser ini');
        return;
    }

    navigator.geolocation.getCurrentPosition(function(position) {
        const userLat = position.coords.latitude;
        const userLng = position.coords.longitude;

        fetch('/check-location', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ lat: userLat, lng: userLng })
        })
        .then(res => res.json())
        .then(data => {
            const locationElement = document.getElementById('statusLokasi');
            // If backend sends a message about configuration, show it
            if (!data.withinRadius && data.message && (data.radius === undefined || data.distance === undefined)) {
                locationElement.innerHTML = `<span class="badge badge-warning">${data.message}</span>`;
                return;
            }

            if (data.withinRadius) {
                const distanceText = typeof data.distance !== 'undefined' ? ` (${data.distance}m)` : '';
                locationElement.innerHTML = `<span class="badge badge-success">Dalam radius${distanceText}</span>`;
            } else {
                const distanceText = typeof data.distance !== 'undefined' ? ` (${data.distance}m)` : '';
                locationElement.innerHTML = `<span class="badge badge-danger">Di luar radius${distanceText}</span>`;
            }
        })
        .catch(error => {
            console.error('Error checking location:', error);
            document.getElementById('statusLokasi').innerHTML = '<span class="badge badge-warning">Error</span>';
        });
    }, function(error) {
        alert('Tidak dapat mendapatkan lokasi Anda');
        document.getElementById('statusLokasi').innerHTML = '<span class="badge badge-danger">Lokasi ditolak</span>';
    });
}
</script>
@endsection
