@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Export Presensi</h1>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Dashboard
        </a>
    </div>

    <!-- Export Options Card -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Pilih Opsi Export</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.export-attendance') }}" method="GET">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="start_date">Tanggal Mulai</label>
                                    <input type="date" class="form-control" id="start_date" name="start_date" 
                                           value="{{ request('start_date') }}" max="{{ date('Y-m-d') }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="end_date">Tanggal Akhir</label>
                                    <input type="date" class="form-control" id="end_date" name="end_date" 
                                           value="{{ request('end_date') }}" max="{{ date('Y-m-d') }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <div>
                                        <button type="submit" class="btn btn-primary btn-block">
                                            <i class="fas fa-download mr-2"></i>Export Excel
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                    <hr>

                    <!-- Quick Export Options -->
                    <div class="row">
                        <div class="col-md-3">
                            <a href="{{ route('admin.export-attendance') }}" class="btn btn-success btn-block">
                                <i class="fas fa-download mr-2"></i>Export Semua Data
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('admin.export-attendance') }}?start_date={{ date('Y-m-d') }}&end_date={{ date('Y-m-d') }}" class="btn btn-info btn-block">
                                <i class="fas fa-calendar-day mr-2"></i>Hari Ini
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('admin.export-attendance') }}?start_date={{ date('Y-m-d', strtotime('-7 days')) }}&end_date={{ date('Y-m-d') }}" class="btn btn-warning btn-block">
                                <i class="fas fa-calendar-week mr-2"></i>minggu lalu
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('admin.export-attendance') }}?start_date={{ date('Y-m-01', strtotime('-1 month')) }}&end_date={{ date('Y-m-t', strtotime('-1 month')) }}" class="btn btn-secondary btn-block">
                                <i class="fas fa-calendar-alt mr-2"></i>Bulan Lalu
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Export Information -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Export</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Data yang akan di-export:</h6>
                            <ul>
                                <li>No urut</li>
                                <li>Email siswa</li>
                                <li>Nama lengkap siswa</li>
                                <li>Tanggal presensi</li>
                                <li>Waktu presensi</li>
                                <li>Koordinat lokasi (Latitude/Longitude)</li>
                                <li>Status presensi</li>
                                <li>Jarak dari lokasi presensi</li>
                                <li>Waktu presensi lengkap</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6>Format file:</h6>
                            <ul>
                                <li><strong>Format:</strong> Excel (.xlsx)</li>
                                <li><strong>Encoding:</strong> UTF-8</li>
                                <li><strong>Header:</strong> Ya (dengan styling)</li>
                                <li><strong>Auto-size:</strong> Ya</li>
                                <li><strong>Borders:</strong> Ya</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="row">
        <div class="col-md-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Presensi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ \App\Models\Presensi::count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Presensi Hari Ini</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ \App\Models\Presensi::whereDate('date', today())->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Siswa</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ \App\Models\siswa::count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Set default end date to today if not set
    if (!document.getElementById('end_date').value) {
        document.getElementById('end_date').value = "{{ date('Y-m-d') }}";
    }
    
    // Set default start date to 7 days ago if not set
    if (!document.getElementById('start_date').value) {
        document.getElementById('start_date').value = "{{ date('Y-m-d', strtotime('-7 days')) }}";
    }
    
    // Validate date range
    document.getElementById('end_date').addEventListener('change', function() {
        const startDate = document.getElementById('start_date').value;
        const endDate = this.value;
        
        if (startDate && endDate && startDate > endDate) {
            alert('Tanggal mulai tidak boleh lebih besar dari tanggal akhir');
            this.value = startDate;
        }
    });
    
    document.getElementById('start_date').addEventListener('change', function() {
        const startDate = this.value;
        const endDate = document.getElementById('end_date').value;
        
        if (startDate && endDate && startDate > endDate) {
            alert('Tanggal mulai tidak boleh lebih besar dari tanggal akhir');
            document.getElementById('end_date').value = startDate;
        }
    });
});
</script>
@endsection 