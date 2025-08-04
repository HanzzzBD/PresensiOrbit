@extends('layouts.user')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Presensi</h1>
    </div>

    <!-- Content Row -->
    <div class="row">
        <!-- Status Card -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Status Presensi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="statusText">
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

        <!-- Location Status Card -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Status Lokasi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="locationStatus">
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

        <!-- Distance Card -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Jarak dari Lokasi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="distanceText">
                                <span class="badge badge-secondary">Memeriksa...</span>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-ruler fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Button -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Presensi Hari Ini</h6>
                </div>
                <div class="card-body text-center">
                    <p class="mb-4">Klik tombol di bawah untuk melakukan presensi</p>
                    <button id="btnHadir" class="btn btn-primary btn-lg" disabled>
                        <i class="fas fa-check-circle mr-2"></i>
                        Hadir
                    </button>
                    <div id="attendanceMessage" class="mt-3"></div>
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
    const btnHadir = document.getElementById('btnHadir');
    const statusText = document.getElementById('statusText');
    const locationStatus = document.getElementById('locationStatus');
    const distanceText = document.getElementById('distanceText');
    const attendanceMessage = document.getElementById('attendanceMessage');

    // Check attendance status
    function checkStatus() {
        fetch('/check-status')
            .then(res => res.json())
            .then(data => {
                if (data.isOpen) {
                    statusText.innerHTML = '<span class="badge badge-success">Dibuka</span>';
                    checkLocation();
                } else {
                    statusText.innerHTML = '<span class="badge badge-danger">Ditutup</span>';
                    locationStatus.innerHTML = '<span class="badge badge-secondary">Tidak tersedia</span>';
                    distanceText.innerHTML = '<span class="badge badge-secondary">Tidak tersedia</span>';
                    btnHadir.disabled = true;
                }
            })
            .catch(error => {
                console.error('Error checking status:', error);
                statusText.innerHTML = '<span class="badge badge-warning">Error</span>';
            });
    }

    // Check location
    function checkLocation() {
        if (!navigator.geolocation) {
            locationStatus.innerHTML = '<span class="badge badge-danger">Geolocation tidak didukung</span>';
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
                if (data.withinRadius) {
                    locationStatus.innerHTML = '<span class="badge badge-success">Dalam radius</span>';
                    distanceText.innerHTML = `<span class="badge badge-success">${data.distance}m</span>`;
                    btnHadir.disabled = false;
                } else {
                    locationStatus.innerHTML = '<span class="badge badge-danger">Di luar radius</span>';
                    distanceText.innerHTML = `<span class="badge badge-danger">${data.distance}m</span>`;
                    btnHadir.disabled = true;
                }
            })
            .catch(error => {
                console.error('Error checking location:', error);
                locationStatus.innerHTML = '<span class="badge badge-warning">Error</span>';
            });
        }, function(error) {
            locationStatus.innerHTML = '<span class="badge badge-danger">Lokasi ditolak</span>';
            distanceText.innerHTML = '<span class="badge badge-secondary">Tidak tersedia</span>';
        });
    }

    // Submit attendance
    btnHadir.addEventListener('click', function() {
        if (!navigator.geolocation) {
            alert('Geolocation tidak didukung di browser ini');
            return;
        }

        navigator.geolocation.getCurrentPosition(function(position) {
            const userLat = position.coords.latitude;
            const userLng = position.coords.longitude;

            btnHadir.disabled = true;
            btnHadir.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...';

            fetch('/submit-presensi', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ 
                    latitude: userLat, 
                    longitude: userLng 
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    attendanceMessage.innerHTML = `<div class="alert alert-success">${data.message}</div>`;
                    btnHadir.innerHTML = '<i class="fas fa-check mr-2"></i>Sudah Hadir';
                    btnHadir.classList.remove('btn-primary');
                    btnHadir.classList.add('btn-success');
                } else {
                    attendanceMessage.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
                    btnHadir.disabled = false;
                    btnHadir.innerHTML = '<i class="fas fa-check-circle mr-2"></i>Hadir';
                }
            })
            .catch(error => {
                console.error('Error submitting attendance:', error);
                attendanceMessage.innerHTML = '<div class="alert alert-danger">Terjadi kesalahan saat mengirim presensi</div>';
                btnHadir.disabled = false;
                btnHadir.innerHTML = '<i class="fas fa-check-circle mr-2"></i>Hadir';
            });
        }, function(error) {
            alert('Tidak dapat mendapatkan lokasi Anda');
            btnHadir.disabled = false;
            btnHadir.innerHTML = '<i class="fas fa-check-circle mr-2"></i>Hadir';
        });
    });

    // Initial check
    checkStatus();

    // Refresh status every 30 seconds
    setInterval(checkStatus, 30000);
});
</script>
@endsection 