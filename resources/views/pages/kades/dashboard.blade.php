<x-kades-layout :title="$title">
    <x-breadcrumb title="Dashboard">
        <li class="breadcrumb-item active">
            <p>Dashboard</p>
        </li>
    </x-breadcrumb>

    <x-content>
        <x-widget-4 title="Total Penduduk" color="success" icon="fa-users" link="#">
            {{ $totalPenduduk }}
        </x-widget-4>

        <x-widget-4 title="Total Pengajuan Terbaru" color="success" icon="fa-paper-plane" link="3">
            {{ $totalPengajuanTerbaru }}
        </x-widget-4>

        <x-widget-4 title="Total Pengaduan Terbaru" color="success" icon="fa-bullhorn" link="#">
            {{ $totalPengaduanTerbaru }}
        </x-widget-4>
    </x-content>
</x-kades-layout>
