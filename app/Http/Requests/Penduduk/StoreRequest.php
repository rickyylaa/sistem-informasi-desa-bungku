<?php

namespace App\Http\Requests\Penduduk;

use App\Rules\UniqueNIK;
use App\Rules\UniqueNoHp;
use App\Rules\UniqueNoKK;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tambah_nama' => ['required', 'string', 'max:255'],
            'tambah_nik' => ['required', 'digits:16', new UniqueNIK()],
            'tambah_no_hp' => ['required', 'numeric', 'min:10', new UniqueNoHp()],
            'tambah_tempat_lahir' => ['required', 'string', 'max:255'],
            'tambah_tanggal_lahir' => ['required', 'date'],
            'tambah_jenis_kelamin' => ['required', 'in:Laki-Laki,Perempuan'],
            'tambah_agama' => ['required', 'in:Islam,Kristen,Katolik,Hindu,Budha,Konghucu'],
            'tambah_pekerjaan' => ['required', 'string', 'max:255'],
            'tambah_status_perkawinan' => ['required', 'in:Belum Kawin,Kawin,Cerai Hidup,Cerai Mati'],
            'tambah_foto_ktp' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'tambah_foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'tambah_alamat' => ['required', 'string', 'max:255']
        ];
    }

    public function attributes(): array
    {
        return [
            'tambah_nama' => 'Nama',
            'tambah_nik' => 'NIK',
            'tambah_no_hp' => 'Nomor HP',
            'tambah_tempat_lahir' => 'Tempat Lahir',
            'tambah_tanggal_lahir' => 'Tanggal Lahir',
            'tambah_jenis_kelamin' => 'Jenis Kelamin',
            'tambah_agama' => 'Agama',
            'tambah_pekerjaan' => 'Pekerjaan',
            'tambah_status_perkawinan' => 'Status Perkawinan',
            'tambah_foto_ktp' => 'KTP',
            'tambah_foto' => 'Foto',
            'tambah_alamat' => 'Alamat'
        ];
    }
}
