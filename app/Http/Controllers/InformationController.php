<?php

namespace App\Http\Controllers;

use App\Models\Kebaktian;
use App\Models\Konten;
use Illuminate\Http\Request;

class InformationController extends Controller
{
    public function donation()
    {
        return view('pages.informations.donation');
    }

    public function schedule()
    {
        $sektorNames = config('church.sektor');

        // Ambil semua kebaktian berikut relasi, diurutkan berdasarkan tanggal
        $kebaktianList = Kebaktian::with(['kategorial', 'petugasKebaktian.phmj'])
            ->orderBy('tanggal_kebaktian', 'asc')
            ->get();

        // Kelompokkan berdasarkan nama kategorial
        $jadwalByKategorial = $kebaktianList->groupBy(
            fn ($item) => $item->kategorial->nama_kategorial ?? 'Umum'
        );

        // Kelompokkan berdasarkan sektor
        $jadwalBySektor = [];

        foreach ($sektorNames as $sektorName) {
            $rows = $kebaktianList
                ->filter(fn ($item) => $item->sektor === $sektorName)
                ->values();

            if ($rows->isNotEmpty()) {
                $jadwalBySektor[$sektorName] = $rows->groupBy(
                    fn ($item) => $item->kategorial->nama_kategorial ?? 'Umum'
                );
            }
        }

        return view('pages.informations.schedule', compact('jadwalBySektor', 'jadwalByKategorial'));
    }

    public function news()
    {
        $newsList = Konten::where('jenis_konten', 'Berita')
            ->where('status', 'publish')
            ->orderBy('tanggal_konten', 'desc')
            ->paginate(6);

        return view('pages.informations.news.index', compact('newsList'));
    }

    public function showNews(int $id)
    {
        $news = Konten::findOrFail($id);

        if ($news->jenis_konten !== 'Berita' || $news->status !== 'publish') {
            abort(404);
        }

        return view('pages.informations.news.show', compact('news'));
    }
}
