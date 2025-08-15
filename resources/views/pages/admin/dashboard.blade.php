<x-admin-layout :title="$title">
    <x-breadcrumb title="Dashboard">
        <li class="breadcrumb-item active">
            <p>Dashboard</p>
        </li>
    </x-breadcrumb>

    <x-content>
        <x-widget-4 title="Total Penduduk" color="success" icon="fa-users" link="{{ route('admin.penduduk') }}">
            {{ $totalPenduduk }}
        </x-widget-4>

        <x-widget-4 title="Total Pengajuan Terbaru" color="success" icon="fa-paper-plane" link="{{ route('admin.pengajuan') }}">
            {{ $totalPengajuanTerbaru }}
        </x-widget-4>

        <x-widget-4 title="Total Pengaduan Terbaru" color="success" icon="fa-bullhorn" link="{{ route('admin.pengaduan') }}">
            {{ $totalPengaduanTerbaru }}
        </x-widget-4>

        {{-- <x-card>
            <x-card-header title="Aktivitas User"></x-card-header>
            <x-card-body>
                <x-table>
                    @slot('thead')
                        <tr>
                            <th width="1%">No</th>
                            <th>User</th>
                            <th>Aksi</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th>Waktu</th>
                        </tr>
                    @endslot
                </x-table>
            </x-card-body>
        </x-card> --}}
    </x-content>
</x-admin-layout>
