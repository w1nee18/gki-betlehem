<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DownloadController extends Controller
{
    public function form()
    {
        return view('pages.downloads.form');
    }

    public function news()
    {
        return view('pages.downloads.news');
    }

    public function worship()
    {
        return view('pages.downloads.worship');
    }
}
