<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInventarisRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_kategori_inventaris' => 'required|exists:kategori_inventaris,id',
            'nama_barang'            => 'required|string|max:150',
            'jumlah'                 => 'required|integer|min:1',
            'kondisi'                => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'lokasi'                 => 'nullable|string|max:150',
            'tanggal_perolehan'      => 'nullable|date',
            'foto'                   => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'keterangan'             => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'id_kategori_inventaris.required' => 'Kategori inventaris wajib dipilih.',
            'id_kategori_inventaris.exists'   => 'Kategori inventaris tidak valid.',
            'nama_barang.required'            => 'Nama barang wajib diisi.',
            'jumlah.required'                 => 'Jumlah barang wajib diisi.',
            'jumlah.min'                      => 'Jumlah barang minimal 1.',
            'kondisi.required'                => 'Kondisi barang wajib dipilih.',
            'foto.image'                      => 'Foto inventaris harus berupa gambar (JPG/PNG).',
            'foto.max'                        => 'Ukuran foto maksimal 2MB.',
        ];
    }
}
