<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterJemaatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Data Akun
            'nama'               => 'required|string|max:100',
            'username'           => 'required|string|max:50|unique:users,username|alpha_dash',
            'email'              => 'required|email|max:100|unique:users,email',
            'password'           => 'required|string|min:6|confirmed',

            // Data Pribadi Jemaat
            'nik'                => [
                'nullable',
                'string',
                'digits:16',
                function ($attribute, $value, $fail) {
                    $existing = \App\Models\Jemaat::where('nik', $value)->first();
                    if ($existing && $existing->id_user !== null) {
                        $fail('NIK ini sudah memiliki akun login aktif. Silakan login menggunakan akun Anda.');
                    }
                },
            ],
            'id_sektor'          => 'required|exists:sektor,id',
            'jenis_kelamin'      => 'required|in:L,P',
            'tempat_lahir'       => 'nullable|string|max:100',
            'tanggal_lahir'      => 'nullable|date',
            'alamat'             => 'nullable|string',
            'no_tlp'             => 'nullable|string|max:20',
            'status_perkawinan'  => 'nullable|in:Belum Menikah,Menikah,Cerai,Janda,Duda',
            'pekerjaan'          => 'nullable|string|max:100',
            'pendidikan_terakhir'=> 'nullable|string|max:50',
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required'          => 'Nama lengkap wajib diisi.',
            'username.required'      => 'Username wajib diisi.',
            'username.unique'        => 'Username sudah digunakan oleh akun lain.',
            'username.alpha_dash'    => 'Username hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'email.required'         => 'Email wajib diisi.',
            'email.unique'           => 'Email sudah terdaftar.',
            'password.required'      => 'Password wajib diisi.',
            'password.min'           => 'Password minimal 6 karakter.',
            'password.confirmed'     => 'Konfirmasi password tidak cocok.',
            'nik.digits'             => 'NIK harus terdiri dari 16 digit.',
            'nik.unique'             => 'NIK sudah terdaftar dalam sistem.',
            'id_sektor.required'     => 'Silakan pilih sektor wilayah tempat tinggal Anda.',
            'id_sektor.exists'       => 'Sektor yang dipilih tidak valid.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
        ];
    }
}
