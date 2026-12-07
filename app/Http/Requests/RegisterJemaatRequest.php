<?php

namespace App\Http\Requests;

use App\Models\Jemaat;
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
            'nik' => [
                'required',
                'string',
                'digits:16',
                function ($attribute, $value, $fail) {
                    $existing = Jemaat::where('nik', $value)->first();
                    if (!$existing) {
                        $fail('Data NIK tidak ditemukan dalam data keanggotaan jemaat GKI Betlehem. Pendaftaran mandiri hanya dapat dilakukan oleh jemaat yang datanya telah tercatat. Silakan hubungi Sekretaris Gereja untuk pendataan terlebih dahulu.');
                        return;
                    }
                    if ($existing->id_user !== null || in_array($existing->status_akun, ['Aktif', 'Menunggu Verifikasi'])) {
                        $fail('NIK ini sudah memiliki akun terdaftar atau sedang menunggu verifikasi. Silakan masuk atau hubungi Sekretaris Gereja.');
                        return;
                    }
                    $sektorInput = $this->input('id_sektor');
                    if (!empty($sektorInput) && (int) $existing->id_sektor !== (int) $sektorInput) {
                        $fail('Wilayah sektor yang dipilih tidak sesuai dengan data keanggotaan NIK tersebut.');
                    }
                },
            ],
            'nama'      => 'required|string|max:100',
            'id_sektor' => 'nullable|integer|exists:sektor,id',
            'username'  => 'nullable|string|max:50|unique:users,username|alpha_dash',
            'email'     => 'required|email|max:100|unique:users,email',
            'no_hp'     => 'required|string|max:20',
            'password'  => 'required|string|min:6|confirmed',
        ];
    }

    public function messages(): array
    {
        return [
            'nik.required'       => 'Nomor Induk Kependudukan (NIK) wajib diisi.',
            'nik.digits'         => 'NIK harus berupa 16 digit angka.',
            'nama.required'      => 'Nama lengkap wajib diisi.',
            'id_sektor.exists'   => 'Wilayah sektor yang dipilih tidak valid.',
            'email.required'     => 'Alamat email wajib diisi.',
            'email.email'        => 'Format alamat email tidak valid.',
            'email.unique'       => 'Alamat email ini sudah terdaftar pada akun lain.',
            'no_hp.required'     => 'Nomor telepon / WhatsApp wajib diisi.',
            'password.required'  => 'Kata sandi wajib diisi.',
            'password.min'       => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'username.unique'    => 'Username ini sudah digunakan.',
            'username.alpha_dash'=> 'Username hanya boleh berisi huruf, angka, tanda hubung (-), atau garis bawah (_).',
        ];
    }
}
