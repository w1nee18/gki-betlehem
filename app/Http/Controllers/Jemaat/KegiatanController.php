<?php

namespace App\Http\Controllers\Jemaat;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\PendaftaranKegiatan;
use App\Models\User;
use App\Notifications\AdminNotification;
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

        $existing = PendaftaranKegiatan::where('id_kegiatan', $kegiatan->id)
            ->where('id_jemaat', $jemaat->id)
            ->where('status', 'Terdaftar')
            ->exists();

        if ($existing) {
            return back()->with('error', 'Anda sudah terdaftar pada kegiatan ini.');
        }

        if ($kegiatan->status !== 'Pendaftaran Dibuka') {
            return back()->with('error', 'Pendaftaran kegiatan ini sudah ditutup.');
        }

        if (!$kegiatan->kuotaTersedia()) {
            return back()->with('error', 'Kuota kegiatan ini sudah penuh.');
        }

        DB::transaction(function () use ($kegiatan, $jemaat) {
            PendaftaranKegiatan::create([
                'id_kegiatan'    => $kegiatan->id,
                'id_jemaat'      => $jemaat->id,
                'tanggal_daftar' => now()->toDateString(),
                'status'         => 'Terdaftar',
            ]);
        });

        $sekretarisUsers = User::whereHas('role', fn ($q) => $q->where('nama_role', 'Sekretaris'))->get();
        foreach ($sekretarisUsers as $sekretaris) {
            $sekretaris->notify(new AdminNotification(
                title:   'Pendaftaran Kegiatan Baru',
                message: "{$jemaat->nama} mendaftar pada kegiatan \"{$kegiatan->nama_kegiatan}\".",
                icon:    '📅',
                url:     route('admin.kegiatan.show', $kegiatan->id),
            ));
        }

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

        $sekretarisUsers = User::whereHas('role', fn ($q) => $q->where('nama_role', 'Sekretaris'))->get();
        foreach ($sekretarisUsers as $sekretaris) {
            $sekretaris->notify(new AdminNotification(
                title:   'Pembatalan Pendaftaran Kegiatan',
                message: "{$jemaat->nama} membatalkan pendaftaran pada kegiatan \"{$kegiatan->nama_kegiatan}\".",
                icon:    '⚠️',
                url:     route('admin.kegiatan.show', $kegiatan->id),
            ));
        }

        return back()->with('success', 'Pendaftaran kegiatan berhasil dibatalkan.');
    }
}
