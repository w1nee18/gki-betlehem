<?php

namespace App\Http\Controllers;

use App\Models\Kebaktian;
use App\Models\Konten;
use Illuminate\View\View;

class InformationController extends Controller
{
    public function donation(): View
    {
        return view('pages.informations.donation');
    }

    public function schedule(): View
    {
        $kebaktianList = Kebaktian::with(['kategorial', 'sektor', 'petugasKebaktian.phmj'])
            ->orderBy('tanggal_kebaktian', 'asc')
            ->get();

        $jadwalByKategorial = $kebaktianList->groupBy(
            fn ($item) => $item->kategorial->nama_kategorial ?? 'Umum'
        );

        $jadwalUmum = $kebaktianList
            ->filter(fn ($item) => $item->sektor === null)
            ->groupBy(fn ($item) => $item->kategorial->nama_kategorial ?? 'Umum');

        $jadwalBySektor = $kebaktianList
            ->filter(fn ($item) => $item->sektor !== null)
            ->groupBy(fn ($item) => $item->sektor->nama_wilayah)
            ->map(function ($sektorItems) {
                return $sektorItems->groupBy(
                    fn ($item) => $item->kategorial->nama_kategorial ?? 'Umum'
                );
            });

        return view('pages.informations.schedule', compact('jadwalBySektor', 'jadwalByKategorial', 'jadwalUmum'));
    }

    public function news(): View
    {
        $newsList = Konten::where('jenis_konten', 'Berita')
            ->where('status', 'publish')
            ->orderBy('tanggal_konten', 'desc')
            ->paginate(6);

        return view('pages.informations.news.index', compact('newsList'));
    }

    public function showNews(int $id): View
    {
        $news = Konten::findOrFail($id);

        if ($news->jenis_konten !== 'Berita' || $news->status !== 'publish') {
            abort(404);
        }

        return view('pages.informations.news.show', compact('news'));
    }

    public function doa(): View
    {
        $pokokDoa = \App\Models\PermohonanDoa::with('jemaat.sektor')
            ->where('is_publik', true)
            ->where('status', '!=', 'Baru')
            ->orderBy('tanggal_pengajuan', 'desc')
            ->paginate(9);

        return view('pages.informations.doa', compact('pokokDoa'));
    }
}
