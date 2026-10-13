<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKegiatanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_kegiatan'   => 'required|string|max:150',
            'deskripsi'       => 'nullable|string',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'tempat'          => 'nullable|string|max:150',
            'kuota'           => 'nullable|integer|min:1',
            'status'          => 'required|in:Pendaftaran Dibuka,Ditutup,Selesai',
            'poster'          => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_kegiatan.required'       => 'Nama kegiatan wajib diisi.',
            'tanggal_mulai.required'        => 'Tanggal mulai wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus setelah atau sama dengan tanggal mulai.',
            'kuota.min'                     => 'Kuota minimal 1 orang.',
            'poster.image'                  => 'Poster harus berupa gambar (JPG/PNG).',
            'poster.max'                    => 'Ukuran poster maksimal 2MB.',
        ];
    }
}
