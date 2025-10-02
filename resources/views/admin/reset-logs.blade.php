@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Riwayat Reset Presensi</h1>
    </div>

    <div class="card mb-3">
        <div class="card-header">Filter</div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reset-logs') }}">
                <div class="form-row">
                    <div class="form-group col-md-3">
                        <label>Admin</label>
                        <input type="text" name="admin" value="{{ request('admin') }}" class="form-control" placeholder="email/nama admin">
                    </div>
                    <div class="form-group col-md-3">
                        <label>Aksi</label>
                        <select name="action" class="form-control">
                            <option value="">Semua</option>
                            <option value="reset_day" {{ request('action')==='reset_day' ? 'selected' : '' }}>Reset Hari</option>
                            <option value="reset_range" {{ request('action')==='reset_range' ? 'selected' : '' }}>Reset Rentang</option>
                            <option value="reset_all" {{ request('action')==='reset_all' ? 'selected' : '' }}>Reset Semua</option>
                        </select>
                    </div>
                    <div class="form-group col-md-3">
                        <label>Tanggal Mulai</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control">
                    </div>
                    <div class="form-group col-md-3">
                        <label>Tanggal Akhir</label>
                        <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control">
                    </div>
                </div>
                <button class="btn btn-primary">Filter</button>
                <a href="{{ route('admin.reset-logs') }}" class="btn btn-secondary">Reset</a>
            </form>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Riwayat Reset</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Admin</th>
                            <th>Aksi</th>
                            <th>Rentang Tanggal</th>
                            <th>Jumlah Data Terpengaruh</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                        <tr>
                            <td>{{ $log->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i:s') }}</td>
                            <td>
                                <div>{{ $log->admin_name ?? '-' }}</div>
                                <div class="text-muted small">{{ $log->admin_email }}</div>
                            </td>
                            <td>
                                @if($log->action==='reset_day')
                                    <span class="badge badge-info">Reset Hari</span>
                                @elseif($log->action==='reset_range')
                                    <span class="badge badge-warning">Reset Rentang</span>
                                @else
                                    <span class="badge badge-danger">Reset Semua</span>
                                @endif
                            </td>
                            <td>
                                @if($log->start_date || $log->end_date)
                                    {{ $log->start_date ?? '-' }} s/d {{ $log->end_date ?? '-' }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $log->affected_records }}</td>
                            <td>{{ $log->notes ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center">Belum ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection


