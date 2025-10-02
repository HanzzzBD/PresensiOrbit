@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Ringkasan Presensi Siswa</h1>
            <p class="text-muted small mb-0">
                @if(request('start_date') && request('end_date'))
                    Menampilkan data dari {{ \Carbon\Carbon::parse(request('start_date'))->format('d/m/Y') }}
                    sampai {{ \Carbon\Carbon::parse(request('end_date'))->format('d/m/Y') }}
                @else
                    Menampilkan seluruh data presensi yang tersedia
                @endif
            </p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Dashboard
        </a>
    </div>

    <!-- Filter Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filter Data</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.student-attendance-summary') }}" class="row">
                <div class="col-md-3">
                    <label for="start_date">Tanggal Mulai</label>
                    <input type="date" class="form-control" id="start_date" name="start_date"
                           value="{{ request('start_date') }}" placeholder="Kosongkan untuk semua data">
                </div>
                <div class="col-md-3">
                    <label for="end_date">Tanggal Akhir</label>
                    <input type="date" class="form-control" id="end_date" name="end_date"
                           value="{{ request('end_date') }}" placeholder="Kosongkan untuk semua data">
                </div>
                <div class="col-md-2">
                    <label for="kelas">Kelas</label>
                    <select class="form-control" id="kelas" name="kelas">
                        <option value="">Semua Kelas</option>
                        @foreach($classes as $class)
                            <option value="{{ $class }}" {{ request('kelas') == $class ? 'selected' : '' }}>
                                {{ $class }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="search">Cari Siswa</label>
                    <input type="text" class="form-control" id="search" name="search"
                           value="{{ request('search') }}" placeholder="Nama siswa...">
                </div>
                <div class="col-md-2">
                    <label>&nbsp;</label>
                    <div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Filter
                        </button>
                        <a href="{{ route('admin.student-attendance-summary') }}" class="btn btn-secondary">
                            <i class="fas fa-undo"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Siswa</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalStudentsCount }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Rata-rata Kehadiran Mingguan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $averageAttendancePercentage }}%</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-percentage fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Siswa dengan Kehadiran Mingguan > 80%</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $above80Count }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-thumbs-up fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Siswa dengan Kehadiran Mingguan < 50%</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $below50Count }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Student Attendance Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Siswa dan Statistik Presensi</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="summaryTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th>Kelas</th>
                            <th>Divisi</th>
                            <th>Hadir</th>
                            <th>Tidak Hadir</th>

                        </tr>
                    </thead>
                    <tbody>
                        @forelse($paginatedStudentsWithStats as $index => $studentData)
                            <tr>
                                <td>{{ ($paginatedStudentsWithStats->firstItem() ?? 0) + $loop->iteration - 1 }}</td>
                                <td>{{ $studentData['student']->nama_lengkap }}</td>
                                <td>{{ $studentData['student']->email }}</td>
                                <td>{{ $studentData['student']->kelas }}</td>
                                <td>{{ $studentData['student']->divisi }}</td>
                                <!--<td>{{ (int) $studentData['total_weeks'] }}</td>-->
                                <td>
                                    <span class="badge badge-success">{{ $studentData['hadir_count'] }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-danger">{{ $studentData['tidak_hadir_count'] }}</span>
                                </td><!--
                                <td>
                                    <span class="badge badge-warning">{{ $studentData['belum_hadir_count'] }}</span>
                                </td>
                                <
                                <td>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar js-progress-width {{ $studentData['attendance_percentage'] >= 80 ? 'bg-success' : ($studentData['attendance_percentage'] >= 50 ? 'bg-warning' : 'bg-danger') }}"
                                             role="progressbar"
                                             data-width="{{ (int) $studentData['attendance_percentage'] }}"
                                             aria-valuenow="{{ $studentData['attendance_percentage'] }}"
                                             aria-valuemin="0"
                                             aria-valuemax="100">
                                            {{ (int) $studentData['attendance_percentage'] }}%
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($studentData['attendance_percentage'] >= 80)
                                        <span class="badge badge-success">Baik</span>
                                    @elseif($studentData['attendance_percentage'] >= 50)
                                        <span class="badge badge-warning">Cukup</span>
                                    @else
                                        <span class="badge badge-danger">Kurang</span>
                                    @endif
                                </td>
                            </tr> -->
                        @empty
                            <tr>
                                <td colspan="10" class="text-center">Tidak ada data siswa</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted small">
                    Menampilkan {{ $paginatedStudentsWithStats->firstItem() }}–{{ $paginatedStudentsWithStats->lastItem() }} dari {{ $paginatedStudentsWithStats->total() }} data
                </div>
                <div>
                    {{ $paginatedStudentsWithStats->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // If progress bars are used later, keep helper ready
    document.querySelectorAll('.js-progress-width').forEach(function(el){
        var value = parseInt(el.getAttribute('data-width') || '0', 10);
        el.style.width = value + '%';
    });
});
</script>
@endsection
