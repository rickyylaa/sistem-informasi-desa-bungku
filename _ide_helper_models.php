<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $user_id
 * @property string $nama
 * @property string $foto
 * @property string|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Admin newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Admin newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Admin query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Admin whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Admin whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Admin whereFoto($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Admin whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Admin whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Admin whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Admin whereUserId($value)
 */
	class Admin extends \Eloquent {}
}

namespace App\Models{
/**
 * 
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Aktivitas newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Aktivitas newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Aktivitas query()
 */
	class Aktivitas extends \Eloquent {}
}

namespace App\Models{
/**
 * 
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Operator newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Operator newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Operator query()
 */
	class Operator extends \Eloquent {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $user_id
 * @property string $nama
 * @property int $nik
 * @property int $no_kk
 * @property string|null $no_hp
 * @property string $tempat_lahir
 * @property string $tanggal_lahir
 * @property string $jenis_kelamin
 * @property string $agama
 * @property string|null $pekerjaan
 * @property string $rt
 * @property string $rw
 * @property string $status_perkawinan
 * @property string|null $foto_ktp
 * @property string $foto
 * @property string $alamat
 * @property string|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Penduduk newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Penduduk newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Penduduk query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Penduduk whereAgama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Penduduk whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Penduduk whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Penduduk whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Penduduk whereFoto($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Penduduk whereFotoKtp($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Penduduk whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Penduduk whereJenisKelamin($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Penduduk whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Penduduk whereNik($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Penduduk whereNoHp($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Penduduk whereNoKk($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Penduduk wherePekerjaan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Penduduk whereRt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Penduduk whereRw($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Penduduk whereStatusPerkawinan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Penduduk whereTanggalLahir($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Penduduk whereTempatLahir($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Penduduk whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Penduduk whereUserId($value)
 */
	class Penduduk extends \Eloquent {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $penduduk_id
 * @property string $judul
 * @property string $isi_aduan
 * @property string|null $lokasi
 * @property string $file_pengaduan
 * @property string|null $tanggapan
 * @property string $tanggal_pengaduan
 * @property string|null $tanggal_tanggapan
 * @property string $status
 * @property string|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaduan newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaduan newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaduan query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaduan whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaduan whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaduan whereFilePengaduan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaduan whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaduan whereIsiAduan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaduan whereJudul($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaduan whereLokasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaduan wherePendudukId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaduan whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaduan whereTanggalPengaduan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaduan whereTanggalTanggapan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaduan whereTanggapan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengaduan whereUpdatedAt($value)
 */
	class Pengaduan extends \Eloquent {}
}

namespace App\Models{
/**
 * 
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengajuanSurat newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengajuanSurat newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PengajuanSurat query()
 */
	class PengajuanSurat extends \Eloquent {}
}

namespace App\Models{
/**
 * 
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengumuman newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengumuman newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Pengumuman query()
 */
	class Pengumuman extends \Eloquent {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string $username
 * @property string $password
 * @property string $role
 * @property string|null $deleted_at
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\TFactory|null $use_factory
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUsername($value)
 */
	class User extends \Eloquent {}
}

