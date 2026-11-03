<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterJemaatRequest;
use App\Models\Jemaat;
use App\Models\Role;
use App\Models\User;
use App\Notifications\AdminNotification;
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

        return view('auth.register');
    }

    /**
     * Proses registrasi mandiri jemaat.
     * Sesuai PRD:
     * - Mencocokkan NIK dengan data Jemaat yang sudah ada.
     * - Tidak membuat data Jemaat baru secara otomatis.
     * - Menyimpan akun dengan status Menunggu Verifikasi.
     * - Memberikan notifikasi kepada Sekretaris.
     */
    public function register(RegisterJemaatRequest $request)
    {
        $validated = $request->validated();

        $roleJemaat = Role::where('nama_role', 'Jemaat')->firstOrCreate(['nama_role' => 'Jemaat']);

        // Ambil data jemaat yang cocok dengan NIK
        $existingJemaat = Jemaat::where('nik', $validated['nik'])->firstOrFail();

        // Siapkan username unik
        $baseUsername = !empty($validated['username'])
            ? $validated['username']
            : preg_replace('/[^a-zA-Z0-9_]/', '', strtolower(explode('@', $validated['email'])[0]));

        if (strlen($baseUsername) < 3) {
            $baseUsername = 'jemaat' . substr($validated['nik'], -4);
        }

        $username = $baseUsername;
        $counter  = 1;
        while (User::where('username', $username)->exists()) {
            $username = $baseUsername . $counter;
            $counter++;
        }

        $user = DB::transaction(function () use ($validated, $roleJemaat, $existingJemaat, $username) {
            // 1. Buat User akun login baru
            $newUser = User::create([
                'id_role'       => $roleJemaat->id,
                'nama'          => substr($validated['nama'], 0, 50),
                'username'      => substr($username, 0, 50),
                'email'         => substr($validated['email'], 0, 50),
                'password'      => Hash::make($validated['password']),
                'jenis_kelamin' => $existingJemaat->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
                'no_hp'         => substr($validated['no_hp'], 0, 50),
                'alamat'        => substr($existingJemaat->alamat ?? '', 0, 50) ?: null,
            ]);

            // 2. Hubungkan akun ke profil jemaat yang sudah ada di database (TIDAK buat jemaat baru)
            $existingJemaat->update([
                'id_user'            => $newUser->id,
                'status_akun'        => 'Menunggu Verifikasi',
                'catatan_verifikasi' => null,
                'no_tlp'             => $existingJemaat->no_tlp ?: $validated['no_hp'],
                'email'              => $existingJemaat->email ?: $validated['email'],
            ]);

            return $newUser;
        });

        // 3. Berikan notifikasi kepada Sekretaris Gereja
        $sekretarisUsers = User::whereHas('role', fn ($q) => $q->where('nama_role', 'Sekretaris'))->get();
        foreach ($sekretarisUsers as $sekretaris) {
            $sekretaris->notify(new AdminNotification(
                title:   'Pendaftaran Akun Jemaat Baru',
                message: "{$validated['nama']} (NIK: {$existingJemaat->nik}) mendaftarkan akun mandiri dan menunggu verifikasi Anda.",
                icon:    '👤',
                url:     route('admin.verifikasi-jemaat.index'),
            ));
        }

        // 4. Login otomatis pengguna baru
        Auth::login($user);

        // 5. Arahkan ke halaman status verifikasi (belum bisa akses area khusus jemaat)
        return redirect()->route('jemaat.status')
            ->with('info', 'Pendaftaran akun berhasil! Data Anda sedang menunggu verifikasi oleh Sekretaris Gereja sebelum dapat mengakses layanan.');
    }
}
