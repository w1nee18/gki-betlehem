<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePermohonanDoaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kategori'       => 'nullable|string|max:100',
            'isi_permohonan' => 'required|string|min:10',
            'is_anonim'      => 'nullable|boolean',
            'is_publik'      => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'isi_permohonan.required' => 'Pokok permohonan doa wajib diisi.',
            'isi_permohonan.min'      => 'Permohonan doa minimal 10 karakter.',
        ];
    }
}
