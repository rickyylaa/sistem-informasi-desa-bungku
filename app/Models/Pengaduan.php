<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pengaduan extends Model
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'ditanggapi_oleh',
        'judul',
        'isi',
        'tanggal_pengaduan',
        'lampiran',
        'tanggapan',
        'status'
    ];

    protected $dates = ['deleted_at'];

    protected $casts = [
        'tanggal_pengaduan' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
