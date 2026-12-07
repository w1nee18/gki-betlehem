<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateJemaatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('jemaat')?->id ?? $this->route('jemaat');

        return [
            'id_sektor'          => 'required|exists:sektor,id',
            'nik'                => "nullable|digits:16|unique:jemaat,nik,{$id}",
            'nama'               => 'required|string|max:100',
            'jenis_kelamin'      => 'required|in:L,P',
            'tempat_lahir'       => 'nullable|string|max:100',
            'tanggal_lahir'      => 'nullable|date',
            'alamat'             => 'nullable|string|max:255',
            'no_tlp'             => 'nullable|string|max:20',
            'email'              => 'nullable|email|max:100',
            'foto'               => 'nullable|image|max:2048',
            'status_perkawinan'  => 'nullable|in:Belum Menikah,Menikah,Cerai,Janda,Duda',
            'status_keanggotaan' => 'required|in:Menunggu Verifikasi,Aktif,Ditolak,Tidak Aktif,Pindah,Meninggal',
            'tanggal_bergabung'  => 'nullable|date',
            'status_baptis'      => 'boolean',
            'tanggal_baptis'     => 'nullable|date',
            'status_sidi'        => 'boolean',
            'tanggal_sidi'       => 'nullable|date',
            'pekerjaan'          => 'nullable|string|max:100',
            'pendidikan_terakhir'=> 'nullable|string|max:50',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'status_baptis' => $this->boolean('status_baptis'),
            'status_sidi'   => $this->boolean('status_sidi'),
        ]);
    }

    public function messages(): array
    {
        return [
            'nik.digits'      => 'NIK harus terdiri dari 16 angka.',
            'nik.unique'      => 'NIK sudah terdaftar untuk jemaat lain.',
            'jenis_kelamin.in'=> 'Jenis kelamin tidak valid.',
        ];
    }
}
