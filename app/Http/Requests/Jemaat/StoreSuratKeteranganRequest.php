<?php

namespace App\Http\Requests\Jemaat;

use Illuminate\Foundation\Http\FormRequest;

class StoreSuratKeteranganRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'jenis_surat'    => 'required|in:Keterangan Aktif,Atestasi Keluar,Atestasi Masuk,Keterangan Belum Menikah,Keterangan Baptis / Sidi,Keterangan Aktif Pelayanan,Keterangan Lain',
            'tujuan_gereja'  => 'nullable|required_if:jenis_surat,Atestasi Keluar|string|max:150',
            'asal_gereja'    => 'nullable|required_if:jenis_surat,Atestasi Masuk|string|max:150',
            'keterangan'     => 'nullable|required_if:jenis_surat,Keterangan Lain|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'jenis_surat.required'      => 'Jenis surat wajib dipilih.',
            'jenis_surat.in'            => 'Jenis surat tidak valid.',
            'tujuan_gereja.required_if' => 'Gereja tujuan wajib diisi untuk Atestasi Keluar.',
            'asal_gereja.required_if'   => 'Gereja asal wajib diisi untuk Atestasi Masuk.',
            'keterangan.required_if'    => 'Keterangan keperluan wajib diisi untuk Surat Keterangan Lainnya.',
        ];
    }
}