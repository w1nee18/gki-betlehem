<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VerifikasiJemaatRequest;
use App\Models\Jemaat;
use App\Notifications\AdminNotification;
use App\Notifications\JemaatNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerifikasiJemaatController extends Controller
{
    /**
     * Daftar jemaat yang menunggu verifikasi pendaftaran akun.
     */
    public function index(Request $request)
    {
        $status = $request->input('status', 'Menunggu Verifikasi');

        $query = Jemaat::with(['sektor', 'user'])
            ->whereNotNull('id_user')
            ->orderBy('updated_at', 'desc');

        if ($status) {
            $query->where(function ($q) use ($status) {
                $q->where('status_akun', $status)
                  ->orWhere(function ($sub) use ($status) {
                      $sub->whereNull('status_akun')
                          ->where('status_keanggotaan', $status);
                  });
            });
        }

        $jemaatList = $query->paginate(15)->withQueryString();

        $totalMenunggu = Jemaat::whereNotNull('id_user')
            ->where(function ($q) {
                $q->where('status_akun', 'Menunggu Verifikasi')
                  ->orWhere(function ($sub) {
                      $sub->whereNull('status_akun')->where('status_keanggotaan', 'Menunggu Verifikasi');
                  });
            })->count();

        $totalAktif = Jemaat::whereNotNull('id_user')
            ->where(function ($q) {
                $q->where('status_akun', 'Aktif')
                  ->orWhere(function ($sub) {
                      $sub->whereNull('status_akun')->where('status_keanggotaan', 'Aktif');
                  });
            })->count();

        $totalDitolak = Jemaat::whereNotNull('id_user')
            ->where(function ($q) {
                $q->where('status_akun', 'Ditolak')
                  ->orWhere(function ($sub) {
                      $sub->whereNull('status_akun')->where('status_keanggotaan', 'Ditolak');
                  });
            })->count();

        return view('admin.verifikasi-jemaat.index', compact(
            'jemaatList',
            'status',
            'totalMenunggu',
            'totalAktif',
            'totalDitolak'
        ));
    }

    /**
     * Detail data jemaat yang menunggu verifikasi.
     */
    public function show(Jemaat $jemaat)
    {
        $jemaat->load(['sektor', 'user']);

        return view('admin.verifikasi-jemaat.show', compact('jemaat'));
    }

    /**
     * Proses verifikasi akun jemaat (Approve / Reject).
     */
    public function verifikasi(VerifikasiJemaatRequest $request, Jemaat $jemaat)
    {
        $validated    = $request->validated();
        $targetStatus = $validated['status_akun'] ?? $validated['status_keanggotaan'] ?? 'Aktif';
        $catatan      = $validated['catatan'] ?? null;

        $jemaat->update([
            'status_akun'        => $targetStatus,
            'catatan_verifikasi' => $targetStatus === 'Ditolak' ? $catatan : null,
            // Kembalikan status_keanggotaan menjadi Aktif jika sebelumnya sempat terisi 'Menunggu Verifikasi'
            'status_keanggotaan' => $jemaat->status_keanggotaan === 'Menunggu Verifikasi' ? 'Aktif' : $jemaat->status_keanggotaan,
        ]);

        $statusLabel = $targetStatus === 'Aktif' ? 'disetujui' : 'ditolak';

        // Notifikasi ke sekretaris (log aktivitas)
        Auth::user()->notify(new AdminNotification(
            title:   'Verifikasi Akun Jemaat',
            message: "Pendaftaran akun jemaat {$jemaat->nama} telah {$statusLabel}.",
            icon:    '👤',
            url:     route('admin.verifikasi-jemaat.index'),
        ));

        // Notifikasi ke jemaat yang bersangkutan
        if ($jemaat->user) {
            $pesanJemaat = $targetStatus === 'Aktif'
                ? 'Selamat! Pendaftaran akun Anda di GKI Betlehem telah diverifikasi dan disetujui. Silakan mengakses layanan jemaat.'
                : 'Pendaftaran akun Anda belum dapat disetujui.' . ($catatan ? ' Alasan: ' . $catatan : ' Silakan hubungi Sekretaris Gereja untuk informasi lebih lanjut.');

            $jemaat->user->notify(new JemaatNotification(
                title:   'Status Verifikasi Akun',
                message: $pesanJemaat,
                icon:    $targetStatus === 'Aktif' ? '✅' : '❌',
                url:     route('jemaat.status'),
            ));
        }

        return redirect()->route('admin.verifikasi-jemaat.index')
            ->with('success', "Pendaftaran akun {$jemaat->nama} berhasil {$statusLabel}.");
    }
}
