<?php

namespace App\Http\Requests\Pengaduan;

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
            'judul' => ['required', 'string', 'max:255'],
            'isi' => ['required', 'string', 'max:5000'],
            'lampiran' => ['nullable', 'array'],
            'lampiran.*' => ['file', 'mimes:jpg,jpeg,png,pdf,doc,docx', 'max:2048']
        ];
    }

    public function attributes(): array
    {
        return [
            'judul' => 'Judul Pengaduan',
            'isi' => 'Isi Pengaduan',
            'lampiran' => 'Lampiran'
        ];
    }
}
