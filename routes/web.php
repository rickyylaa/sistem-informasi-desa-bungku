<?php

use Illuminate\Support\Facades\Route;

Route::prefix('/')->group(function () {
    Route::get('/', [App\Http\Controllers\UtamaController::class, 'index'])->name('utama.index');

    Route::get('/pengajuan', [App\Http\Controllers\UtamaController::class, 'cekNIKFormPengajuan'])->name('utama.cekNIKFormPengajuan');
    Route::post('/cekNIKPengajuanStore', [App\Http\Controllers\UtamaController::class, 'cekNIKPengajuanStore'])->name('utama.cekNIKPengajuanStore');
    Route::get('/pengajuan/{nik}', [App\Http\Controllers\UtamaController::class, 'pengajuanForm'])->name('utama.pengajuanForm');
    Route::post('/pengajuanStore', [App\Http\Controllers\UtamaController::class, 'pengajuanStore'])->name('utama.pengajuanStore');

    Route::get('/riwayat/pengajuan', [App\Http\Controllers\UtamaController::class, 'cekNIKFormPengajuanRiwayat'])->name('utama.cekNIKFormPengajuanRiwayat');
    Route::post('/cekNIKPengajuanRiwayatStore', [App\Http\Controllers\UtamaController::class, 'cekNIKPengajuanRiwayatStore'])->name('utama.cekNIKPengajuanRiwayatStore');
    Route::get('/riwayat/pengajuan/{nik}', [App\Http\Controllers\UtamaController::class, 'pengajuanRiwayat'])->name('utama.pengajuanRiwayat');

    Route::get('/pengaduan', [App\Http\Controllers\UtamaController::class, 'pengaduanForm'])->name('utama.pengaduanForm');
    Route::post('/pengaduanStore', [App\Http\Controllers\UtamaController::class, 'pengaduanStore'])->name('utama.pengaduanStore');

    Route::get('/cetakSurat/{nik}', [App\Http\Controllers\UtamaController::class, 'cetakSurat'])->name('utama.cetakSurat');
});

