@extends('layouts.user')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Profil</h1>
    </div>

    <!-- Content Row -->
    <div class="row">
        <div class="col-xl-12 col-lg-12">
            <div class="card shadow mb-4">
                <!-- Card Header -->
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Profil</h6>
                </div>
                <!-- Card Body -->
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label>Foto Profil</label>
                            <div class="d-flex align-items-center mb-2">
                                <div class="avatar-uploader mr-3">
                                    <img id="avatarPreview" src="{{ $user->avatar ? asset('storage/'.$user->avatar) : asset('assets/img/undraw_profile.svg') }}" class="avatar-img" alt="Avatar">
                                    <button type="button" id="btnPickAvatar" class="avatar-btn"><i class="fas fa-camera"></i></button>
                                </div>
                                <div>
                                    <input type="file" name="avatar" id="avatar" accept="image/*" class="d-none @error('avatar') is-invalid @enderror">
                                    <div class="btn-group mb-2" role="group">
                                        <button type="button" id="btnChangeAvatar" class="btn btn-primary btn-sm"><i class="fas fa-upload mr-1"></i>Ubah Foto</button>
                                        <button type="button" id="btnRemoveAvatar" class="btn btn-outline-danger btn-sm" {{ $user->avatar ? '' : 'disabled' }}><i class="fas fa-trash mr-1"></i>Hapus</button>
                                    </div>
                                    <input type="hidden" name="remove_avatar" id="remove_avatar" value="0">
                                    @error('avatar')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted d-block">PNG/JPG/WEBP, maks 2MB</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" class="form-control" id="email" value="{{ $user->email }}" readonly>
                            <small class="form-text text-muted">Email tidak dapat diubah</small>
                        </div>

                        <div class="form-group">
                            <label for="nama_lengkap">Nama Lengkap</label>
                            <input type="text" class="form-control @error('nama_lengkap') is-invalid @enderror" 
                                   id="nama_lengkap" name="nama_lengkap" 
                                   value="{{ old('nama_lengkap', $user->nama_lengkap) }}" required>
                            @error('nama_lengkap')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="kelas">Kelas</label>
                            <input type="text" class="form-control @error('kelas') is-invalid @enderror" 
                                   id="kelas" name="kelas" 
                                   value="{{ old('kelas', $user->kelas) }}" required>
                            @error('kelas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="no_hp">Nomor HP</label>
                            <input type="text" class="form-control @error('no_hp') is-invalid @enderror" 
                                   id="no_hp" name="no_hp" 
                                   value="{{ old('no_hp', $user->no_hp) }}" required>
                            @error('no_hp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>
                            <a href="{{ route('index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </form>
                    @push('scripts')
                    <script>
                        document.addEventListener('DOMContentLoaded', function(){
                            var input = document.getElementById('avatar');
                            var preview = document.getElementById('avatarPreview');
                            var hiddenRemove = document.getElementById('remove_avatar');
                            var btnChange = document.getElementById('btnChangeAvatar');
                            var btnPick = document.getElementById('btnPickAvatar');
                            var btnRemove = document.getElementById('btnRemoveAvatar');
                            var defaultAvatar = "{{ asset('assets/img/undraw_profile.svg') }}";
                            var currentAvatar = "{{ $user->avatar ? asset('storage/'.$user->avatar) : asset('assets/img/undraw_profile.svg') }}";

                            function triggerPicker(){ input && input.click(); }
                            if(btnChange) btnChange.addEventListener('click', triggerPicker);
                            if(btnPick) btnPick.addEventListener('click', triggerPicker);

                            if(input){
                                input.addEventListener('change', function(){
                                    const file = this.files && this.files[0];
                                    if(file){
                                        const url = URL.createObjectURL(file);
                                        preview.src = url;
                                        hiddenRemove.value = '0';
                                        if(btnRemove) btnRemove.classList.remove('active');
                                        if(btnRemove) btnRemove.disabled = false;
                                    }
                                });
                            }

                            if(btnRemove){
                                btnRemove.addEventListener('click', function(){
                                    var isActive = this.classList.contains('active');
                                    if(!isActive){
                                        preview.src = defaultAvatar;
                                        hiddenRemove.value = '1';
                                        if(input) input.value = '';
                                        this.classList.add('active');
                                        this.innerHTML = '<i class="fas fa-undo mr-1"></i>Batal Hapus';
                                    } else {
                                        preview.src = currentAvatar;
                                        hiddenRemove.value = '0';
                                        this.classList.remove('active');
                                        this.innerHTML = '<i class="fas fa-trash mr-1"></i>Hapus';
                                    }
                                });
                            }
                        });
                    </script>
                    @endpush
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 