<?php

namespace App\Http\Controllers;

use App\Models\Konten;
use Illuminate\Http\Request;

class DownloadController extends Controller
{
    public function form()
    {
        $formulir = Konten::where('jenis_konten', 'Formulir Lainnya')
            ->where('status', 'publish')
            ->orderBy('tanggal_konten', 'desc')
            ->paginate(12);
        return view('pages.downloads.form', compact('formulir'));
    }

    public function news()
    {
        $warta = Konten::where('jenis_konten', 'Warta Jemaat')
            ->where('status', 'publish')
            ->orderBy('tanggal_konten', 'desc')
            ->paginate(12);
        return view('pages.downloads.news', compact('warta'));
    }

    public function worship()
    {
        $tataIbadah = Konten::where('jenis_konten', 'Tata Ibadah')
            ->where('status', 'publish')
            ->orderBy('tanggal_konten', 'desc')
            ->paginate(12);
        return view('pages.downloads.worship', compact('tataIbadah'));
    }
}
