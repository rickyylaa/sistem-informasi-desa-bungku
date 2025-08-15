<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a href="#" class="nav-link" data-widget="pushmenu" role="button">
                <i class="fa-sharp fa-solid fa-bars"></i>
            </a>
        </li>
    </ul>
    <ul class="navbar-nav ml-auto">
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
                <i class="fa-sharp fa-regular fa-bell"></i>
                @if ($totalNotif > 0)
                    <span class="badge badge-info navbar-badge">{{ $totalNotif }}</span>
                @endif
            </a>
            <div class="dropdown-menu dropdown-menu-xl dropdown-menu-right">
                <span class="dropdown-item dropdown-header">{{ $totalNotif }} Pemberitahuan</span>
                @foreach ($notifPengajuan as $pengajuan)
                    <div class="dropdown-divider"></div>
                    <a href="{{ route('kades.pengajuanRead', $pengajuan->id) }}" class="dropdown-item">
                        <i class="fa-sharp fa-solid fa-envelope-open-text mr-2"></i>
                        Pengajuan Surat: ({{ $pengajuan->jenis_surat_singkat }})
                        <span class="float-right text-muted text-sm">
                            {{ $pengajuan->tanggal_pengajuan->diffForHumans() }}
                        </span>
                    </a>
                @endforeach
            </div>
        </li>
        <li class="nav-item dropdown">
            <a href="#" class="nav-link" data-toggle="dropdown" aria-expanded="false">
                Halo, {{ AuthKades()->getNama() }} <i class="fa-sharp fa-solid fa-user ml-2"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right">
                <span class="dropdown-item dropdown-header text-dark">
                    {{ AuthKades()->nama }}
                </span>
                <div class="dropdown-divider"></div>
                <form method="POST" action="{{ route('logout') }}" id="logout-form" style="display: none;">
                    @csrf
                </form>
                <a href="javascript:;" class="dropdown-item" onclick="document.getElementById('logout-form').submit();">
                    <i class="nav-icon fa-sharp fa-solid fa-arrow-right-from-bracket mr-2" style="font-size: 0.9rem;"></i>Logout
                </a>
            </div>
        </li>
    </ul>
</nav>
