<?php

namespace App\Http\Requests\Kades;

use App\Rules\UniqueNoHp;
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
        $kadesId = $this->route('kades')?->id;

        return [
            'edit_username' => ['required', 'string', 'max:255', new UniqueUsername($this->kades?->user_id)],
            'edit_password' => ['nullable', 'string', 'max:255', 'confirmed'],
            'edit_nama' => ['required', 'string', 'max:255'],
            'edit_no_hp' => ['required', 'numeric', 'min:10', new UniqueNoHp($kadesId, 'kades')],
            'edit_tempat_lahir' => ['required', 'string', 'max:255'],
            'edit_tanggal_lahir' => ['required', 'date'],
            'edit_jenis_kelamin' => ['required', 'in:Laki-Laki,Perempuan'],
            'edit_agama' => ['required', 'in:Islam,Kristen,Katolik,Hindu,Budha,Konghucu'],
            'edit_jabatan' => ['required', 'in:Kasi Pelayanan,Kaur Umum'],
            'edit_foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'edit_alamat' => ['required', 'string', 'max:255']
        ];
    }

    public function attributes(): array
    {
        return [
            'edit_nama' => 'Nama',
            'edit_nama' => 'Nama',
            'edit_no_hp' => 'Nomor HP',
            'edit_tempat_lahir' => 'Tempat Lahir',
            'edit_tanggal_lahir' => 'Tanggal Lahir',
            'edit_jenis_kelamin' => 'Jenis Kelamin',
            'edit_agama' => 'Agama',
            'edit_jabatan' => 'Jabatan',
            'edit_foto' => 'Foto',
            'edit_alamat' => 'Alamat'
        ];
    }
}
