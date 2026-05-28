<?php

namespace App\Http\Controllers;

use App\Models\Konten;
use Carbon\Carbon;
use Illuminate\Http\Request;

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
        [$currentMonth, $currentYear, $warta, $wartaDates] =
            $this->getKontenByMonth('Warta Jemaat', $request, 'warta_dates');

        return view('pages.downloads.news', compact('warta', 'currentMonth', 'currentYear', 'wartaDates'));
    }

    public function worship(Request $request)
    {
        [$currentMonth, $currentYear, $tataIbadah, $ibadahDates] =
            $this->getKontenByMonth('Tata Ibadah', $request, 'ibadah_dates');

        return view('pages.downloads.worship', compact('tataIbadah', 'currentMonth', 'currentYear', 'ibadahDates'));
    }

    // ──────────────────────────────────────────────────────────────
    // PRIVATE HELPERS
    // ──────────────────────────────────────────────────────────────

    /**
     * Ambil konten berdasarkan jenis dan filter bulan/tahun/tanggal dari request.
     * Dipakai bersama oleh news() dan worship() untuk menghindari duplikasi.
     *
     * @return array{0: int, 1: int, 2: \Illuminate\Pagination\LengthAwarePaginator, 3: array}
     */
    private function getKontenByMonth(string $jenis, Request $request, string $datesKey): array
    {
        // Tentukan bulan & tahun aktif (default: bulan ini)
        $currentMonth = $request->has('bulan') ? (int) $request->bulan : now()->month;
        $currentYear  = $request->has('tahun') ? (int) $request->tahun : now()->year;

        $query = Konten::where('jenis_konten', $jenis)
            ->where('status', 'publish')
            ->whereMonth('tanggal_konten', $currentMonth)
            ->whereYear('tanggal_konten',  $currentYear);

        // Filter hari spesifik jika diklik dari kalender
        if ($request->has('tanggal')) {
            $query->whereDate('tanggal_konten', $request->tanggal);
        }

        $konten = $query->orderBy('tanggal_konten', 'desc')->paginate(12);

        // Ambil semua tanggal yang punya konten (untuk highlight kalender)
        $dates = Konten::where('jenis_konten', $jenis)
            ->where('status', 'publish')
            ->whereMonth('tanggal_konten', $currentMonth)
            ->whereYear('tanggal_konten',  $currentYear)
            ->pluck('tanggal_konten')
            ->map(fn ($d) => Carbon::parse($d)->format('Y-m-d'))
            ->toArray();

        return [$currentMonth, $currentYear, $konten, $dates];
    }
}
