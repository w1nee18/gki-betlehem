<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GalleryController extends Controller
{
    /**
     * Display the gallery page.
     */
    public function index()
    {
        return view('pages.gallery.index');
    }
}
