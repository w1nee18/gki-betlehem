<?php

namespace App\Http\Controllers\Jemaat;

use App\Http\Controllers\Controller;
use App\Http\Requests\Jemaat\StoreSuratKeteranganRequest;
use App\Models\SuratKeterangan;
use App\Models\User;
use App\Notifications\AdminNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SuratKeteranganController extends Controller
{
    /**
     * Riwayat pengajuan surat keterangan jemaat login.
     */
    public function index()
    {
        $jemaat = Auth::user()->jemaat;
        if (!$jemaat) {
            return redirect()->route('jemaat.status');
        }

        // Tandai notifikasi terkait surat keterangan milik jemaat ini sebagai sudah dibaca
        Auth::user()->unreadNotifications()
            ->where(function ($q) {
                $q->where('data', 'like', '%surat%')
                  ->orWhere('data', 'like', '%Surat%');
            })
            ->update(['read_at' => now()]);

        $suratList = SuratKeterangan::where('id_jemaat', $jemaat->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('pages.jemaat.surat-keterangan.index', compact('suratList', 'jemaat'));
    }

    /**
     * Formulir pengajuan surat keterangan baru.
     */
    public function create()
    {
        $jemaat = Auth::user()->jemaat;

        return view('pages.jemaat.surat-keterangan.create', compact('jemaat'));
    }

    /**
     * Simpan pengajuan surat keterangan dan kirim notifikasi ke Sekretaris.
     */
    public function store(StoreSuratKeteranganRequest $request)
    {
        $jemaat = Auth::user()->jemaat;
        if (!$jemaat) {
            abort(403, 'Profil jemaat tidak ditemukan.');
        }

        $validated = $request->validated();

        $surat = SuratKeterangan::create([
            'id_jemaat'         => $jemaat->id,
            'jenis_surat'       => $validated['jenis_surat'],
            'tanggal_pengajuan' => now()->toDateString(),
            'tujuan_gereja'     => $validated['tujuan_gereja'] ?? null,
            'asal_gereja'       => $validated['asal_gereja'] ?? null,
            'keterangan'        => $validated['keterangan'] ?? null,
            'status'            => 'Menunggu',
        ]);

        // Notifikasi ke seluruh Sekretaris Gereja
        $sekretarisUsers = User::whereHas('role', fn ($q) => $q->where('nama_role', 'Sekretaris'))->get();
        foreach ($sekretarisUsers as $sekretaris) {
            $sekretaris->notify(new AdminNotification(
                title:   'Pengajuan Surat Baru',
                message: "{$jemaat->nama} mengajukan surat {$validated['jenis_surat']} dan menunggu untuk diproses.",
                icon:    '📋',
                url:     route('admin.surat-keterangan.index'),
            ));
        }

        return redirect()->route('jemaat.surat-keterangan.index')
            ->with('success', 'Pengajuan surat keterangan berhasil dikirim dan sedang menunggu verifikasi Sekretaris.');
    }

    /**
     * Download surat PDF yang sudah diterbitkan.
     */
    public function download(SuratKeterangan $suratKeterangan)
    {
        $jemaat = Auth::user()->jemaat;
        if (!$jemaat || $suratKeterangan->id_jemaat !== $jemaat->id) {
            abort(403);
        }

        if (!$suratKeterangan->berkas_surat || !Storage::disk('public')->exists($suratKeterangan->berkas_surat)) {
            return back()->with('error', 'Berkas surat belum tersedia.');
        }

        return Storage::disk('public')->download(
            $suratKeterangan->berkas_surat,
            'surat-' . str_replace(' ', '-', strtolower($suratKeterangan->jenis_surat)) . '.pdf'
        );
    }
}
