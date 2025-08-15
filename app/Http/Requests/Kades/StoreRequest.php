<?php

namespace App\Http\Requests\Kades;

use App\Rules\UniqueNIP;
use App\Rules\UniqueNoHp;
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
            // 'tambah_nip' => ['required', 'string', 'size:18', new UniqueNIP()],
            'tambah_nama' => ['required', 'string', 'max:255'],
            'tambah_no_hp' => ['required', 'numeric', 'min:10', new UniqueNoHp()],
            'tambah_tempat_lahir' => ['required', 'string', 'max:255'],
            'tambah_tanggal_lahir' => ['required', 'date'],
            'tambah_jenis_kelamin' => ['required', 'in:Laki-Laki,Perempuan'],
            'tambah_agama' => ['required', 'in:Islam,Kristen,Katolik,Hindu,Budha,Konghucu'],
            'tambah_jabatan' => ['required', 'in:Kasi Pelayanan,Kaur Umum'],
            'tambah_foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'tambah_alamat' => ['required', 'string', 'max:255']
        ];
    }

    public function attributes(): array
    {
        return [
            'tambah_nip' => 'NIP',
            'tambah_nama' => 'Nama',
            'tambah_no_hp' => 'Nomor HP',
            'tambah_tempat_lahir' => 'Tempat Lahir',
            'tambah_tanggal_lahir' => 'Tanggal Lahir',
            'tambah_jenis_kelamin' => 'Jenis Kelamin',
            'tambah_agama' => 'Agama',
            'tambah_jabatan' => 'Jabatan',
            'tambah_foto' => 'Foto',
            'tambah_alamat' => 'Alamat'
        ];
    }
}
