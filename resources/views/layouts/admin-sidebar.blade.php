<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/admin/dashboard">
        <div class="sidebar-brand-icon">
            <img src="{{ asset('assets/img/Logo_ORBIT.png') }}" >
        </div>
        <div class="sidebar-brand-text mx-3">Admin Panel</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Manajemen Presensi
    </div>

    <!-- Nav Item - Daftar Presensi -->
    <li class="nav-item {{ request()->routeIs('admin.attendance-list') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.attendance-list') }}">
            <i class="fas fa-fw fa-list"></i>
            <span>Daftar Presensi</span>
        </a>
    </li>

    <!-- Nav Item - Pengaturan Lokasi -->
    <li class="nav-item {{ request()->routeIs('admin.location-settings') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.location-settings') }}">
            <i class="fas fa-fw fa-map-marker-alt"></i>
            <span>Pengaturan Lokasi</span>
        </a>
    </li>

    <!-- Nav Item - Export Data -->
    <li class="nav-item {{ request()->routeIs('admin.export*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.export') }}">
            <i class="fas fa-fw fa-download"></i>
            <span>Export Data</span>
        </a>
    </li>

    <!-- Nav Item - Ringkasan Presensi Siswa -->
    <li class="nav-item {{ request()->routeIs('admin.student-attendance-summary*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.student-attendance-summary') }}">
            <i class="fas fa-fw fa-chart-bar"></i>
            <span>Ringkasan Presensi Siswa</span>
        </a>
    </li>

    <!-- Nav Item - Riwayat Aktivitas Admin -->
    <li class="nav-item {{ request()->routeIs('admin.activity-logs') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.activity-logs') }}">
            <i class="fas fa-fw fa-history"></i>
            <span>Riwayat Aktivitas</span>
        </a>
    </li>

    <!-- Nav Item - Reset Presensi
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseReset" aria-expanded="false" aria-controls="collapseReset">
            <i class="fas fa-fw fa-undo"></i>
            <span>Reset Presensi</span>
        </a>
        <div id="collapseReset" class="collapse" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <form method="POST" action="{{ route('admin.reset.day', ['action' => 'belum_hadir']) }}" class="collapse-item">
                    @csrf
                    <input type="hidden" name="start_date" value="{{ request('start_date', now()->toDateString()) }}">
                    <input type="hidden" name="end_date" value="{{ request('end_date', now()->toDateString()) }}">
                    <button type="submit" class="btn btn-link p-0">Reset Hari</button>
                </form>
                <form method="POST" action="{{ route('admin.reset.week', ['action' => 'belum_hadir']) }}" class="collapse-item">
                    @csrf
                    <input type="hidden" name="start_date" value="{{ \Carbon\Carbon::parse(request('start_date', now()->toDateString()))->startOfWeek(\Carbon\Carbon::THURSDAY)->toDateString() }}">
                    <input type="hidden" name="end_date" value="{{ \Carbon\Carbon::parse(request('end_date', now()->toDateString()))->endOfWeek(\Carbon\Carbon::WEDNESDAY)->toDateString() }}">
                    <button type="submit" class="btn btn-link p-0">Reset Minggu</button>
                </form>
            </div>
        </div>
    </li>
--> <hr class="sidebar-divider">

    <div class="sidebar-heading">
        Manajemen Akun
    </div>

    <!-- Nav Item - Tambah Akun User -->
    <li class="nav-item {{ request()->routeIs('admin.register*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.register') }}">
            <i class="fas fa-fw fa-plus"></i>
            <span>Tambah Anggota</span>
        </a>
    </li>

    <!-- Nav Item - Manajemen Siswa -->
    <li class="nav-item {{ request()->routeIs('admin.students*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.students') }}">
            <i class="fas fa-fw fa-users-cog"></i>
            <span>Manajemen Siswa</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
<!--    <div class="sidebar-heading">
        Manajemen Sistem
    </div>

     Nav Item - Manajemen Siswa
    <li class="nav-item {{ request()->routeIs('admin.students.*') ? 'active' : '' }}">
        <a class="nav-link" href="#">
            <i class="fas fa-fw fa-users"></i>
            <span>Manajemen Siswa</span>
        </a>
    </li>

     Admin Management (Super Admin Only)
    @if(Auth::guard('admin')->user()->isSuperAdmin())
     Nav Item - Manajemen Admin
    <li class="nav-item {{ request()->routeIs('admin.admins.*') ? 'active' : '' }}">
        <a class="nav-link" href="#">
            <i class="fas fa-fw fa-user-shield"></i>
            <span>Manajemen Admin</span>
        </a>
    </li>
    @endif

     Nav Item - Laporan
    <li class="nav-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
        <a class="nav-link" href="#">
            <i class="fas fa-fw fa-chart-bar"></i>
            <span>Laporan</span>
        </a>
    </li> -->

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

    <!-- Sidebar Message -->
    <div class="sidebar-card d-none d-lg-flex">
        <img class="sidebar-card-illustration mb-2" src="{{ asset('assets/img/undraw_rocket.svg') }}" alt="...">
        <p class="text-center mb-2"><strong>Admin Panel</strong> - Sistem Presensi Orbit</p>
        <p class="text-center mb-2"><small>Role: {{ Auth::guard('admin')->user()->role }}</small></p>
    </div>

</ul>
