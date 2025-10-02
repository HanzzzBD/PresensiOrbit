@extends('layouts.admin')

@section('content')
<div class="container-fluid attendance-page">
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
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="date">Tanggal</label>
                                    <input type="date" class="form-control" id="date" name="date"
                                           value="{{ request('date') }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="search">Cari Nama Siswa</label>
                                    <input type="text" class="form-control" id="search" name="search"
                                           value="{{ request('search') }}" placeholder="Masukkan nama siswa...">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select class="form-control" id="status" name="status">
                                        <option value="">Semua Status</option>
                                        <option value="hadir" {{ request('status') == 'hadir' ? 'selected' : '' }}>Hadir</option>
                                        <option value="tidak_hadir" {{ request('status') == 'tidak_hadir' ? 'selected' : '' }}>Tidak Hadir</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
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

    <!-- Mark Tidak Hadir Section -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Tandai Tidak Hadir</h6>
                </div>
                <div class="card-body">
                    <form id="markTidakHadirForm">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="tidak_hadir_email">Pilih Siswa</label>
                                    <select class="form-control" id="tidak_hadir_email" name="email" required>
                                        <option value="">Pilih Siswa</option>
                                        @foreach($allStudents as $student)
                                            <option value="{{ $student->email }}">{{ $student->nama_lengkap }} ({{ $student->kelas }})</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="tidak_hadir_date">Tanggal</label>
                                    <input type="date" class="form-control" id="tidak_hadir_date" name="date"
                                           value="{{ request('date', date('Y-m-d')) }}" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <div>
                                        <button type="submit" class="btn btn-danger">
                                            <i class="fas fa-times mr-2"></i>Tandai Tidak Hadir
                                        </button>
                                        <button type="button" class="btn btn-success" onclick="markHadir()">
                                            <i class="fas fa-check mr-2"></i>Tandai Hadir
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <!-- Summary -->
            </div>
        </div>
    </div>
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="alert alert-info">
                <strong>Total Siswa:</strong> {{ $paginatedAttendances->total() }} siswa
            </div>
        </div>
        <div class="col-md-3">
            <div class="alert alert-success">
                <strong>Hadir:</strong> {{ $totalHadirCount }} siswa
            </div>
        </div>
        <div class="col-md-3">
            <div class="alert alert-danger">
                <strong>Tidak Hadir:</strong> {{ $totalTidakHadirCount }} siswa
            </div>
        </div>
        <div class="col-md-3">
            <div class="alert alert-warning">
                <strong>Belum Hadir:</strong> {{ $totalBelumHadirCount }} siswa
            </div>
        </div>
    </div>

    <!-- Attendance List -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Data Presensi</h6>
                    <div class="d-flex align-items-center">
                        <!--
                        <a href="{{ route('admin.attendance-list') }}" class="btn btn-outline-secondary btn-sm mr-2">
                            <i class="fas fa-undo mr-1"></i> Reset
                        </a>-->
                        <button class="btn btn-success btn-sm" onclick="exportData()">
                            <i class="fas fa-download mr-1"></i> Export
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    @if($paginatedAttendances->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered" id="attendanceTable" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Siswa</th>
                                        <th>Kelas</th>
                                        <th>Divisi</th>
                                        <th>Tanggal</th>
                                        <th>Waktu</th>
                                        <th>Jarak (m)</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($paginatedAttendances as $index => $attendance)
                                    <tr>
                                        <td>{{ ($paginatedAttendances->firstItem() ?? 0) + $loop->iteration - 1 }}</td>
                                        <td>{{ $attendance->siswa->nama_lengkap ?? 'N/A' }}</td>
                                        <td>{{ $attendance->siswa->kelas ?? 'N/A' }}</td>
                                        <td>{{ $attendance->siswa->divisi ?? '-' }}</td>
                                        <td>{{ $attendance->date->format('d/m/Y') }}</td>
                                        <td>{{ $attendance->time ?? '-' }}</td>
                                        <td>
                                            @if(isset($attendance->distance_meters) && $attendance->distance_meters !== null)
                                                {{ number_format($attendance->distance_meters, 2) }} m
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            @if($attendance->status == 'hadir')
                                                <span class="badge badge-success">Hadir</span>
                                            @elseif($attendance->status == 'tidak_hadir')
                                                <span class="badge badge-danger">Tidak Hadir</span>
                                            @else
                                                <span class="badge badge-warning">Belum Hadir</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($attendance->status == 'hadir')
                                                <button class="btn btn-danger btn-sm" onclick="changeStatus('{{ $attendance->email }}', '{{ $attendance->date }}', 'tidak_hadir')">
                                                    <i class="fas fa-times"></i> Tidak Hadir
                                                </button>
                                            @elseif($attendance->status == 'tidak_hadir')
                                                <button class="btn btn-success btn-sm" onclick="changeStatus('{{ $attendance->email }}', '{{ $attendance->date }}', 'hadir')">
                                                    <i class="fas fa-check"></i> Hadir
                                                </button>
                                            @else
                                                <button class="btn btn-success btn-sm" onclick="changeStatus('{{ $attendance->email }}', '{{ $attendance->date }}', 'hadir')">
                                                    <i class="fas fa-check"></i> Hadir
                                                </button>
                                                <button class="btn btn-danger btn-sm" onclick="changeStatus('{{ $attendance->email }}', '{{ $attendance->date }}', 'tidak_hadir')">
                                                    <i class="fas fa-times"></i> Tidak Hadir
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="row align-items-center mt-2 pagination-row">
                            <div class="col-12 col-md-6 text-muted small mb-2 mb-md-0">
                                Menampilkan {{ $paginatedAttendances->firstItem() }}–{{ $paginatedAttendances->lastItem() }} dari {{ $paginatedAttendances->total() }} data
                            </div>
                            <div class="col-12 col-md-6 d-flex justify-content-md-end">
                                {{ $paginatedAttendances->appends(request()->query())->links() }}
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
    const status = urlParams.get('status') || '';

    // Create export URL
    let exportUrl = '{{ route("admin.export-attendance") }}?';
    if (date) exportUrl += `date=${date}&`;
    if (search) exportUrl += `search=${search}&`;
    if (status) exportUrl += `status=${status}&`;

    // Open in new window/tab
    window.open(exportUrl, '_blank');
}

function markTidakHadir() {
    const form = document.getElementById('markTidakHadirForm');
    const formData = new FormData(form);

    fetch('{{ route("admin.mark-tidak-hadir") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            email: formData.get('email'),
            date: formData.get('date')
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat menandai tidak hadir');
    });
}

function markHadir() {
    const email = document.getElementById('tidak_hadir_email').value;
    const date = document.getElementById('tidak_hadir_date').value;

    if (!email || !date) {
        alert('Pilih siswa dan tanggal terlebih dahulu');
        return;
    }

    fetch('{{ route("admin.mark-hadir") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            email: email,
            date: date
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat menandai hadir');
    });
}

function changeStatus(email, date, status) {
    const url = status === 'tidak_hadir' ? '{{ route("admin.mark-tidak-hadir") }}' : '{{ route("admin.mark-hadir") }}';

    fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            email: email,
            date: date
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat mengubah status');
    });
}

// Initialize DataTable if available
$(document).ready(function() {
    // Disable client-side pagination to avoid conflict with server-side pagination
    // Keep only sorting if needed by removing DataTable initialization

    // Handle form submission
    document.getElementById('markTidakHadirForm').addEventListener('submit', function(e) {
        e.preventDefault();
        markTidakHadir();
    });
});
</script>
@endsection
