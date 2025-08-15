<header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">
        <a href="/" class="logo d-flex align-items-center me-auto">
            <h1 class="sitename">Desa Bungku</h1>
        </a>
        <nav id="navmenu" class="navmenu">
            <ul>
                <li><a href="/" class="@active('/')">Beranda</a></li>
                <li class="dropdown">
                    <a href="#"><span>Pelayanan</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                    <ul>
                        <li><a href="{{ route('utama.cekNIKFormPengajuan') }}" class="@active('pengajuan')">Pengajuan Surat</a></li>
                        <li><a href="{{ route('utama.cekNIKFormPengajuanRiwayat') }}" class="@active('riwayat') || @active('riwayat/pengajuan*')">Cek Status Pengajuan</a></li>
                        <li><a href="{{ route('utama.pengaduanForm') }}" class="@active('pengaduan')">Pengaduan Masyarakat</a></li>
                    </ul>
                </li>
                @auth
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                    <a href="{{ route('logout') }}" class="btn btn-success ms-4" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        Keluar
                    </a>
                @else
                    <li class="nav-item dropdown">
                        <button class="btn btn-success dropdown-toggle ms-4" data-bs-toggle="dropdown" aria-expanded="false">
                            Login
                        </button>
                        <ul class="dropdown-menu dropdown-menu-dark">
                            <li><a href="{{ route('login.role', ['role' => 'admin']) }}" class="dropdown-item">Login Admin</a></li>
                            <li><a href="{{ route('login.role', ['role' => 'kades']) }}" class="dropdown-item">Login Kades</a></li>
                            <li><a href="{{ route('login.role', ['role' => 'penduduk']) }}" class="dropdown-item">Login Penduduk</a></li>
                        </ul>
                    </li>
                @endauth
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>
    </div>
</header>
