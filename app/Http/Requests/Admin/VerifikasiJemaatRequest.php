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
            'status_akun'        => 'nullable|in:Aktif,Non-Aktif,Ditolak',
            'status_keanggotaan' => 'nullable|in:Aktif,Tidak Aktif,Pindah,Meninggal',
            'catatan'            => 'required_if:status_akun,Ditolak|nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'status_akun.in'      => 'Status verifikasi harus berupa Disetujui (Aktif) atau Ditolak.',
            'catatan.required_if' => 'Alasan penolakan wajib diisi jika pendaftaran ditolak.',
            'catatan.max'         => 'Catatan alasan maksimal 500 karakter.',
        ];
    }
}
