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
     * Daftar jemaat yang menunggu verifikasi keanggotaan.
     */
    public function index(Request $request)
    {
        $status = $request->input('status', 'Menunggu Verifikasi');

        $query = Jemaat::with(['sektor', 'user'])
            ->whereNotNull('id_user') // hanya yang register mandiri
            ->orderBy('created_at', 'desc');

        if ($status) {
            $query->where('status_keanggotaan', $status);
        }

        $jemaatList = $query->paginate(15)->withQueryString();

        $totalMenunggu = Jemaat::whereNotNull('id_user')->where('status_keanggotaan', 'Menunggu Verifikasi')->count();
        $totalAktif    = Jemaat::whereNotNull('id_user')->where('status_keanggotaan', 'Aktif')->count();
        $totalDitolak  = Jemaat::whereNotNull('id_user')->where('status_keanggotaan', 'Ditolak')->count();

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
     * Proses verifikasi keanggotaan jemaat (Approve / Reject).
     */
    public function verifikasi(VerifikasiJemaatRequest $request, Jemaat $jemaat)
    {
        $validated = $request->validated();

        $jemaat->update([
            'status_keanggotaan' => $validated['status_keanggotaan'],
        ]);

        $statusLabel = $validated['status_keanggotaan'] === 'Aktif' ? 'disetujui' : 'ditolak';

        // Notifikasi ke sekretaris (log aktivitas admin)
        Auth::user()->notify(new AdminNotification(
            title:   'Verifikasi Keanggotaan',
            message: 'Keanggotaan ' . $jemaat->nama . ' telah ' . $statusLabel . '.',
            icon:    '👤',
            url:     route('admin.verifikasi-jemaat.index'),
        ));

        // Notifikasi ke jemaat yang bersangkutan (jika memiliki akun)
        if ($jemaat->user) {
            $pesanJemaat = $validated['status_keanggotaan'] === 'Aktif'
                ? 'Selamat! Pendaftaran keanggotaan Anda di GKI Betlehem telah diverifikasi dan disetujui.'
                : 'Pendaftaran keanggotaan Anda belum dapat disetujui. Silakan hubungi sekretaris gereja untuk informasi lebih lanjut.';

            $jemaat->user->notify(new JemaatNotification(
                title:   'Status Pendaftaran Keanggotaan',
                message: $pesanJemaat,
                icon:    $validated['status_keanggotaan'] === 'Aktif' ? '✅' : '❌',
                url:     route('jemaat.status'),
            ));
        }

        return redirect()->route('admin.verifikasi-jemaat.index')
            ->with('success', "Keanggotaan {$jemaat->nama} berhasil {$statusLabel}.");
    }
}
