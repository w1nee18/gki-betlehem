<?php

namespace App\Http\Requests\Jemaat;

use Illuminate\Foundation\Http\FormRequest;

class UploadBerkasSakramenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'jenis'  => 'required|in:baptis,sidi',
            'berkas' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120', // max 5MB
        ];
    }

    public function messages(): array
    {
        return [
            'berkas.required' => 'File berkas wajib diunggah.',
            'berkas.mimes'    => 'Format berkas harus JPG, PNG, atau PDF.',
            'berkas.max'      => 'Ukuran berkas maksimal 5 MB.',
        ];
    }
}
