<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreKebaktianRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tanggal_kebaktian' => 'required|date',
            'nama_kebaktian'    => 'nullable|string|max:150',
            'jenis_kebaktian'   => 'nullable|string|max:50',
            'status'            => 'nullable|in:Terjadwal,Selesai',
            'tempat_kebaktian'  => 'required|string|max:50',
            'id_sektor'         => 'nullable|exists:sektor,id',
            'id_jemaat'         => 'nullable|exists:jemaat,id',
            'id_kategorial'     => 'required|exists:kategorial,id',
            'deskripsi'         => 'nullable|string|max:255',
            'jumlah_pria'       => 'nullable|integer|min:0',
            'jumlah_wanita'     => 'nullable|integer|min:0',
            'jumlah_anak'       => 'nullable|integer|min:0',
            'persembahan'       => 'nullable|integer|min:0',
        ];
    }

    /**
     * Normalkan field persembahan sebelum validasi dijalankan:
     * hapus titik pemisah ribuan (format rupiah → angka murni).
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'persembahan' => str_replace('.', '', $this->persembahan ?? '0'),
        ]);
    }
}
