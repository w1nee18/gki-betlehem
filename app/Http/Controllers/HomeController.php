<?php

namespace App\Http\Controllers;

use App\Models\Konten;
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

        return view('pages.home.index', compact('latestNews', 'latestKegiatan', 'latestWarta'));
    }
}
