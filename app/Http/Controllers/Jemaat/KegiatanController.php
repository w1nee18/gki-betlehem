<?php

namespace App\Http\Controllers\Jemaat;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\PendaftaranKegiatan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KegiatanController extends Controller
{
    /**
     * Daftar kegiatan yang tersedia untuk didaftari.
     */
    public function index()
    {
        $jemaat = Auth::user()->jemaat;
        if (!$jemaat) {
            return redirect()->route('jemaat.status');
        }

        $kegiatanList = Kegiatan::withCount(['pendaftaran' => function ($q) {
            $q->where('status', 'Terdaftar');
        }])->where('status', 'Pendaftaran Dibuka')
           ->orderBy('tanggal_mulai', 'asc')
           ->paginate(12);

        // ID kegiatan yang sudah didaftarkan oleh jemaat ini
        $sudahDaftar = PendaftaranKegiatan::where('id_jemaat', $jemaat->id)
            ->where('status', 'Terdaftar')
            ->pluck('id_kegiatan')
            ->toArray();

        return view('pages.jemaat.kegiatan.index', compact('kegiatanList', 'jemaat', 'sudahDaftar'));
    }

    /**
     * Proses pendaftaran kegiatan.
     */
    public function daftar(Kegiatan $kegiatan)
    {
        $jemaat = Auth::user()->jemaat;
        if (!$jemaat) {
            abort(403);
        }

        // Cek sudah terdaftar
        $existing = PendaftaranKegiatan::where('id_kegiatan', $kegiatan->id)
            ->where('id_jemaat', $jemaat->id)
            ->where('status', 'Terdaftar')
            ->exists();

        if ($existing) {
            return back()->with('error', 'Anda sudah terdaftar pada kegiatan ini.');
        }

        // Cek status kegiatan
        if ($kegiatan->status !== 'Pendaftaran Dibuka') {
            return back()->with('error', 'Pendaftaran kegiatan ini sudah ditutup.');
        }

        // Cek kuota
        if (!$kegiatan->kuotaTersedia()) {
            return back()->with('error', 'Kuota kegiatan ini sudah penuh.');
        }

        DB::transaction(function () use ($kegiatan, $jemaat) {
            PendaftaranKegiatan::create([
                'id_kegiatan'   => $kegiatan->id,
                'id_jemaat'     => $jemaat->id,
                'tanggal_daftar' => now()->toDateString(),
                'status'        => 'Terdaftar',
            ]);
        });

        return back()->with('success', 'Berhasil mendaftar kegiatan "' . $kegiatan->nama_kegiatan . '".');
    }

    /**
     * Batalkan pendaftaran kegiatan.
     */
    public function batal(Kegiatan $kegiatan)
    {
        $jemaat = Auth::user()->jemaat;
        if (!$jemaat) {
            abort(403);
        }

        $pendaftaran = PendaftaranKegiatan::where('id_kegiatan', $kegiatan->id)
            ->where('id_jemaat', $jemaat->id)
            ->where('status', 'Terdaftar')
            ->first();

        if (!$pendaftaran) {
            return back()->with('error', 'Anda belum terdaftar pada kegiatan ini.');
        }

        $pendaftaran->update(['status' => 'Dibatalkan']);

        return back()->with('success', 'Pendaftaran kegiatan berhasil dibatalkan.');
    }
}
