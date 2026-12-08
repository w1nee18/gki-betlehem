<?php

namespace App\Http\Requests;

use App\Models\Jemaat;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterJemaatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $existingJemaat = Jemaat::where('nik', $this->input('nik'))->first();
        $ignoreUserId   = ($existingJemaat && $existingJemaat->status_akun === 'Ditolak')
            ? $existingJemaat->id_user
            : null;

        return [
            'nik' => [
                'required',
                'string',
                'digits:16',
                function ($attribute, $value, $fail) use ($existingJemaat) {
                    if (!$existingJemaat) {
                        $fail('Data NIK tidak ditemukan dalam database keanggotaan jemaat GKI Betlehem. Pendaftaran mandiri hanya dapat dilakukan oleh jemaat yang sudah tercatat. Silakan hubungi Sekretaris Gereja untuk pendataan terlebih dahulu.');
                        return;
                    }

                    if ($existingJemaat->id_user !== null && $existingJemaat->status_akun !== 'Ditolak') {
                        $fail('NIK ini sudah memiliki akun terdaftar dan aktif. Silakan masuk melalui halaman Login.');
                        return;
                    }

                    $tglLahirInput = $this->input('tanggal_lahir');
                    if (!empty($tglLahirInput) && $existingJemaat->tanggal_lahir) {
                        $tglDb = $existingJemaat->tanggal_lahir->format('Y-m-d');
                        if ($tglDb !== $tglLahirInput) {
                            $fail('Tanggal lahir yang dimasukkan tidak cocok dengan data keanggotaan NIK tersebut.');
                            return;
                        }
                    }

                    $sektorInput = $this->input('id_sektor');
                    if (!empty($sektorInput) && (int) $existingJemaat->id_sektor !== (int) $sektorInput) {
                        $fail('Wilayah sektor yang dipilih tidak sesuai dengan data keanggotaan NIK tersebut.');
                    }
                },
            ],
            'tanggal_lahir' => 'required|date',
            'nama'          => 'required|string|max:100',
            'id_sektor'     => 'nullable|integer|exists:sektor,id',
            'username'      => [
                'nullable',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('users', 'username')->ignore($ignoreUserId),
            ],
            'email'         => [
                'required',
                'email',
                'max:100',
                Rule::unique('users', 'email')->ignore($ignoreUserId),
            ],
            'no_hp'         => 'required|string|max:20',
            'password'      => 'required|string|min:6|confirmed',
        ];
    }

    public function messages(): array
    {
        return [
            'nik.required'           => 'Nomor Induk Kependudukan (NIK) wajib diisi.',
            'nik.digits'             => 'NIK harus berupa 16 digit angka.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi untuk pencocokan data jemaat.',
            'tanggal_lahir.date'     => 'Format tanggal lahir tidak valid.',
            'nama.required'          => 'Nama lengkap wajib diisi.',
            'id_sektor.exists'       => 'Wilayah sektor yang dipilih tidak valid.',
            'email.required'         => 'Alamat email wajib diisi.',
            'email.email'            => 'Format alamat email tidak valid.',
            'email.unique'           => 'Alamat email ini sudah terdaftar pada akun lain.',
            'no_hp.required'         => 'Nomor telepon / WhatsApp wajib diisi.',
            'password.required'      => 'Kata sandi wajib diisi.',
            'password.min'           => 'Kata sandi minimal 6 karakter.',
            'password.confirmed'     => 'Konfirmasi kata sandi tidak cocok.',
            'username.unique'        => 'Username ini sudah digunakan.',
            'username.alpha_dash'    => 'Username hanya boleh berisi huruf, angka, tanda hubung (-), atau garis bawah (_).',
        ];
    }
}
