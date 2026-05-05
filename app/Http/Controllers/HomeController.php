<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the home page.
     */
    public function index()
    {
        $latestNews = \App\Models\Konten::where('jenis_konten', 'Berita')
            ->where('status', 'publish')
            ->orderBy('tanggal_konten', 'desc')
            ->take(3)
            ->get();

        $latestKegiatan = \App\Models\Konten::where('jenis_konten', 'Kegiatan')
            ->where('status', 'publish')
            ->orderBy('tanggal_konten', 'desc')
            ->take(2)
            ->get();

        $latestWarta = \App\Models\Konten::where('jenis_konten', 'Warta Jemaat')
            ->where('status', 'publish')
            ->orderBy('tanggal_konten', 'desc')
            ->first();

        return view('pages.home.index', compact('latestNews', 'latestKegiatan', 'latestWarta'));
    }
}
