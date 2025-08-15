<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PengajuanSurat extends Model
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $table = 'pengajuan_surats';

    protected $fillable = [
        'penduduk_id',
        'nomor_pengajuan',
        'jenis_surat',
        'keperluan',
        'tanggal_pengajuan',
        'file_lampiran',
        'status'
    ];

    protected $dates = ['deleted_at'];

    protected $casts = [
        'tanggal_pengajuan' => 'datetime',
    ];

    public function penduduk()
    {
        return $this->belongsTo(Penduduk::class);
    }

    public function getJenisSuratSingkatAttribute()
    {
        return match ($this->jenis_surat) {
            'Surat Keterangan Tidak Mampu' => 'SKTM',
            'Surat Keterangan Domisili' => 'SKD',
            'Surat Keterangan Usaha' => 'SKU',
            'Surat Keterangan Belum Menikah' => 'SKBM',
            'Surat Keterangan Kematian' => 'SKK',
            default => $this->jenis_surat,
        };
    }
}
