<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function history()
    {
        return view('pages.about.history');
    }

    public function mission()
    {
        return view('pages.about.mission');
    }

    public function vision()
    {
        return view('pages.about.vision');
    }

    public function staff()
    {
        return view('pages.staff');
    }

    public function phmj()
    {
        return view('pages.functionaries.phmj');
    }

    public function coordinator()
    {
        return view('pages.functionaries.coordinator');
    }

    public function missionary()
    {
        return view('pages.functionaries.missionary');
    }

    public function categorical()
    {
        return view('pages.functionaries.categorical');
    }
}
