<?php

namespace App\Http\Controllers;

use App\Models\Konten;
use App\Models\Kegiatan;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        [$latestNews, $latestKegiatan, $latestWarta] = Cache::remember('public_home_data', 300, function () {
            $news = Konten::where('jenis_konten', 'Berita')
                ->where('status', 'publish')
                ->orderBy('tanggal_konten', 'desc')
                ->take(3)
                ->get();

            $kegiatan = Kegiatan::orderBy('tanggal_mulai', 'desc')
                ->take(3)
                ->get();

            $warta = Konten::where('jenis_konten', 'Warta Jemaat')
                ->where('status', 'publish')
                ->orderBy('tanggal_konten', 'desc')
                ->first();

            return [$news, $kegiatan, $warta];
        });

        return view('pages.home.index', compact('latestNews', 'latestKegiatan', 'latestWarta'));
    }
}