<?php

namespace App\Http\Controllers\Jemaat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $jemaat = $user->jemaat?->load('sektor');

        return view('pages.jemaat.profil', compact('user', 'jemaat'));
    }

    public function updateProfil(Request $request)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'email'  => 'required|email|max:150|unique:users,email,' . $user->id,
            'no_hp'  => 'nullable|string|max:25',
            'alamat' => 'nullable|string|max:300',
        ]);

        $user->update($validated);
        if ($user->jemaat) {
            $user->jemaat->update([
                'email'  => $validated['email'],
                'no_tlp' => $validated['no_hp'] ?? $user->jemaat->no_tlp,
                'alamat' => $validated['alamat'] ?? $user->jemaat->alamat,
            ]);
        }

        return back()->with('success', 'Informasi kontak & profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required|current_password',
            'password'         => 'required|string|min:6|confirmed',
        ], [
            'current_password.current_password' => 'Password saat ini / password sementara tidak sesuai.',
            'password.min'                      => 'Password baru minimal terdiri dari 6 karakter.',
            'password.confirmed'                => 'Konfirmasi password baru tidak cocok.',
        ]);

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success_password', 'Password akun Anda berhasil diperbarui! Gunakan password baru ini pada login berikutnya.');
    }
}