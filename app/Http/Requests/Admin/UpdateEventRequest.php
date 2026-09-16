<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_event'      => 'required|string|max:150',
            'deskripsi'       => 'nullable|string',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'tempat'          => 'nullable|string|max:150',
            'kuota'           => 'nullable|integer|min:1',
            'foto'            => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status'          => 'required|in:Draft,Publish,Selesai',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_event.required'            => 'Nama event wajib diisi.',
            'tanggal_mulai.required'         => 'Waktu mulai event wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Waktu selesai harus sama dengan atau setelah waktu mulai.',
            'kuota.min'                      => 'Kuota minimal 1 peserta.',
            'foto.image'                     => 'Foto event harus berformat gambar (JPG/PNG).',
            'foto.max'                       => 'Ukuran foto event maksimal 2MB.',
        ];
    }
}
