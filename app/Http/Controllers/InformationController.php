<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InformationController extends Controller
{
    public function catechism()
    {
        return view('pages.informations.catechism');
    }

    public function donation()
    {
        return view('pages.informations.donation');
    }

    public function schedule()
    {
        return view('pages.informations.schedule');
    }


    public function news()
    {
        $newsList = \App\Models\Konten::where('jenis_konten', 'Berita')
            ->where('status', 'publish')
            ->orderBy('tanggal_konten', 'desc')
            ->paginate(6);

        return view('pages.informations.news', compact('newsList'));
    }

    public function showNews($id)
    {
        $news = \App\Models\Konten::findOrFail($id);
        
        // Ensure it's a published news article
        if ($news->jenis_konten !== 'Berita' || $news->status !== 'publish') {
            abort(404);
        }

        return view('pages.informations.news_show', compact('news'));
    }
}
