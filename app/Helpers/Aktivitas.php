<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Auth;
use App\Models\Aktivitas as ModelAktivitas;

class Aktivitas
{
    public static function tulis($aksi, $deskripsi = null, $kategori = null)
    {
        ModelAktivitas::create([
            'user_id' => Auth::id(),
            'aksi'      => $aksi,
            'deskripsi' => $deskripsi,
            'kategori'  => $kategori,
            'waktu'     => now(),
        ]);
    }
}
