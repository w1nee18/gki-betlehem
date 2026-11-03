<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckJemaatAktif
{
    /**
     * Pastikan user dengan role Jemaat memiliki status_keanggotaan = 'Aktif'.
     * Jika belum diverifikasi atau ditolak, redirect ke halaman status pengajuan.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // Hanya berlaku untuk role Jemaat
        if ($user && $user->role && $user->role->nama_role === 'Jemaat') {
            $jemaat = $user->jemaat;

            $isAktif = $jemaat && ($jemaat->status_akun === 'Aktif' || (empty($jemaat->status_akun) && $jemaat->status_keanggotaan === 'Aktif'));

            if (!$isAktif) {
                // Izinkan logout dan halaman status itu sendiri
                if ($request->routeIs('logout') || $request->routeIs('jemaat.status')) {
                    return $next($request);
                }

                return redirect()->route('jemaat.status')
                    ->with('warning', 'Akun Anda belum aktif atau belum diverifikasi oleh sekretaris. Harap menunggu konfirmasi.');
            }
        }

        return $next($request);
    }
}
