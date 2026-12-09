<?php

namespace App\Http\Controllers;

use App\Models\Kebaktian;
use App\Models\Kegiatan;
use App\Models\Konten;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class InformationController extends Controller
{
    public function donation(): View
    {
        return view('pages.informations.donation');
    }

    public function schedule(): View
    {
        [$jadwalBySektor, $jadwalByKategorial, $jadwalUmum] = Cache::remember('public_schedule_data', 300, function () {
            $kebaktianList = Kebaktian::with(['kategorial:id,nama_kategorial', 'sektor:id,nama_wilayah', 'petugasKebaktian.phmj:id,nama'])
                ->orderBy('tanggal_kebaktian', 'asc')
                ->get();

            $byKategorial = $kebaktianList->groupBy(
                fn ($item) => $item->kategorial->nama_kategorial ?? 'Umum'
            );

            $umum = $kebaktianList
                ->filter(fn ($item) => $item->sektor === null)
                ->groupBy(fn ($item) => $item->kategorial->nama_kategorial ?? 'Umum');

            $bySektor = $kebaktianList
                ->filter(fn ($item) => $item->sektor !== null)
                ->groupBy(fn ($item) => $item->sektor->nama_wilayah)
                ->map(function ($sektorItems) {
                    return $sektorItems->groupBy(
                        fn ($item) => $item->kategorial->nama_kategorial ?? 'Umum'
                    );
                });

            return [$bySektor, $byKategorial, $umum];
        });

        return view('pages.informations.schedule', compact('jadwalBySektor', 'jadwalByKategorial', 'jadwalUmum'));
    }

    public function news(): View
    {
        $page = request()->integer('page', 1);
        $newsList = Cache::remember("public_news_page_{$page}", 300, function () {
            return Konten::where('jenis_konten', 'Berita')
                ->where('status', 'publish')
                ->orderBy('tanggal_konten', 'desc')
                ->paginate(6);
        });

        return view('pages.informations.news.index', compact('newsList'));
    }

    public function showNews(int $id): View
    {
        $news = Cache::remember("public_news_detail_{$id}", 300, function () use ($id) {
            return Konten::findOrFail($id);
        });

        if ($news->jenis_konten !== 'Berita' || $news->status !== 'publish') {
            abort(404);
        }

        return view('pages.informations.news.show', compact('news'));
    }

    public function kegiatan(Request $request): View
    {
        $status = $request->query('status');
        $search = $request->query('q');

        $query = Kegiatan::withCount(['pendaftaran' => function ($q) {
            $q->where('status', 'Terdaftar');
        }]);

        if ($status && in_array($status, ['Pendaftaran Dibuka', 'Selesai', 'Ditutup'])) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_kegiatan', 'like', "%{$search}%")
                  ->orWhere('tempat', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $kegiatanList = $query->orderBy('tanggal_mulai', 'desc')->paginate(9)->withQueryString();

        return view('pages.informations.kegiatan', compact('kegiatanList', 'status', 'search'));
    }
}