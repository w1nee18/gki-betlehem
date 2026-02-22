<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Konten;
use App\Models\Kebaktian;
use App\Models\Phmj;
use App\Models\Kategorial;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman utama Dashboard Admin.
     */
    public function index()
    {
        $statistik = [
            'total_users' => User::count(),
            'total_konten' => Konten::count(),
            'total_kebaktian' => Kebaktian::count(),
            'total_phmj' => Phmj::count(),
            'total_kategorial' => Kategorial::count(),
        ];

        // 5 Konten terbaru
        $kontenTerbaru = Konten::with('user')->orderBy('created_at', 'desc')->take(5)->get();

        // 5 Kebaktian terdekat/terbaru
        $kebaktianTerdekat = Kebaktian::with(['kategorial', 'user'])
            ->orderBy('tanggal_kebaktian', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('statistik', 'kontenTerbaru', 'kebaktianTerdekat'));
    }
}
