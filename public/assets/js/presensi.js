document.addEventListener('DOMContentLoaded', function() {
    const btnHadir = document.getElementById('btnHadir');
    const statusText = document.getElementById('statusText');
    const locationStatus = document.getElementById('locationStatus');
    const distanceText = document.getElementById('distanceText');
    const attendanceMessage = document.getElementById('attendanceMessage');

    let locationPermissionRequested = false;
    let locationPermissionGranted = false;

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

    function checkLocationPermission() {
        if (!navigator.geolocation) {
            locationStatus.innerHTML = '<span class="badge badge-danger">Geolocation tidak didukung</span>';
            return;
        }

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
            showLocationPermissionModal();
        }
    }

    function showLocationPermissionModal() {
        if (!locationPermissionRequested) {
            $('#locationPermissionModal').modal('show');
            locationPermissionRequested = true;
        }
    }

    function showLocationDeniedAlert() {
        $('#locationDeniedAlert').addClass('show');
        locationStatus.innerHTML = '<span class="badge badge-danger">Lokasi ditolak</span>';
        distanceText.innerHTML = '<span class="badge badge-secondary">Tidak tersedia</span>';
    }

    document.getElementById('requestLocationBtn').addEventListener('click', function() {
        $('#locationPermissionModal').modal('hide');
        requestLocationPermission();
    });

    function requestLocationPermission() {
        if (!navigator.geolocation) {
            locationStatus.innerHTML = '<span class="badge badge-danger">Geolocation tidak didukung</span>';
            return;
        }

        navigator.geolocation.getCurrentPosition(
            function() {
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
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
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
            if (error.code === 1) {
                showLocationDeniedAlert();
            } else {
                locationStatus.innerHTML = '<span class="badge badge-warning">Error lokasi</span>';
                distanceText.innerHTML = '<span class="badge badge-secondary">Tidak tersedia</span>';
            }
        });
    }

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
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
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
        }, function() {
            alert('Tidak dapat mendapatkan lokasi Anda');
            btnHadir.disabled = false;
            btnHadir.innerHTML = '<i class="fas fa-check-circle mr-2"></i>Hadir';
        });
    });

    checkStatus();
    setInterval(checkStatus, 30000);
});




