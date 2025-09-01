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

<!-- Location Permission Modal -->
<div id="locationPermissionModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="locationPermissionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="locationPermissionModalLabel">
                    <i class="fas fa-map-marker-alt mr-2"></i>Izin Akses Lokasi
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <i class="fas fa-location-arrow fa-3x text-primary mb-3"></i>
                    <h5 class="text-primary">Aplikasi Presensi Orbit membutuhkan akses lokasi Anda</h5>
                </div>
                
                <div class="alert alert-info">
                    <h6><i class="fas fa-info-circle mr-2"></i>Mengapa kami membutuhkan lokasi?</h6>
                    <ul class="mb-0">
                        <li>Memverifikasi kehadiran Anda di lokasi yang ditentukan</li>
                        <li>Memastikan Anda berada dalam radius presensi</li>
                        <li>Mencegah kecurangan dalam sistem presensi</li>
                    </ul>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="card border-success">
                            <div class="card-body text-center">
                                <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                                <h6 class="text-success">Izinkan</h6>
                                <small class="text-muted">Anda dapat melakukan presensi</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-danger">
                            <div class="card-body text-center">
                                <i class="fas fa-times-circle fa-2x text-danger mb-2"></i>
                                <h6 class="text-danger">Tolak</h6>
                                <small class="text-muted">Tidak dapat melakukan presensi</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="alert alert-warning mt-3">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    <strong>Penting:</strong> Jika Anda menolak izin lokasi, Anda tidak akan dapat melakukan presensi. 
                    Anda dapat mengubah pengaturan ini nanti di browser Anda.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-2"></i>Tutup
                </button>
                <button type="button" class="btn btn-primary" id="requestLocationBtn">
                    <i class="fas fa-map-marker-alt mr-2"></i>Izinkan Akses Lokasi
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Location Denied Alert -->
<div id="locationDeniedAlert" class="alert alert-danger alert-dismissible fade" role="alert" style="position: fixed; top: 20px; right: 20px; z-index: 9999; max-width: 400px;">
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
    <h6><i class="fas fa-exclamation-triangle mr-2"></i>Akses Lokasi Ditolak</h6>
    <p class="mb-2">Anda telah menolak izin akses lokasi. Untuk dapat melakukan presensi, silakan:</p>
    <ol class="mb-2">
        <li>Klik ikon <i class="fas fa-lock"></i> di address bar browser</li>
        <li>Pilih "Allow" untuk lokasi</li>
        <li>Refresh halaman ini</li>
    </ol>
    <button type="button" class="btn btn-sm btn-primary" onclick="location.reload()">
        <i class="fas fa-refresh mr-1"></i>Refresh Halaman
    </button>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const btnHadir = document.getElementById('btnHadir');
    const statusText = document.getElementById('statusText');
    const locationStatus = document.getElementById('locationStatus');
    const distanceText = document.getElementById('distanceText');
    const attendanceMessage = document.getElementById('attendanceMessage');
    
    // Location permission variables
    let locationPermissionRequested = false;
    let locationPermissionGranted = false;

    // Check attendance status
    function checkStatus() {
        fetch('/check-status')
            .then(res => res.json())
            .then(data => {
                if (data.isOpen) {
                    statusText.innerHTML = '<span class="badge badge-success">Dibuka</span>';
                    checkLocationPermission();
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

    // Check location permission and request if needed
    function checkLocationPermission() {
        if (!navigator.geolocation) {
            locationStatus.innerHTML = '<span class="badge badge-danger">Geolocation tidak didukung</span>';
            return;
        }

        // Check if permission is already granted
        if (navigator.permissions) {
            navigator.permissions.query({ name: 'geolocation' }).then(function(result) {
                if (result.state === 'granted') {
                    locationPermissionGranted = true;
                    checkLocation();
                } else if (result.state === 'denied') {
                    showLocationDeniedAlert();
                } else {
                    showLocationPermissionModal();
                }
            });
        } else {
            // Fallback for browsers that don't support permissions API
            showLocationPermissionModal();
        }
    }

    // Show location permission modal
    function showLocationPermissionModal() {
        if (!locationPermissionRequested) {
            $('#locationPermissionModal').modal('show');
            locationPermissionRequested = true;
        }
    }

    // Show location denied alert
    function showLocationDeniedAlert() {
        $('#locationDeniedAlert').addClass('show');
        locationStatus.innerHTML = '<span class="badge badge-danger">Lokasi ditolak</span>';
        distanceText.innerHTML = '<span class="badge badge-secondary">Tidak tersedia</span>';
    }

    // Handle location permission request
    document.getElementById('requestLocationBtn').addEventListener('click', function() {
        $('#locationPermissionModal').modal('hide');
        requestLocationPermission();
    });

    // Request location permission
    function requestLocationPermission() {
        if (!navigator.geolocation) {
            locationStatus.innerHTML = '<span class="badge badge-danger">Geolocation tidak didukung</span>';
            return;
        }

        navigator.geolocation.getCurrentPosition(
            function(position) {
                locationPermissionGranted = true;
                checkLocation();
            },
            function(error) {
                console.error('Location permission denied:', error);
                showLocationDeniedAlert();
            },
            {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 60000
            }
        );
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
            console.error('Location error:', error);
            if (error.code === 1) { // PERMISSION_DENIED
                showLocationDeniedAlert();
            } else {
                locationStatus.innerHTML = '<span class="badge badge-warning">Error lokasi</span>';
                distanceText.innerHTML = '<span class="badge badge-secondary">Tidak tersedia</span>';
            }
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

<style>
/* Location Permission Modal Styles */
#locationPermissionModal .modal-content {
    border: none;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}

#locationPermissionModal .modal-header {
    border-radius: 15px 15px 0 0;
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
}

#locationPermissionModal .modal-body {
    padding: 2rem;
}

#locationPermissionModal .card {
    transition: transform 0.2s ease;
    cursor: pointer;
}

#locationPermissionModal .card:hover {
    transform: translateY(-2px);
}

#locationPermissionModal .card.border-success {
    border-color: #28a745 !important;
}

#locationPermissionModal .card.border-danger {
    border-color: #dc3545 !important;
}

/* Location Denied Alert Styles */
#locationDeniedAlert {
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    border: none;
    animation: slideInRight 0.5s ease;
}

#locationDeniedAlert.show {
    display: block !important;
}

@keyframes slideInRight {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

/* Responsive adjustments */
@media (max-width: 768px) {
    #locationPermissionModal .modal-dialog {
        margin: 1rem;
    }
    
    #locationDeniedAlert {
        right: 10px;
        left: 10px;
        max-width: none;
    }
}
</style>
@endsection 