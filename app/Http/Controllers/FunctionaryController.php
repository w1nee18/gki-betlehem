<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FunctionaryController extends Controller
{
    public function phmj()
    {
        $phmjList = \App\Models\Phmj::with('jabatan')->where('status', 'Aktif')->get();
        return view('pages.functionaries.phmj', compact('phmjList'));
    }

    public function categorical()
    {
        return view('pages.functionaries.categorical');
    }

    public function coordinator()
    {
        return view('pages.functionaries.coordinator');
    }
}
