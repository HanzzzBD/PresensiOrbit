@extends('layouts.admin')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Manajemen Siswa</h1>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Dashboard
        </a>
    </div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <form method="GET" class="form-inline">
            <input type="text" name="search" class="form-control mr-2" placeholder="Cari nama/email/kelas/divisi" value="{{ request('search') }}" />
            <button class="btn btn-primary" type="submit">Cari</button>
        </form>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Kelas</th>
                        <th>Divisi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        <tr>
                            <td>{{ $student->nama_lengkap }}</td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->kelas }}</td>
                            <td>{{ $student->divisi ?? '-' }}</td>
                            <td>
                                <div class="d-flex">
                                    <a href="{{ route('admin.students.edit', ['email' => $student->email]) }}" class="btn btn-sm btn-warning mr-2">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.students.delete') }}" onsubmit="return confirm('Yakin hapus siswa ini? Semua data presensi terkait juga akan dihapus.');">
                                        @csrf
                                        <input type="hidden" name="email" value="{{ $student->email }}" />
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Tidak ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div>
            {{ $students->withQueryString()->links() }}
        </div>
    </div>
    <div class="card-footer text-muted">
        Menghapus siswa akan menghapus semua rekam presensi terkait (cascade).
    </div>
 </div>
@endsection

