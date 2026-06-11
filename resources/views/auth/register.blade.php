<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Presensi Anggota ORBIT4 - SMK Negeri 4 Bandung">
    <meta name="author" content="ORBIT SMKN 4 Bandung   ">

    <title>Orbit4 - Register</title>

    <!-- Custom fonts for this template-->
    <link href="{{ asset('assets/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="{{ asset('assets/css/sb-admin-2.css') }}" rel="stylesheet">
    <link rel="icon" href="{{ asset('assets/img/logo_ORBIT.png') }}">
</head>

<body class="bg-gradient-primary">

    <div class="container">

        <!-- Outer Row -->
        <div class="row justify-content-center">

            <div class="col-xl-10 col-lg-12 col-md-9">

                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <!-- Nested Row within Card Body -->
                        <div class="row">
                            <div class="col-lg-6 d-flex align-items-center justify-content-center padding-top-100">
                                <img src="{{ asset('assets/img/Logo_ORBIT.png') }}" class="img-fluid" style="width: 50%; padding-top: 20px;">
                            </div>
                            <div class="col-lg-6">
                                <div class="p-5">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4">Tambah Akun Siswa</h1>
                                    </div>
                                    <form class="user" action="{{ ($isAdmin ?? false) ? route('admin.register.post') : '/' }}" method="POST">
                                        @csrf
                                        @php
                                        $messagesuccess = Session::get('success');
                                        $messageerror = Session::get('error');
                                        @endphp
                                        @if(Session::get('success'))
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <i class="fas fa-check-circle"></i>
                                            {{ $messagesuccess }}
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        @endif
                                        @if(Session::get('error'))
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            <i class="fas fa-exclamation-triangle"></i>
                                            {{ $messageerror }}
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        @endif
                                        @if ($errors->any())
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            <i class="fas fa-exclamation-triangle"></i>
                                            <ul class="mb-0">
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        @endif
                                        <div class="form-group">
                                            <input type="email" name="email" class="form-control form-control-user @error('email') is-invalid @enderror"
                                                id="exampleInputEmail" aria-describedby="emailHelp"
                                                placeholder="Enter Email Address..." value="{{ old('email') }}">
                                        </div>
                                        <div class="form-group">
                                            <input type="text" name="nama_lengkap" class="form-control form-control-user @error('nama_lengkap') is-invalid @enderror"
                                                id="exampleInputName" placeholder="Nama Lengkap" value="{{ old('nama_lengkap') }}">
                                        </div>
                                        <div class="form-group">
                                            <input type="text" name="kelas" class="form-control form-control-user @error('kelas') is-invalid @enderror"
                                                id="exampleInputKelas" placeholder="Kelas" value="{{ old('kelas') }}">
                                        </div>
                                        <div class="form-group">
                                            <select id="exampleInputDivisi" name="divisi" class="form-control form-control-user @error('divisi') is-invalid @enderror">
                                                <option value="" disabled {{ old('divisi') ? '' : 'selected' }}>Pilih Divisi (opsional)</option>
                                                <option value="RPL" {{ old('divisi') === 'RPL' ? 'selected' : '' }}>RPL</option>
                                                <option value="TKJ" {{ old('divisi') === 'TKJ' ? 'selected' : '' }}>TKJ</option>
                                                <option value="MM" {{ old('divisi') === 'MM' ? 'selected' : '' }}>MM</option>
                                            </select>
                                            <small id="divisiSelectedHint" class="form-text text-muted mt-1" style="display:none;">Divisi dipilih: <strong id="divisiSelectedLabel"></strong></small>
                                        </div>
                                        <div class="form-group">
                                            <input type="text" name="no_hp" class="form-control form-control-user @error('no_hp') is-invalid @enderror"
                                                id="exampleInputPhone" placeholder="Nomor HP" value="{{ old('no_hp') }}">
                                        </div>
                                        <div class="form-group">
                                            <select id="exampleInputGender" name="gender" class="form-control form-control-user @error('gender') is-invalid @enderror">
                                                <option value="" disabled {{ old('gender') ? '' : 'selected' }}>Pilih Gender (opsional)</option>
                                                <option value="L" {{ old('gender') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                                                <option value="P" {{ old('gender') === 'P' ? 'selected' : '' }}>Perempuan</option>
                                            </select>
                                            <small id="genderSelectedHint" class="form-text text-muted mt-1" style="display:none;">Gender dipilih: <strong id="genderSelectedLabel"></strong></small>
                                        </div>
                                        <div class="form-group">
                                            <input type="password" name="password" class="form-control form-control-user @error('password') is-invalid @enderror"
                                                id="exampleInputPassword" placeholder="Password">
                                        </div>
                                        <div class="form-group">
                                            <input type="password" name="password_confirmation" class="form-control form-control-user"
                                                id="exampleInputPasswordConfirmation" placeholder="Konfirmasi Password">
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-user btn-block">
                                            Daftar
                                        </button>
                                    </form>
                                    <hr>
                                    <div class="text-center">
                                            <a class="small" href="{{ $isAdmin ?? false ? route('admin.dashboard') : '/' }}">{{ $isAdmin ?? false ? 'Kembali ke Dashboard' : 'Kembali ke Login' }}</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{ asset('assets/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{ asset('assets/js/sb-admin-2.min.js') }}"></script>

    <script>
    (function(){
        // Gender field handling
        var sel = document.getElementById('exampleInputGender');
        var hint = document.getElementById('genderSelectedHint');
        var label = document.getElementById('genderSelectedLabel');
        function render(){
            if(!sel) return;
            var val = sel.value || '';
            var text = sel.options && sel.selectedIndex >= 0 ? sel.options[sel.selectedIndex].text : '';
            if(val){
                if(label) label.textContent = text;
                if(hint) hint.style.display = '';
            } else {
                if(hint) hint.style.display = 'none';
            }
        }
        if(sel){ sel.addEventListener('change', render); render(); }

        // Divisi field handling
        var selDivisi = document.getElementById('exampleInputDivisi');
        var hintDivisi = document.getElementById('divisiSelectedHint');
        var labelDivisi = document.getElementById('divisiSelectedLabel');
        function renderDivisi(){
            if(!selDivisi) return;
            var val = selDivisi.value || '';
            var text = selDivisi.options && selDivisi.selectedIndex >= 0 ? selDivisi.options[selDivisi.selectedIndex].text : '';
            if(val){
                if(labelDivisi) labelDivisi.textContent = text;
                if(hintDivisi) hintDivisi.style.display = '';
            } else {
                if(hintDivisi) hintDivisi.style.display = 'none';
            }
        }
        if(selDivisi){ selDivisi.addEventListener('change', renderDivisi); renderDivisi(); }
    })();
    </script>

</body>

</html>


