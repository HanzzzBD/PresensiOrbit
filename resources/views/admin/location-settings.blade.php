@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Pengaturan Lokasi Presensi</h1>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Dashboard
        </a>
    </div>

    <!-- Content Row -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Konfigurasi Lokasi Presensi</h6>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('admin.update-location') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">Nama Lokasi</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" 
                                           value="{{ $location->name ?? old('name') }}" 
                                           placeholder="Contoh: Gedung A, Ruang 101">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="radius_meter">Radius (meter)</label>
                                    <input type="number" class="form-control @error('radius_meter') is-invalid @enderror" 
                                           id="radius_meter" name="radius_meter" 
                                           value="{{ $location->radius_meter ?? old('radius_meter', 100) }}" 
                                           min="1" max="10000" placeholder="100">
                                    @error('radius_meter')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Jarak maksimal dalam meter dari titik pusat lokasi</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="latitude">Latitude</label>
                                    <input type="number" step="any" class="form-control @error('latitude') is-invalid @enderror" 
                                           id="latitude" name="latitude" 
                                           value="{{ $location->latitude ?? old('latitude') }}" 
                                           placeholder="-6.2088">
                                    @error('latitude')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="longitude">Longitude</label>
                                    <input type="number" step="any" class="form-control @error('longitude') is-invalid @enderror" 
                                           id="longitude" name="longitude" 
                                           value="{{ $location->longitude ?? old('longitude') }}" 
                                           placeholder="106.8456">
                                    @error('longitude')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Koordinat Lokasi</label>
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle mr-2"></i>
                                        Masukkan koordinat latitude dan longitude lokasi presensi. 
                                        Anda dapat menggunakan Google Maps untuk mendapatkan koordinat yang tepat.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save mr-2"></i>Simpan Pengaturan
                                </button>
                                <button type="button" class="btn btn-info" onclick="getCurrentLocation()">
                                    <i class="fas fa-location-arrow mr-2"></i>Gunakan Lokasi Saat Ini
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Current Location Info -->
    @if($location)
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Lokasi Saat Ini</h6>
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
                                <span class="badge badge-success">Aktif</span>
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
function getCurrentLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            document.getElementById('latitude').value = position.coords.latitude;
            document.getElementById('longitude').value = position.coords.longitude;
            alert('Lokasi berhasil diperbarui!');
        }, function() {
            alert('Tidak dapat mendapatkan lokasi Anda');
        });
    } else {
        alert('Geolocation tidak didukung di browser ini');
    }
}
</script>
@endsection 