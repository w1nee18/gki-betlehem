<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Tampilkan form login.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return $this->redirectAfterAuthenticated(Auth::user());
        }

        return view('auth.login');
    }

    /**
     * Proses autentikasi user.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();
            if ($user->role && $user->role->nama_role === 'Jemaat') {
                if (is_null($user->email_verified_at)) {
                    return redirect()->route('verification.notice')
                        ->with('error', 'Email Anda belum diverifikasi. Silakan masukkan kode OTP yang dikirim ke email Anda.');
                }

                $jemaat  = $user->jemaat;
                $isAktif = $jemaat && ($jemaat->status_akun === 'Aktif' || (empty($jemaat->status_akun) && $jemaat->status_keanggotaan === 'Aktif'));
                if (!$isAktif) {
                    return redirect()->route('jemaat.status');
                }
            }

            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    /**
     * Proses logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function redirectAfterAuthenticated($user)
    {
        if ($user->role && $user->role->nama_role === 'Jemaat') {
            if (is_null($user->email_verified_at)) {
                return redirect()->route('verification.notice');
            }

            $jemaat  = $user->jemaat;
            $isAktif = $jemaat && ($jemaat->status_akun === 'Aktif' || (empty($jemaat->status_akun) && $jemaat->status_keanggotaan === 'Aktif'));
            if (!$isAktif) {
                return redirect()->route('jemaat.status');
            }
        }

        return redirect()->route('admin.dashboard');
    }
}
