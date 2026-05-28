<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKontenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $jenisKonten = implode(',', config('church.jenis_konten'));

        return [
            'jenis_konten'   => "required|in:{$jenisKonten}",
            'status'         => 'required|in:draft,publish',
            'judul_konten'   => 'required|string|max:255',
            'deskripsi'      => 'nullable|string',
            'tanggal_konten' => 'required|date',
            'dokumen'        => [
                'nullable',
                'file',
                'max:10240',
                'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,mp4,mp3',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'jenis_konten.required' => 'Jenis konten wajib dipilih.',
            'judul_konten.required' => 'Judul konten wajib diisi.',
            'judul_konten.max'      => 'Judul maksimal 255 karakter.',
            'dokumen.mimes'         => 'File harus berupa pdf, doc, docx, xls, xlsx, jpg, png, mp4, mp3.',
            'dokumen.max'           => 'Ukuran file maksimal 10MB.',
        ];
    }
}
