<aside class="main-sidebar sidebar-light-success elevation-2">
    <a href="{{ route('admin.dashboard') }}" class="brand-link">
        <img src="{{ asset('assets/img/icons/icon.png') }}" alt="MANAJEMEN" class="brand-image" style="opacity: .8">
        <span class="brand-text font-weight-bold text-success">DESA BUNGKU</span>
    </a>
    <div class="sidebar os-theme-dark">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="{{ asset(AuthAdmin()->getFoto()) }}" alt="User Image" class="img-circle elevation-2">
            </div>
            <div class="info">
                <a href="javascript:;" class="d-block">{{ AuthAdmin()->nama }}</a>
            </div>
        </div>
        <div class="form-inline">
            <div class="input-group" data-widget="sidebar-search">
                <input type="search" class="form-control form-control-sidebar" placeholder="Cari..." aria-label="Search">
                <div class="input-group-append">
                    <button class="btn btn-sidebar">
                        <i class="fa fa-sharp fa-solid fa-magnifying-glass"></i>
                    </button>
                </div>
            </div>
        </div>
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link @active('admin/dashboard')">
                        <i class="nav-icon fa fa-solid fa-sharp fa-gauge-high" style="font-size: 1rem;"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-header text-secondary text-bold">Data</li>
                <li class="nav-item">
                    <a href="{{ route('admin.kades') }}" class="nav-link @active('admin/kades')">
                        <i class="nav-icon fa fa-solid fa-sharp fa-user-tie" style="font-size: 1rem;"></i>
                        <p>Kades</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.penduduk') }}" class="nav-link @active('admin/penduduk')">
                        <i class="nav-icon fa fa-solid fa-sharp fa-users" style="font-size: 1rem;"></i>
                        <p>Penduduk</p>
                    </a>
                </li>
                <li class="nav-header text-secondary text-bold">Pelayanan</li>
                <li class="nav-item">
                    <a href="{{ route('admin.pengajuan') }}" class="nav-link @active('admin/pengajuan')">
                        <i class="nav-icon fa fa-solid fa-sharp fa-envelope-open-text" style="font-size: 1rem;"></i>
                        <p>Pengajuan Surat</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.pengaduan') }}" class="nav-link @active('admin/pengaduan')">
                        <i class="nav-icon fa fa-solid fa-sharp fa-comments" style="font-size: 1rem;"></i>
                        <p>Pengaduan Masyarakat</p>
                    </a>
                </li>
                <li class="nav-header text-secondary text-bold">Lainnya</li>
                {{-- <li class="nav-item">
                    <a href="{{ route('admin.pengumuman') }}" class="nav-link @active('admin/pengumuman')">
                        <i class="nav-icon fa fa-solid fa-sharp fa-bullhorn" style="font-size: 1rem;"></i>
                        <p>Pengumuman</p>
                    </a>
                </li> --}}
                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}" id="logout-form" style="display: none;">
                        @csrf
                    </form>
                    <a href="javascript:;" class="nav-link" onclick="document.getElementById('logout-form').submit();">
                        <i class="nav-icon fa fa-solid fa-sharp fa-sign-out-alt" style="font-size: 1rem;"></i>
                        <p>Logout</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
