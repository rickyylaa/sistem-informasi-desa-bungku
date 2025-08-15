<?php

namespace App\Http\Requests\Penduduk;

use App\Rules\UniqueNIK;
use App\Rules\UniqueNoHp;
use App\Rules\UniqueNoKK;
use App\Rules\UniqueEmail;
use App\Rules\UniqueUsername;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $pendudukId = $this->route('penduduk')?->id;

        return [
            'edit_username' => ['required', 'string', 'max:255', new UniqueUsername($this->penduduk?->user_id)],
            'edit_password' => ['nullable', 'string', 'max:255', 'confirmed'],

            'edit_nama' => ['required', 'string', 'max:255'],
            'edit_nik' => ['required', 'digits:16', new UniqueNIK($pendudukId, 'penduduk')],
            'edit_no_hp' => ['required', 'numeric', 'min:10', new UniqueNoHp($pendudukId, 'penduduk')],
            'edit_tempat_lahir' => ['required', 'string', 'max:255'],
            'edit_tanggal_lahir' => ['required', 'date'],
            'edit_jenis_kelamin' => ['required', 'in:Laki-Laki,Perempuan'],
            'edit_agama' => ['required', 'in:Islam,Kristen,Katolik,Hindu,Budha,Konghucu'],
            'edit_pekerjaan' => ['required', 'string', 'max:255'],
            'edit_status_perkawinan' => ['required', 'in:Belum Kawin,Kawin,Cerai Hidup,Cerai Mati'],
            'edit_foto_ktp' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'edit_foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'edit_alamat' => ['required', 'string', 'max:255']
        ];
    }

    public function attributes(): array
    {
        return [
            'edit_nama' => 'Nama',
            'edit_nik' => 'NIK',
            'edit_no_hp' => 'Nomor HP',
            'edit_tempat_lahir' => 'Tempat Lahir',
            'edit_tanggal_lahir' => 'Tanggal Lahir',
            'edit_jenis_kelamin' => 'Jenis Kelamin',
            'edit_agama' => 'Agama',
            'edit_pekerjaan' => 'Pekerjaan',
            'edit_status_perkawinan' => 'Status Perkawinan',
            'edit_foto_ktp' => 'KTP',
            'edit_foto' => 'Foto',
            'edit_alamat' => 'Alamat'
        ];
    }
}
