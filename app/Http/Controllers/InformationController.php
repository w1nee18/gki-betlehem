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

    public function service()
    {
        return view('pages.informations.service');
    }
}
