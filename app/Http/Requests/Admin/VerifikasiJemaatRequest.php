<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class VerifikasiJemaatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status_keanggotaan' => 'required|in:Aktif,Ditolak',
            'catatan'            => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'status_keanggotaan.required' => 'Status keanggotaan wajib dipilih.',
            'status_keanggotaan.in'       => 'Status harus Aktif atau Ditolak.',
        ];
    }
}
