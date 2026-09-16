<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreKategoriInventarisRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_kategori' => 'required|string|max:100|unique:kategori_inventaris,nama_kategori',
            'deskripsi'     => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_kategori.required' => 'Nama kategori inventaris wajib diisi.',
            'nama_kategori.unique'   => 'Nama kategori inventaris sudah ada.',
        ];
    }
}
