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
                                    @php
                                        $defaultAvatar = $user->gender === 'P' ? asset('assets/img/undraw_profile_3.svg') : asset('assets/img/undraw_profile.svg');
                                    @endphp
                                    <img id="avatarPreview" src="{{ $user->avatar ? asset('storage/'.$user->avatar) : $defaultAvatar }}" class="avatar-img" alt="Avatar">
                                    <button type="button" id="btnPickAvatar" class="avatar-btn"><i class="fas fa-camera"></i></button>
                                </div>
                                <div>
                                    <input type="file" name="avatar" id="avatar" accept="image/*" capture="environment" class="d-none @error('avatar') is-invalid @enderror">
                                    <div class="btn-group mb-2" role="group">
                                        <button type="button" id="btnChangeAvatar" class="btn btn-primary btn-sm"><i class="fas fa-upload mr-1"></i>Ubah Foto</button>
                                        <button type="button" id="btnRemoveAvatar" class="btn btn-outline-danger btn-sm" {{ $user->avatar ? '' : 'disabled' }}><i class="fas fa-trash mr-1"></i>Hapus</button>
                                    </div>
                                    <input type="hidden" name="remove_avatar" id="remove_avatar" value="0">
                                    @error('avatar')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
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
                            <label for="divisi">Divisi</label>
                            <select id="divisi" name="divisi" class="form-control @error('divisi') is-invalid @enderror">
                                <option value="" {{ old('divisi', $user->divisi) === null ? 'selected' : '' }}>Pilih Divisi (opsional)</option>
                                <option value="RPL" {{ old('divisi', $user->divisi) === 'RPL' ? 'selected' : '' }}>RPL</option>
                                <option value="TKJ" {{ old('divisi', $user->divisi) === 'TKJ' ? 'selected' : '' }}>TKJ</option>
                                <option value="MM" {{ old('divisi', $user->divisi) === 'MM' ? 'selected' : '' }}>MM</option>
                            </select>
                            @error('divisi')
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
                            <label for="gender">Gender</label>
                            <select id="gender" name="gender" class="form-control @error('gender') is-invalid @enderror">
                                <option value="" {{ old('gender', $user->gender) === null ? 'selected' : '' }}>Pilih Gender (opsional)</option>
                                <option value="L" {{ old('gender', $user->gender) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('gender', $user->gender) === 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            @error('gender')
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

                    <!-- Crop Modal -->
                    <div class="modal fade" id="cropModal" tabindex="-1" role="dialog" aria-labelledby="cropModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 520px;">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="cropModalLabel">Potong Gambar</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div style="width:100%; max-height:60vh; overflow:hidden;">
                                        <img id="cropImage" alt="Preview" style="max-width:100%; display:block;" />
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal" id="btnCancelCrop">Batal</button>
                                    <button type="button" class="btn btn-primary" id="btnApplyCrop">Simpan Potongan</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @push('scripts')
                    <script>
                        document.addEventListener('DOMContentLoaded', function(){
                            var input = document.getElementById('avatar');
                            var preview = document.getElementById('avatarPreview');
                            var hiddenRemove = document.getElementById('remove_avatar');
                            var btnChange = document.getElementById('btnChangeAvatar');
                            var btnPick = document.getElementById('btnPickAvatar');
                            var btnRemove = document.getElementById('btnRemoveAvatar');
                            var defaultAvatar = "{{ $defaultAvatar }}";
                            var currentAvatar = "{{ $user->avatar ? asset('storage/'.$user->avatar) : $defaultAvatar }}";

                            function triggerPicker(){ input && input.click(); }
                            var ua = navigator.userAgent || '';
                            var isMobile = /Android|iPhone|iPad|iPod/i.test(ua);
                            if(btnChange){
                                btnChange.addEventListener('click', function(){
                                    if(!input){ return; }
                                    // On mobile: open gallery/file manager (no camera capture)
                                    if(isMobile){
                                        try {
                                            input.setAttribute('accept', 'image/*');
                                            input.removeAttribute('capture');
                                        } catch(e) {}
                                    }
                                    input.click();
                                });
                            }
                            if(btnPick){
                                btnPick.addEventListener('click', function(){
                                    if(!input){ return; }
                                    // On mobile: force camera capture
                                    if(isMobile){
                                        try {
                                            input.setAttribute('accept', 'image/*');
                                            input.setAttribute('capture', 'environment');
                                        } catch(e) {}
                                    }
                                    input.click();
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

                            // Load Cropper.js CSS/JS dynamically
                            function ensureCropperLoaded(cb){
                                var existing = window.Cropper;
                                if(existing){ cb(); return; }
                                var link = document.createElement('link');
                                link.rel = 'stylesheet';
                                link.href = 'https://unpkg.com/cropperjs@1.6.2/dist/cropper.min.css';
                                document.head.appendChild(link);
                                var script = document.createElement('script');
                                script.src = 'https://unpkg.com/cropperjs@1.6.2/dist/cropper.min.js';
                                script.onload = cb;
                                document.body.appendChild(script);
                            }

                            var cropper = null;
                            var cropImg = document.getElementById('cropImage');
                            var btnApplyCrop = document.getElementById('btnApplyCrop');
                            var $cropModal = $('#cropModal');

                            function openCropper(file){
                                var url = URL.createObjectURL(file);
                                cropImg.src = url;
                                $cropModal.modal('show');
                                ensureCropperLoaded(function(){
                                    if(cropper){ cropper.destroy(); }
                                    cropper = new window.Cropper(cropImg, {
                                        aspectRatio: 1,
                                        viewMode: 1,
                                        dragMode: 'move',
                                        autoCropArea: 1,
                                        background: false,
                                        responsive: true,
                                        checkOrientation: true
                                    });
                                });
                            }

                            if(input){
                                input.addEventListener('change', function(){
                                    const file = this.files && this.files[0];
                                    if(file){
                                        hiddenRemove.value = '0';
                                        if(btnRemove) btnRemove.classList.remove('active');
                                        if(btnRemove) btnRemove.disabled = false;
                                        // Open cropper instead of directly previewing
                                        openCropper(file);
                                    }
                                });
                            }

                            if(btnApplyCrop){
                                btnApplyCrop.addEventListener('click', function(){
                                    if(!cropper) return;
                                    var canvas = cropper.getCroppedCanvas({
                                        imageSmoothingEnabled: true,
                                        imageSmoothingQuality: 'high'
                                    });
                                    canvas.toBlob(function(blob){
                                        if(!blob) return;
                                        var croppedFile = new File([blob], 'avatar.jpg', { type: 'image/jpeg', lastModified: Date.now() });
                                        var dt = new DataTransfer();
                                        dt.items.add(croppedFile);
                                        input.files = dt.files;
                                        // Update preview
                                        preview.src = URL.createObjectURL(croppedFile);
                                        // Close modal and cleanup
                                        $cropModal.modal('hide');
                                        cropper.destroy();
                                        cropper = null;
                                        cropImg.src = '';
                                    }, 'image/jpeg', 0.9);
                                });
                            }

                            // Re-render gender hint
                            var selGender = document.getElementById('gender');
                            var hint = document.getElementById('genderSelectedHint');
                            var label = document.getElementById('genderSelectedLabel');
                            function renderGender(){
                                if(!selGender) return;
                                var val = selGender.value || '';
                                var text = selGender.options && selGender.selectedIndex >= 0 ? selGender.options[selGender.selectedIndex].text : '';
                                if(val){
                                    if(label) label.textContent = text;
                                    if(hint) hint.style.display = '';
                                } else {
                                    if(hint) hint.style.display = 'none';
                                }
                            }
                            if(selGender){ selGender.addEventListener('change', renderGender); renderGender(); }
                        });
                    </script>
                    @endpush
                </div>
            </div>
        </div>
    </div>
@endsection
