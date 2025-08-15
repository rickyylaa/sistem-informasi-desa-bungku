<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Penduduk extends Model
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'user_id',
        'nama',
        'nik',
        'no_hp',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'agama',
        'pekerjaan',
        'status_perkawinan',
        'foto_ktp',
        'foto',
        'alamat'
    ];

    protected $dates = ['deleted_at'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getNama()
    {
        $nama = explode(' ', $this->nama)[0];
        return $nama;
    }

    public function getNoHp()
    {
        if (preg_match('/^\+62/', $this->no_hp)) {
            return $this->no_hp;
        }

        if (preg_match('/^0(\d+)/', $this->no_hp, $matches)) {
            return '+62' . $matches[1];
        }

        return '+62' . $this->no_hp;
    }

    public function getFoto()
    {
        return 'storage/' . $this->foto;
    }
}
