<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InformationController extends Controller
{
    public function donation()
    {
        return view('pages.informations.donation');
    }

    public function schedule()
    {
        // Ambil semua kebaktian berikut relasi kategorial, diurutkan berdasarkan tanggal terbaru
        $kebaktianList = \App\Models\Kebaktian::with(['kategorial', 'petugasKebaktian.phmj'])
            ->orderBy('tanggal_kebaktian', 'asc')
            ->get();

        // Kelompokkan berdasarkan nama kategorial
        $jadwalByKategorial = $kebaktianList->groupBy(function ($item) {
            return $item->kategorial->nama_kategorial ?? 'Umum';
        });

        // Kelompokkan berdasarkan sektor
        $sektorNames = ['Sikhem', 'Moria', 'Galilea', 'Kalvari', 'Betania'];
        $jadwalBySektor = [];

        foreach ($sektorNames as $sektorName) {
            $rows = $kebaktianList->filter(function ($item) use ($sektorName) {
                return $item->sektor === $sektorName;
            })->values();

            if ($rows->isNotEmpty()) {
                $jadwalBySektor[$sektorName] = $rows->groupBy(function ($item) {
                    return $item->kategorial->nama_kategorial ?? 'Umum';
                });
            }
        }

        return view('pages.informations.schedule', compact('jadwalBySektor', 'jadwalByKategorial'));
    }


    public function news()
    {
        $newsList = \App\Models\Konten::where('jenis_konten', 'Berita')
            ->where('status', 'publish')
            ->orderBy('tanggal_konten', 'desc')
            ->paginate(6);

        return view('pages.informations.news.index', compact('newsList'));
    }

    public function showNews($id)
    {
        $news = \App\Models\Konten::findOrFail($id);

        if ($news->jenis_konten !== 'Berita' || $news->status !== 'publish') {
            abort(404);
        }

        return view('pages.informations.news.show', compact('news'));
    }
}
