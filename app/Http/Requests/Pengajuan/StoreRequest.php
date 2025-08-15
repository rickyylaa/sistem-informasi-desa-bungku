<?php

namespace App\Http\Requests\Pengajuan;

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
            'tambah_penduduk_id' => ['required', 'exists:penduduks,id'],
            'tambah_nomor_pengajuan' => ['required', 'string', 'max:255', 'unique:pengajuan_surats,nomor_pengajuan'],
            'tambah_jenis_surat' => [
                'required',
                'string',
                'in:Surat Keterangan Domisili,Surat Keterangan Tidak Mampu,Surat Keterangan Usaha,Surat Keterangan Belum Menikah,Lainnya'
            ],
            'tambah_file_lampiran' => ['required', 'array'],
            'tambah_file_lampiran.*' => ['file', 'mimes:jpg,jpeg,png,pdf,doc,docx', 'max:2048'],
            'tambah_keperluan' => ['required', 'string', 'max:1000']
        ];
    }

    public function attributes(): array
    {
        return [
            'tambah_penduduk_id' => 'Penduduk',
            'tambah_nomor_pengajuan' => 'Nomor Pengajuan',
            'tambah_jenis_surat' => 'Jenis Surat',
            'tambah_file_lampiran' => 'File Lampiran',
            'tambah_keperluan' => 'Keperluan'
        ];
    }
}
