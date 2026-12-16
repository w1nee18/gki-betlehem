<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class VerifikasiSakramenRequest extends FormRequest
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
            'tanggal_pelaksanaan' => 'nullable|date',
            'tempat'              => 'nullable|string|max:150',
            'berkas_resmi'        => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'doc_surat_kematian'        => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'ubah_status_meninggal'     => 'nullable|boolean',
            'jemaat_almarhum_id'        => 'nullable|exists:jemaat,id',
            'nomor_sertifikat'    => 'nullable|string|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Status verifikasi wajib dipilih (Disetujui / Ditolak).',
            'status.in'       => 'Status verifikasi harus Disetujui atau Ditolak.',
        ];
    }
}
