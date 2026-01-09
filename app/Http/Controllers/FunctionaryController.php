<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FunctionaryController extends Controller
{
    public function phmj()
    {
        return view('pages.functionaries.phmj');
    }

    public function categorical()
    {
        return view('pages.functionaries.categorical');
    }

    public function coordinator()
    {
        return view('pages.functionaries.coordinator');
    }

    public function missionary()
    {
        return view('pages.functionaries.missionary');
    }
}
