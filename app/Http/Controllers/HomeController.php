<?php

namespace App\Http\Controllers;

use App\Models\Konten;
use App\Models\PermohonanDoa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $latestNews = Konten::where('jenis_konten', 'Berita')
            ->where('status', 'publish')
            ->orderBy('tanggal_konten', 'desc')
            ->take(3)
            ->get();

        $latestKegiatan = Konten::where('jenis_konten', 'Kegiatan')
            ->where('status', 'publish')
            ->orderBy('tanggal_konten', 'desc')
            ->take(2)
            ->get();

        $latestWarta = Konten::where('jenis_konten', 'Warta Jemaat')
            ->where('status', 'publish')
            ->orderBy('tanggal_konten', 'desc')
            ->first();

        // 3 Pokok doa publik yang telah diverifikasi
        $publicPrayers = PermohonanDoa::with('jemaat.sektor')
            ->where('is_publik', true)
            ->where('status', '!=', 'Baru')
            ->orderBy('tanggal_pengajuan', 'desc')
            ->take(3)
            ->get();

        return view('pages.home.index', compact('latestNews', 'latestKegiatan', 'latestWarta', 'publicPrayers'));
    }

    public function kirimDoa(Request $request)
    {
        $request->validate([
            'isi_permohonan' => 'required|string|min:5',
        ], [
            'isi_permohonan.required' => 'Mohon tuliskan permohonan doa Anda pada kotak yang tersedia.',
            'isi_permohonan.min'      => 'Permohonan doa minimal 5 karakter.',
        ]);

        $idJemaat = null;
        if (Auth::check() && Auth::user()->jemaat) {
            $idJemaat = Auth::user()->jemaat->id;
        }

        PermohonanDoa::create([
            'id_jemaat'         => $idJemaat,
            'is_anonim'         => true,
            'kategori'          => 'Umum',
            'isi_permohonan'    => trim($request->input('isi_permohonan')),
            'status'            => 'Baru',
            'is_publik'         => false,
            'tanggal_pengajuan' => now(),
        ]);

        return redirect()->to(url('/#pokok-doa'))->with('success_doa', 'Terima kasih, permohonan doa Anda telah kami terima untuk didoakan bersama.');
    }
}
