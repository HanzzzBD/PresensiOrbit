<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/dashboard">
                <div class="sidebar-brand-icon">
                    <img src="{{ asset('assets/img/Logo_ORBIT.png') }}" >
                </div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item {{ request()->routeIs('index') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('index') }}">
                    <i class="fas fa-fw fa-home"></i>
                    <span>Dashboard</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Presensi
            </div>

            <!-- Nav Item - Presensi -->
            <li class="nav-item {{ request()->routeIs('presensi.index') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('presensi.index') }}">
                    <i class="fas fa-fw fa-calendar-check"></i>
                    <span>Presensi</span></a>
            </li>
            <div class="sidebar-heading">
                settings
            </div>

            <!-- Nav Item - Edit Profile -->
            <li class="nav-item {{ request()->routeIs('profile.update') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('profile.update') }}">
                    <i class="fas fa-fw fa-user-edit"></i>
                    <span>Edit Profil</span></a>
            </li>

            <!-- Nav Item - Profile -->

            <!-- Admin Only Section -->
            @if(Auth::guard('siswa')->check() && Auth::guard('siswa')->user()->email === 'admin@orbit.com')
            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Admin Panel
            </div>

            <!-- Nav Item - Admin Dashboard -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-fw fa-cogs"></i>
                    <span>Dashboard Admin</span></a>
            </li>

            <!-- Nav Item - Daftar Presensi -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.attendance-list') }}">
                    <i class="fas fa-fw fa-list"></i>
                    <span>Daftar Presensi</span></a>
            </li>

            <!-- Nav Item - Pengaturan Lokasi -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.location-settings') }}">
                    <i class="fas fa-fw fa-map-marker-alt"></i>
                    <span>Pengaturan Lokasi</span></a>
            </li>
            @endif

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

            <!-- Sidebar Message -->
            <div class="sidebar-card d-none d-lg-flex">
                <img class="sidebar-card-illustration mb-2" src="{{ asset('assets/img/undraw_rocket.svg') }}" alt="...">
                <p class="text-center mb-2"><strong>Sistem Presensi Orbit</strong> - Sistem presensi berbasis lokasi</p>
                <a class="btn btn-success btn-sm" href="{{ route('presensi.index') }}">Presensi Sekarang!</a>
            </div>

        </ul>