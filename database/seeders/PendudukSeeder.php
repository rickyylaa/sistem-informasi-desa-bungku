<?php

namespace Database\Seeders;

use App\Models\Penduduk;
use Illuminate\Database\Seeder;

class PendudukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Penduduk::create([
            'user_id' => 3,
            'nama' => 'Zudiah',
            'nik' => '1505035507520003',
            'no_hp' => '812345678904',
            'tempat_lahir' => 'Bungo',
            'tanggal_lahir' => '1958-07-05',
            'jenis_kelamin' => 'Laki-Laki',
            'agama' => 'Islam',
            'pekerjaan' => 'Tidak Bekerja',
            'status_perkawinan' => 'Belum Kawin',
            'foto_ktp' => 'foto_ktps/default.png',
            'foto' => 'avatars/avatar-01.png',
            'alamat' => 'RT 07/03',
        ]);

        Penduduk::create([
            'user_id' => 4,
            'nama' => 'Usniah',
            'nik' => '1505035507670002',
            'no_hp' => '812345678905',
            'tempat_lahir' => 'Bungo',
            'tanggal_lahir' => '1960-05-10',
            'jenis_kelamin' => 'Perempuan',
            'agama' => 'Islam',
            'pekerjaan' => 'Tidak Bekerja',
            'status_perkawinan' => 'Belum Kawin',
            'foto_ktp' => 'foto_ktps/default.png',
            'foto' => 'avatars/avatar-02.png',
            'alamat' => 'RT 06/03',
        ]);

        Penduduk::create([
            'user_id' => 5,
            'nama' => 'Sibro Malisi',
            'nik' => '1505031808530001',
            'no_hp' => '812345678906',
            'tempat_lahir' => 'Bungo',
            'tanggal_lahir' => '1965-02-20',
            'jenis_kelamin' => 'Laki-Laki',
            'agama' => 'Islam',
            'pekerjaan' => 'Tidak Bekerja',
            'status_perkawinan' => 'Belum Kawin',
            'foto_ktp' => 'foto_ktps/default.png',
            'foto' => 'avatars/avatar-01.png',
            'alamat' => 'RT 07/07',
        ]);

        Penduduk::create([
            'user_id' => 6,
            'nama' => 'Ru Yah',
            'nik' => '1505035507590004',
            'no_hp' => '812345678907',
            'tempat_lahir' => 'Bungo',
            'tanggal_lahir' => '1967-11-15',
            'jenis_kelamin' => 'Perempuan',
            'agama' => 'Islam',
            'pekerjaan' => 'Tidak Bekerja',
            'status_perkawinan' => 'Belum Kawin',
            'foto_ktp' => 'foto_ktps/default.png',
            'foto' => 'avatars/avatar-02.png',
            'alamat' => 'RT 07/03',
        ]);

        Penduduk::create([
            'user_id' => 7,
            'nama' => 'Rohani',
            'nik' => '1505035507600001',
            'no_hp' => '812345678908',
            'tempat_lahir' => 'Bungo',
            'tanggal_lahir' => '1980-02-12',
            'jenis_kelamin' => 'Perempuan',
            'agama' => 'Islam',
            'pekerjaan' => 'Ibu Rumah Tangga',
            'status_perkawinan' => 'Kawin',
            'foto_ktp' => 'foto_ktps/default.png',
            'foto' => 'avatars/avatar-02.png',
            'alamat' => 'RT 06/02',
        ]);

        Penduduk::create([
            'user_id' => 8,
            'nama' => 'Maznah',
            'nik' => '1505035507590020',
            'no_hp' => '812345678909',
            'tempat_lahir' => 'Bungo',
            'tanggal_lahir' => '1975-09-21',
            'jenis_kelamin' => 'Perempuan',
            'agama' => 'Islam',
            'pekerjaan' => 'Ibu Rumah Tangga',
            'status_perkawinan' => 'Kawin',
            'foto_ktp' => 'foto_ktps/default.png',
            'foto' => 'avatars/avatar-02.png',
            'alamat' => 'RT 06/02',
        ]);

        Penduduk::create([
            'user_id' => 9,
            'nama' => 'Abdullah',
            'nik' => '1505031201410001',
            'no_hp' => '812345678910',
            'tempat_lahir' => 'Bungo',
            'tanggal_lahir' => '1972-06-09',
            'jenis_kelamin' => 'Laki-Laki',
            'agama' => 'Islam',
            'pekerjaan' => 'Tani',
            'status_perkawinan' => 'Kawin',
            'foto_ktp' => 'foto_ktps/default.png',
            'foto' => 'avatars/avatar-01.png',
            'alamat' => 'RT 07/03',
        ]);

        Penduduk::create([
            'user_id' => 10,
            'nama' => 'Adnin',
            'nik' => '1505036506550001',
            'no_hp' => '812345678911',
            'tempat_lahir' => 'Bungo',
            'tanggal_lahir' => '1985-04-15',
            'jenis_kelamin' => 'Laki-Laki',
            'agama' => 'Islam',
            'pekerjaan' => 'Tidak Bekerja',
            'status_perkawinan' => 'Belum Kawin',
            'foto_ktp' => 'foto_ktps/default.png',
            'foto' => 'avatars/avatar-01.png',
            'alamat' => 'RT 05/02',
        ]);

        Penduduk::create([
            'user_id' => 11,
            'nama' => 'Homsia',
            'nik' => '1505034203660001',
            'no_hp' => '812345678912',
            'tempat_lahir' => 'Bungo',
            'tanggal_lahir' => '1990-01-05',
            'jenis_kelamin' => 'Perempuan',
            'agama' => 'Islam',
            'pekerjaan' => 'Ibu Rumah Tangga',
            'status_perkawinan' => 'Kawin',
            'foto_ktp' => 'foto_ktps/default.png',
            'foto' => 'avatars/avatar-02.png',
            'alamat' => 'RT 01/01',
        ]);

        Penduduk::create([
            'user_id' => 12,
            'nama' => 'Siti Hawa',
            'nik' => '1505034603550001',
            'no_hp' => '812345678913',
            'tempat_lahir' => 'Bungo',
            'tanggal_lahir' => '1992-07-08',
            'jenis_kelamin' => 'Perempuan',
            'agama' => 'Islam',
            'pekerjaan' => 'Ibu Rumah Tangga',
            'status_perkawinan' => 'Kawin',
            'foto_ktp' => 'foto_ktps/default.png',
            'foto' => 'avatars/avatar-02.png',
            'alamat' => 'RT 02/01',
        ]);
    }
}
