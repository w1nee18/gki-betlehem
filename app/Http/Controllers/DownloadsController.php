<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DownloadsController extends Controller
{
    /**
     * Display the downloads page.
     */
    public function index()
    {
        return view('pages.downloads');
    }
}
