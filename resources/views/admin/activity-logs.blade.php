@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Riwayat Aktivitas Admin</h1>
    </div>

    <div class="card mb-3">
        <div class="card-header">Filter</div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.activity-logs') }}">
                <div class="form-row">
                    <div class="form-group col-md-3">
                        <label>Admin</label>
                        <input type="text" name="admin" value="{{ request('admin') }}" class="form-control" placeholder="email/nama admin">
                    </div>
                    <div class="form-group col-md-3">
                        <label>Aksi</label>
                        <select name="action" class="form-control">
                            <option value="">Semua</option>
                            @foreach(\App\Models\ActivityLog::actionOptions() as $opt)
                                <option value="{{ $opt }}" {{ request('action')===$opt ? 'selected' : '' }}>{{ \Illuminate\Support\Str::of($opt)->replace('_',' ')->title() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-3">
                        <label>Entity</label>
                        <select name="entity_type" class="form-control">
                            <option value="">Semua</option>
                            @foreach(\App\Models\ActivityLog::entityOptions() as $opt)
                                <option value="{{ $opt }}" {{ request('entity_type')===$opt ? 'selected' : '' }}>{{ \Illuminate\Support\Str::of($opt)->replace('_',' ')->title() }}</option>
                            @endforeach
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
                <a href="{{ route('admin.activity-logs') }}" class="btn btn-secondary">Reset</a>
            </form>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Riwayat Aktivitas</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Admin</th>
                            <th>Aksi</th>
                            <th>Entity</th>
                            <th>Catatan</th>
                            <th>Detail</th>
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
                            <td><span class="badge badge-info">{{ \Illuminate\Support\Str::of($log->action)->replace('_',' ')->title() }}</span></td>
                            <td>
                                <div>{{ $log->entity_type ? \Illuminate\Support\Str::of($log->entity_type)->replace('_',' ')->title() : '-' }}</div>
                                <div class="text-muted small">ID: {{ $log->entity_id ?? '-' }}</div>
                            </td>
                            <td>{{ $log->notes ? \Illuminate\Support\Str::of($log->notes)->replace('_',' ')->toString() : '-' }}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-secondary" type="button" data-toggle="collapse" data-target="#detail{{ $log->id }}">Lihat</button>
                            </td>
                        </tr>
                        <tr class="collapse" id="detail{{ $log->id }}">
                            <td colspan="6">
                                @php
                                    $before = (array) ($log->meta_before ?? []);
                                    $after = (array) ($log->meta_after ?? []);
                                    $keys = collect(array_keys($before))->merge(array_keys($after))->unique()->sort()->values();
                                    $hide = ['created_at','updated_at','id'];
                                    $keys = $keys->filter(function($k) use ($hide){ return !in_array($k, $hide, true); });
                                    $formatVal = function($key, $v) {
                                        if (is_null($v) || $v === '') return '-';
                                        if (is_array($v) || is_object($v)) return json_encode($v, JSON_UNESCAPED_UNICODE);
                                        $s = (string)$v;
                                        $isDateLikeKey = \Illuminate\Support\Str::contains($key, ['_at', 'date']);
                                        if ($isDateLikeKey) {
                                            try {
                                                $c = \Carbon\Carbon::parse($s);
                                                // If time present, show with time; else date only
                                                if (preg_match('/\\dT\\d|\\d\\s\\d/', $s)) {
                                                    return $c->timezone('Asia/Jakarta')->format('d/m/Y H:i:s');
                                                }
                                                return $c->timezone('Asia/Jakarta')->toDateString();
                                            } catch (\Throwable $e) {
                                                // fall through
                                            }
                                        }
                                        return $s;
                                    };
                                @endphp
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered mb-2">
                                        <thead>
                                            <tr>
                                                <th style="width: 28%">Field</th>
                                                <th style="width: 36%">Sebelum</th>
                                                <th style="width: 36%">Sesudah</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($keys as $key)
                                                <tr>
                                                    <td class="font-weight-bold">{{ \Illuminate\Support\Str::of($key)->replace('_',' ')->title() }}</td>
                                                    <td>{{ $formatVal($key, $before[$key] ?? null) }}</td>
                                                    <td>{{ $formatVal($key, $after[$key] ?? null) }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="3" class="text-center">Tidak ada detail perubahan</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </td>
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


