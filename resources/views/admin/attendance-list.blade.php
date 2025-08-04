@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Daftar Presensi</h1>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Dashboard
        </a>
    </div>

    <!-- Filter Section -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Filter Data</h6>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.attendance-list') }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="date">Tanggal</label>
                                    <input type="date" class="form-control" id="date" name="date" 
                                           value="{{ request('date') }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="search">Cari Nama Siswa</label>
                                    <input type="text" class="form-control" id="search" name="search" 
                                           value="{{ request('search') }}" placeholder="Masukkan nama siswa...">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <div>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-search mr-2"></i>Cari
                                        </button>
                                        <a href="{{ route('admin.attendance-list') }}" class="btn btn-secondary">
                                            <i class="fas fa-refresh mr-2"></i>Reset
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance List -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Data Presensi</h6>
                    <div>
                        <button class="btn btn-success btn-sm" onclick="exportData()">
                            <i class="fas fa-download mr-2"></i>Export
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @if($attendances->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Siswa</th>
                                        <th>Kelas</th>
                                        <th>Email</th>
                                        <th>Tanggal</th>
                                        <th>Waktu</th>
                                        <th>Latitude</th>
                                        <th>Longitude</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($attendances as $index => $attendance)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $attendance->siswa->nama_lengkap ?? 'N/A' }}</td>
                                        <td>{{ $attendance->siswa->kelas ?? 'N/A' }}</td>
                                        <td>{{ $attendance->email }}</td>
                                        <td>{{ $attendance->date->format('d/m/Y') }}</td>
                                        <td>{{ $attendance->time }}</td>
                                        <td>{{ $attendance->latitude }}</td>
                                        <td>{{ $attendance->longitude }}</td>
                                        <td>
                                            <span class="badge badge-success">Hadir</span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $attendances->links() }}
                        </div>

                        <!-- Summary -->
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="alert alert-info">
                                    <strong>Total Data:</strong> {{ $attendances->total() }} presensi
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="alert alert-success">
                                    <strong>Menampilkan:</strong> {{ $attendances->count() }} dari {{ $attendances->total() }} data
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-inbox fa-3x text-gray-300 mb-3"></i>
                            <h5 class="text-gray-500">Tidak ada data presensi</h5>
                            <p class="text-gray-400">Belum ada siswa yang melakukan presensi</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function exportData() {
    // Get current filter parameters
    const urlParams = new URLSearchParams(window.location.search);
    const date = urlParams.get('date') || '';
    const search = urlParams.get('search') || '';
    
    // Create export URL
    let exportUrl = '{{ route("admin.export-attendance") }}?';
    if (date) exportUrl += `date=${date}&`;
    if (search) exportUrl += `search=${search}&`;
    
    // Open in new window/tab
    window.open(exportUrl, '_blank');
}

// Initialize DataTable if available
$(document).ready(function() {
    if ($.fn.DataTable) {
        $('#dataTable').DataTable({
            "pageLength": 25,
            "order": [[3, "desc"], [4, "desc"]]
        });
    }
});
</script>
@endsection 