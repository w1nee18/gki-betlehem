<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKategoriKeuanganRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_kategori'  => 'required|string|max:100',
            'jenis'          => 'required|in:Pemasukan,Pengeluaran',
            'is_persembahan' => 'nullable|boolean',
            'deskripsi'      => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_kategori.required' => 'Nama kategori keuangan wajib diisi.',
            'jenis.required'         => 'Jenis kategori wajib dipilih (Pemasukan / Pengeluaran).',
        ];
    }
}
