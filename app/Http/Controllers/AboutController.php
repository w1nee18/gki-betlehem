<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
    /**
     * Display the history page.
     */
    public function history()
    {
        return view('pages.about.history');
    }

    /**
     * Display the mission page.
     */
    public function mission()
    {
        return view('pages.about.mission');
    }

    /**
     * Display the vision page.
     */
    public function vision()
    {
        return view('pages.about.vision');
    }

    /**
     * Display the staff page.
     */
    public function staff()
    {
        return view('pages.staff');
    }

    /**
     * Display the PHMJ page.
     */
    public function phmj()
    {
        return view('pages.functionaries.phmj');
    }

    /**
     * Display the Coordinator page.
     */
    public function coordinator()
    {
        return view('pages.functionaries.coordinator');
    }

    /**
     * Display the Missionary page.
     */
    public function missionary()
    {
        return view('pages.functionaries.missionary');
    }

    /**
     * Display the Categorical page.
     */
    public function categorical()
    {
        return view('pages.functionaries.categorical');
    }
}
