<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterJemaatRequest;
use App\Models\Jemaat;
use App\Models\Role;
use App\Models\Sektor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RegisterJemaatController extends Controller
{
    /**
     * Tampilkan formulir registrasi mandiri untuk jemaat.
     */
    public function showRegistrationForm()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        $sektorList = Sektor::orderBy('nama_wilayah')->get();

        return view('auth.register', compact('sektorList'));
    }

    /**
     * Proses registrasi mandiri jemaat.
     */
    public function register(RegisterJemaatRequest $request)
    {
        $validated = $request->validated();

        $roleJemaat = Role::where('nama_role', 'Jemaat')->first();
        if (!$roleJemaat) {
            $roleJemaat = Role::create(['nama_role' => 'Jemaat']);
        }

        $user = DB::transaction(function () use ($validated, $roleJemaat) {
            $newUser = User::create([
                'id_role'       => $roleJemaat->id,
                'nama'          => substr($validated['nama'], 0, 50),
                'username'      => substr($validated['username'], 0, 50),
                'email'         => substr($validated['email'], 0, 50),
                'password'      => Hash::make($validated['password']),
                'jenis_kelamin' => $validated['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan',
                'no_hp'         => isset($validated['no_tlp']) ? substr($validated['no_tlp'], 0, 50) : null,
                'alamat'        => isset($validated['alamat']) ? substr($validated['alamat'], 0, 50) : null,
            ]);

            // Cek apakah data jemaat dengan NIK ini sudah ada di gereja tetapi belum memiliki akun
            $existingJemaat = null;
            if (!empty($validated['nik'])) {
                $existingJemaat = Jemaat::where('nik', $validated['nik'])->whereNull('id_user')->first();
            }

            if ($existingJemaat) {
                // Tautkan akun baru ke profil jemaat yang sudah ada di database gereja
                $existingJemaat->update([
                    'id_user' => $newUser->id,
                    'no_tlp'  => $validated['no_tlp'] ?? $existingJemaat->no_tlp,
                    'alamat'  => $validated['alamat'] ?? $existingJemaat->alamat,
                ]);
            } else {
                // Buat profil jemaat baru
                Jemaat::create([
                    'id_user'             => $newUser->id,
                    'id_sektor'           => $validated['id_sektor'],
                    'nik'                 => $validated['nik'] ?? null,
                    'nama'                => $validated['nama'],
                    'jenis_kelamin'       => $validated['jenis_kelamin'],
                    'tempat_lahir'        => $validated['tempat_lahir'] ?? null,
                    'tanggal_lahir'       => $validated['tanggal_lahir'] ?? null,
                    'alamat'              => $validated['alamat'] ?? null,
                    'no_tlp'              => $validated['no_tlp'] ?? null,
                    'status_perkawinan'   => $validated['status_perkawinan'] ?? 'Belum Menikah',
                    'status_keanggotaan'  => 'Menunggu Verifikasi',
                    'tanggal_bergabung'   => now()->toDateString(),
                    'status_baptis'       => false,
                    'status_sidi'         => false,
                    'pekerjaan'           => $validated['pekerjaan'] ?? null,
                    'pendidikan_terakhir' => $validated['pendidikan_terakhir'] ?? null,
                ]);
            }

            return $newUser;
        });

        // Login otomatis pengguna baru
        Auth::login($user);

        // Jika jemaat yang ditautkan sudah berstatus Aktif di data gereja, langsung masuk dashboard
        $profilJemaat = $user->jemaat;
        if ($profilJemaat && $profilJemaat->status_keanggotaan === 'Aktif') {
            return redirect()->route('jemaat.sakramen.index')
                ->with('success', 'Selamat datang! Akun Anda berhasil ditautkan dengan data keanggotaan Anda di GKI Betlehem.');
        }

        return redirect()->route('jemaat.status')
            ->with('success', 'Pendaftaran berhasil! Akun Anda saat ini sedang menunggu verifikasi oleh Sekretaris Gereja.');
    }
}
