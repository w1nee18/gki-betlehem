<?php

namespace App\Http\Controllers;

use App\Models\Konten;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DownloadController extends Controller
{
    public function form()
    {
        $formulir = Konten::where('jenis_konten', 'Formulir Lainnya')
            ->where('status', 'publish')
            ->orderBy('tanggal_konten', 'desc')
            ->paginate(12);
        return view('pages.downloads.form', compact('formulir'));
    }

    public function news(Request $request)
    {
        $query = Konten::where('jenis_konten', 'Warta Jemaat')
            ->where('status', 'publish');

        // Determine the default month and year (current date)
        if (!$request->has('bulan') || !$request->has('tahun')) {
            $currentMonth = now()->month;
            $currentYear = now()->year;
        } else {
            $currentMonth = (int) $request->bulan;
            $currentYear = (int) $request->tahun;
        }

        // Always filter the list by the calendar's current month/year
        $query->whereMonth('tanggal_konten', $currentMonth)
            ->whereYear('tanggal_konten', $currentYear);

        // Filter by specific date if clicked on calendar
        if ($request->has('tanggal')) {
            $tanggal = $request->tanggal;
            $query->whereDate('tanggal_konten', $tanggal);
        }

        $warta = $query->orderBy('tanggal_konten', 'desc')->paginate(12);

        // Get all dates that have warta for calendar highlighting
        $wartaDates = Konten::where('jenis_konten', 'Warta Jemaat')
            ->where('status', 'publish')
            ->whereMonth('tanggal_konten', $currentMonth)
            ->whereYear('tanggal_konten', $currentYear)
            ->pluck('tanggal_konten')
            ->map(fn($d) => Carbon::parse($d)->format('Y-m-d'))
            ->toArray();

        return view('pages.downloads.news', compact('warta', 'currentMonth', 'currentYear', 'wartaDates'));
    }

    public function worship(Request $request)
    {
        $query = Konten::where('jenis_konten', 'Tata Ibadah')
            ->where('status', 'publish');

        // Determine the default month and year (current date)
        if (!$request->has('bulan') || !$request->has('tahun')) {
            $currentMonth = now()->month;
            $currentYear = now()->year;
        } else {
            $currentMonth = (int) $request->bulan;
            $currentYear = (int) $request->tahun;
        }

        // Always filter the list by the calendar's current month/year
        $query->whereMonth('tanggal_konten', $currentMonth)
            ->whereYear('tanggal_konten', $currentYear);

        // Filter by specific date if clicked on calendar
        if ($request->has('tanggal')) {
            $tanggal = $request->tanggal;
            $query->whereDate('tanggal_konten', $tanggal);
        }

        $tataIbadah = $query->orderBy('tanggal_konten', 'desc')->paginate(12);

        // Get all dates that have tata ibadah for calendar highlighting
        $ibadahDates = Konten::where('jenis_konten', 'Tata Ibadah')
            ->where('status', 'publish')
            ->whereMonth('tanggal_konten', $currentMonth)
            ->whereYear('tanggal_konten', $currentYear)
            ->pluck('tanggal_konten')
            ->map(fn($d) => Carbon::parse($d)->format('Y-m-d'))
            ->toArray();

        return view('pages.downloads.worship', compact('tataIbadah', 'currentMonth', 'currentYear', 'ibadahDates'));
    }
}
