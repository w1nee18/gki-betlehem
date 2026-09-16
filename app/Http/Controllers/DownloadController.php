<?php

namespace App\Http\Controllers;

use App\Models\Konten;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DownloadController extends Controller
{
    public function form(): View
    {
        $formulir = Konten::where('jenis_konten', 'Formulir Lainnya')
            ->where('status', 'publish')
            ->orderBy('tanggal_konten', 'desc')
            ->paginate(12);

        return view('pages.downloads.form', compact('formulir'));
    }

    public function news(Request $request): View
    {
        $currentMonth = $request->filled('bulan') ? (int) $request->bulan : now()->month;
        $currentYear  = $request->filled('tahun') ? (int) $request->tahun : now()->year;

        $query = Konten::where('jenis_konten', 'Warta Jemaat')
            ->where('status', 'publish')
            ->whereMonth('tanggal_konten', $currentMonth)
            ->whereYear('tanggal_konten', $currentYear);

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_konten', $request->tanggal);
        }

        $warta = $query->orderBy('tanggal_konten', 'desc')->paginate(12);

        $wartaDates = Konten::where('jenis_konten', 'Warta Jemaat')
            ->where('status', 'publish')
            ->whereMonth('tanggal_konten', $currentMonth)
            ->whereYear('tanggal_konten', $currentYear)
            ->pluck('tanggal_konten')
            ->map(fn ($d) => Carbon::parse($d)->format('Y-m-d'))
            ->toArray();

        return view('pages.downloads.news', compact('warta', 'currentMonth', 'currentYear', 'wartaDates'));
    }

    public function worship(Request $request): View
    {
        $currentMonth = $request->filled('bulan') ? (int) $request->bulan : now()->month;
        $currentYear  = $request->filled('tahun') ? (int) $request->tahun : now()->year;

        $query = Konten::where('jenis_konten', 'Tata Ibadah')
            ->where('status', 'publish')
            ->whereMonth('tanggal_konten', $currentMonth)
            ->whereYear('tanggal_konten', $currentYear);

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_konten', $request->tanggal);
        }

        $tataIbadah = $query->orderBy('tanggal_konten', 'desc')->paginate(12);

        $ibadahDates = Konten::where('jenis_konten', 'Tata Ibadah')
            ->where('status', 'publish')
            ->whereMonth('tanggal_konten', $currentMonth)
            ->whereYear('tanggal_konten', $currentYear)
            ->pluck('tanggal_konten')
            ->map(fn ($d) => Carbon::parse($d)->format('Y-m-d'))
            ->toArray();

        return view('pages.downloads.worship', compact('tataIbadah', 'currentMonth', 'currentYear', 'ibadahDates'));
    }
}
