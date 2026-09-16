<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSektorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('sektor')?->id ?? $this->route('sektor');

        return [
            'nama_wilayah'     => "required|string|max:100|unique:sektor,nama_wilayah,{$id}",
            'kategori_wilayah' => 'nullable|string|max:50',
            'deskripsi'        => 'nullable|string',
            'id_phmj'          => 'nullable|exists:phmj,id',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_wilayah.unique' => 'Nama wilayah sektor sudah terdaftar.',
        ];
    }
}
