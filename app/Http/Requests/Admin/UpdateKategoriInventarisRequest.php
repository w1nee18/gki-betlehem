<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKategoriInventarisRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('kategori_inventari')?->id ?? $this->route('kategori_inventaris')?->id;

        return [
            'nama_kategori' => "required|string|max:100|unique:kategori_inventaris,nama_kategori,{$id}",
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
