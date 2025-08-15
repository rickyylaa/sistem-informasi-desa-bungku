<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\Penduduk;
use App\Models\Pengaduan;
use App\Models\PengajuanSurat;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $hari = Carbon::now()->day;
        $bulan = Carbon::now()->month;
        $tahun = Carbon::now()->year;

        $totalPengajuanTerbaru = PengajuanSurat::whereDay('created_at', $hari)
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->count();

        $totalPengaduanTerbaru = Pengaduan::whereDay('created_at', $hari)
            ->whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->count();

        $totalPenduduk = Penduduk::count();

        return view('pages.admin.dashboard', compact('totalPenduduk', 'totalPengajuanTerbaru', 'totalPengaduanTerbaru'), [
            'title' => 'Dashboard Admin - Sistem Informasi Desa Bungku'
        ]);
    }
}