Route::prefix('admin')->middleware('auth', 'role:admin')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/penduduk', [App\Http\Controllers\Admin\PendudukController::class, 'index'])->name('admin.penduduk');
    Route::post('/penduduk/tambah', [App\Http\Controllers\Admin\PendudukController::class, 'store'])->name('admin.pendudukStore');
    Route::get('/penduduk/{penduduk}/edit/', [App\Http\Controllers\Admin\PendudukController::class, 'edit'])->name('admin.pendudukEdit');
    Route::get('/penduduk/{penduduk}/show/', [App\Http\Controllers\Admin\PendudukController::class, 'show'])->name('admin.pendudukShow');
    Route::put('/penduduk/{penduduk}/update/', [App\Http\Controllers\Admin\PendudukController::class, 'update'])->name('admin.pendudukUpdate');
    Route::delete('/penduduk/{penduduk}/destroy/', [App\Http\Controllers\Admin\PendudukController::class, 'destroy'])->name('admin.pendudukDestroy');

    Route::get('/kades', [App\Http\Controllers\Admin\KadesController::class, 'index'])->name('admin.kades');
    Route::post('/kades/tambah', [App\Http\Controllers\Admin\KadesController::class, 'store'])->name('admin.kadesStore');
    Route::get('/kades/{kades}/edit/', [App\Http\Controllers\Admin\KadesController::class, 'edit'])->name('admin.kadesEdit');
    Route::get('/kades/{kades}/show/', [App\Http\Controllers\Admin\KadesController::class, 'show'])->name('admin.kadesShow');
    Route::put('/kades/{kades}/update/', [App\Http\Controllers\Admin\KadesController::class, 'update'])->name('admin.kadesUpdate');
    Route::delete('/kades/{kades}/destroy/', [App\Http\Controllers\Admin\KadesController::class, 'destroy'])->name('admin.kadesDestroy');

    Route::get('/pengajuan', [App\Http\Controllers\Admin\PengajuanController::class, 'index'])->name('admin.pengajuan');
    Route::post('/pengajuan/tambah', [App\Http\Controllers\Admin\PengajuanController::class, 'store'])->name('admin.pengajuanStore');
    Route::get('/pengajuan/{pengajuan}/file/', [App\Http\Controllers\Admin\PengajuanController::class, 'file'])->name('admin.pengajuanFile');
    Route::put('/pengajuan/{pengajuan}/process/', [App\Http\Controllers\Admin\PengajuanController::class, 'process'])->name('admin.pengajuanProcess');
    Route::put('/pengajuan/{pengajuan}/complete/', [App\Http\Controllers\Admin\PengajuanController::class, 'complete'])->name('admin.pengajuanComplete');
    Route::put('/pengajuan/{pengajuan}/reject/', [App\Http\Controllers\Admin\PengajuanController::class, 'reject'])->name('admin.pengajuanReject');
    Route::delete('/pengajuan/{pengajuan}/destroy/', [App\Http\Controllers\Admin\PengajuanController::class, 'destroy'])->name('admin.pengajuanDestroy');

    Route::get('/pengaduan', [App\Http\Controllers\Admin\PengaduanController::class, 'index'])->name('admin.pengaduan');
    Route::post('/pengaduan/tambah', [App\Http\Controllers\Admin\PengaduanController::class, 'store'])->name('admin.pengaduanStore');
    Route::get('/pengaduan/{pengaduan}/file/', [App\Http\Controllers\Admin\PengaduanController::class, 'file'])->name('admin.pengaduanFile');
    Route::put('/pengaduan/{pengaduan}/respond/', [App\Http\Controllers\Admin\PengaduanController::class, 'respond'])->name('admin.pengaduanRespond');
    Route::put('/pengaduan/{pengaduan}/complete/', [App\Http\Controllers\Admin\PengaduanController::class, 'complete'])->name('admin.pengaduanComplete');
    Route::delete('/pengaduan/{pengaduan}/destroy/', [App\Http\Controllers\Admin\PengaduanController::class, 'destroy'])->name('admin.pengaduanDestroy');

    Route::get('/pengumuman', [App\Http\Controllers\Admin\PengumumanController::class, 'index'])->name('admin.pengumuman');
    Route::post('/pengumuman/tambah', [App\Http\Controllers\Admin\PengumumanController::class, 'store'])->name('admin.pengumumanStore');
    Route::get('/pengumuman/{pengumuman}/edit/', [App\Http\Controllers\Admin\PengumumanController::class, 'edit'])->name('admin.pengumumanEdit');
    Route::put('/pengumuman/{pengumuman}/update/', [App\Http\Controllers\Admin\PengumumanController::class, 'update'])->name('admin.pengumumanUpdate');
    Route::delete('/pengumuman/{pengumuman}/destroy/', [App\Http\Controllers\Admin\PengumumanController::class, 'destroy'])->name('admin.pengumumanDestroy');

    Route::get('/pengajuan/read/{id}', [App\Http\Controllers\Admin\PengajuanController::class, 'markAsRead'])->name('admin.pengajuanRead');
    Route::get('/pengaduan/read/{id}', [App\Http\Controllers\Admin\PengaduanController::class, 'markAsRead'])->name('admin.pengaduanRead');
});

Route::prefix('kades')->middleware('auth', 'role:kades')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Kades\DashboardController::class, 'index'])->name('kades.dashboard');

    Route::get('/pengajuan', [App\Http\Controllers\Kades\PengajuanController::class, 'index'])->name('kades.pengajuan');
    Route::get('/pengajuan/{pengajuan}/file/', [App\Http\Controllers\Kades\PengajuanController::class, 'file'])->name('kades.pengajuanFile');
    Route::put('/pengajuan/{pengajuan}/confirm/', [App\Http\Controllers\Kades\PengajuanController::class, 'confirm'])->name('kades.pengajuanConfirm');

    Route::get('/pengajuan/read/{id}', [App\Http\Controllers\Kades\PengajuanController::class, 'markAsRead'])->name('kades.pengajuanRead');
});

require __DIR__ . '/auth.php';
