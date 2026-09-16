<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePengajuanSakramenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'jenis_sakramen'      => 'required|in:Baptis,Sidi,Pernikahan,Pemakaman',
            'tanggal_pelaksanaan' => 'nullable|date',
            'tempat'              => 'nullable|string|max:150',
        ];

        if ($this->jenis_sakramen === 'Pernikahan') {
            $rules['nama_pasangan']   = 'required|string|max:100';
            $rules['nik_pasangan']    = 'nullable|string|digits:16';
            $rules['alamat_pasangan'] = 'nullable|string';
        }

        if ($this->jenis_sakramen === 'Pemakaman') {
            $rules['nama_almarhum']    = 'required|string|max:100';
            $rules['tanggal_wafat']    = 'required|date';
            $rules['tempat_pemakaman'] = 'nullable|string|max:150';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'jenis_sakramen.required'   => 'Jenis sakramen wajib dipilih.',
            'jenis_sakramen.in'         => 'Jenis sakramen tidak valid.',
            'nama_pasangan.required'    => 'Nama pasangan wajib diisi untuk pemberkatan nikah.',
            'nik_pasangan.digits'       => 'NIK pasangan harus 16 digit.',
            'nama_almarhum.required'    => 'Nama almarhum/almarhumah wajib diisi untuk pelayanan pemakaman.',
            'tanggal_wafat.required'    => 'Tanggal wafat wajib diisi.',
            'tanggal_pelaksanaan.date'  => 'Format tanggal pelaksanaan tidak valid.',
        ];
    }
}
