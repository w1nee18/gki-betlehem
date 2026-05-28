<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePhmjRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $statusList = implode(',', config('church.status_phmj'));

        return [
            'nama'             => 'required|string|max:50',
            'id_phmj_jabatan'  => 'required|exists:phmj_jabatan,id',
            'periode_mulai'    => 'required|date',
            'periode_selesai'  => 'nullable|date|after_or_equal:periode_mulai',
            'deskripsi'        => 'nullable|string',
            'foto'             => 'nullable|image|max:2048',
            'status'           => "required|in:{$statusList}",
        ];
    }
}
