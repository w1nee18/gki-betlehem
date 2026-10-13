<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class VerifikasiSuratKeteranganRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status'              => 'required|in:Disetujui,Ditolak',
            'catatan_verifikasi'  => 'nullable|string|max:500',
            'nomor_surat'         => 'nullable|required_if:status,Disetujui|string|max:100',
            'tanggal_terbit'      => 'nullable|date',
        ];
    }

    public function messages(): array
    {
        return [
            'status.required'           => 'Status verifikasi wajib dipilih.',
            'status.in'                 => 'Status harus Disetujui atau Ditolak.',
            'nomor_surat.required_if'   => 'Nomor surat wajib diisi jika menyetujui.',
        ];
    }
}
