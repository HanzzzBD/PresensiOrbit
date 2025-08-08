@extends('layouts.user')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Riwayat Presensi</h1>
    </div>

    <!-- Filter Section -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filter Riwayat</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('riwayat-presensi.index') }}">
                <div class="row">
                    <div class="col-md-4">
                        <label for="start_date">Tanggal Mulai</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" 
                               value="{{ $startDate }}" placeholder="Pilih tanggal mulai">
                    </div>
                    <div class="col-md-4">
                        <label for="end_date">Tanggal Akhir</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" 
                               value="{{ $endDate }}" placeholder="Pilih tanggal akhir">
                    </div>
                    <div class="col-md-4">
                        <label>&nbsp;</label>
                        <div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search fa-sm"></i> Filter
                            </button>
                            <a href="{{ route('riwayat-presensi.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times fa-sm"></i> Reset
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Presensi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalPresensi }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Hadir</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalHadir }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Total Tidak Hadir</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalTidakHadir }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-times-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Presensi Records Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Riwayat Presensi</h6>
        </div>
        <div class="card-body">
            @if($presensiRecords->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Waktu</th>
                                <th>Status</th>
                                <th>Lokasi</th>
                                <th>Jarak</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($presensiRecords as $index => $presensi)
                                <tr>
                                    <td>{{ $index + 1 + ($presensiRecords->currentPage() - 1) * $presensiRecords->perPage() }}</td>
                                    <td>{{ date('d/m/Y', strtotime($presensi->date)) }}</td>
                                    <td>{{ $presensi->time ? date('H:i:s', strtotime($presensi->time)) : '-' }}</td>
                                    <td>
                                        @if($presensi->status == 'hadir')
                                            <span class="badge badge-success">Hadir</span>
                                        @elseif($presensi->status == 'tidak_hadir')
                                            <span class="badge badge-danger">Tidak Hadir</span>
                                        @else
                                            <span class="badge badge-secondary">{{ ucfirst($presensi->status) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($presensi->latitude && $presensi->longitude)
                                            {{ number_format($presensi->latitude, 6) }}, {{ number_format($presensi->longitude, 6) }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if($presensi->latitude && $presensi->longitude)
                                            @php
                                                $location = \App\Models\Location::first();
                                                if ($location) {
                                                    $distance = \App\Http\Controllers\PresensiController::calculateDistance(
                                                        $presensi->latitude,
                                                        $presensi->longitude,
                                                        $location->latitude,
                                                        $location->longitude
                                                    );
                                                    echo round($distance, 2) . ' m';
                                                } else {
                                                    echo '-';
                                                }
                                            @endphp
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $presensiRecords->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-calendar-times fa-3x text-gray-300 mb-3"></i>
                    <h5 class="text-gray-500">Tidak ada data presensi</h5>
                    <p class="text-gray-400">Belum ada riwayat presensi untuk periode yang dipilih.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection 