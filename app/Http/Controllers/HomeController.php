<?php

namespace App\Http\Controllers;

use App\Models\Konten;
use App\Models\Kegiatan;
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

        // Ambil langsung dari tabel kegiatan (single source of truth kegiatan gereja)
        $latestKegiatan = Kegiatan::orderBy('tanggal_mulai', 'desc')
            ->take(3)
            ->get();

        $latestWarta = Konten::where('jenis_konten', 'Warta Jemaat')
            ->where('status', 'publish')
            ->orderBy('tanggal_konten', 'desc')
            ->first();

        return view('pages.home.index', compact('latestNews', 'latestKegiatan', 'latestWarta'));
    }
}

