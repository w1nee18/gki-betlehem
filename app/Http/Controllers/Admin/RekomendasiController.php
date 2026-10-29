<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jemaat;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RekomendasiController extends Controller
{
    /** Usia minimum rekomendasi sidi (tahun). */
    const USIA_MIN_SIDI = 17;

    /**
     * Tampilkan daftar rekomendasi baptis dan sidi.
     */
    public function index(Request $request)
    {
        $tab    = $request->get('tab', 'baptis');
        $search = $request->get('search', '');

        // ── Rekomendasi Baptis ──────────────────────────────────────────
        // Di GKI, baptis mencakup Baptis Anak (bayi/anak-anak) dan Baptis Dewasa.
        // Semua warga jemaat aktif yang belum menerima Baptis Kudus berhak direkomendasikan.
        $queryBaptis = Jemaat::with('sektor')
            ->where('status_keanggotaan', 'Aktif')
            ->where('status_baptis', false);

        if ($search && $tab === 'baptis') {
            $queryBaptis->where('nama', 'like', "%{$search}%");
        }

        $rekomendasiBaptis = $queryBaptis
            ->orderByRaw('CASE WHEN tanggal_lahir IS NULL THEN 1 ELSE 0 END, TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) DESC, nama ASC')
            ->paginate(15, ['*'], 'page_baptis')
            ->appends($request->query());

        // ── Rekomendasi Sidi ────────────────────────────────────────────
        $querySidi = Jemaat::with('sektor')
            ->where('status_keanggotaan', 'Aktif')
            ->where('status_baptis', true)
            ->where('status_sidi', false)
            ->whereNotNull('tanggal_lahir')
            ->whereDate('tanggal_lahir', '<=', Carbon::now()->subYears(self::USIA_MIN_SIDI)->toDateString());

        if ($search && $tab === 'sidi') {
            $querySidi->where('nama', 'like', "%{$search}%");
        }

        $rekomendasiSidi = $querySidi
            ->orderByRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) DESC, nama ASC')
            ->paginate(15, ['*'], 'page_sidi')
            ->appends($request->query());

        // ── Statistik ───────────────────────────────────────────────────
        $statistik = [
            'total_rekomendasi_baptis' => Jemaat::where('status_keanggotaan', 'Aktif')
                ->where('status_baptis', false)
                ->count(),
            'total_rekomendasi_sidi' => Jemaat::where('status_keanggotaan', 'Aktif')
                ->where('status_baptis', true)
                ->where('status_sidi', false)
                ->whereNotNull('tanggal_lahir')
                ->whereDate('tanggal_lahir', '<=', Carbon::now()->subYears(self::USIA_MIN_SIDI)->toDateString())
                ->count(),
        ];

        return view('admin.rekomendasi.index', compact(
            'rekomendasiBaptis',
            'rekomendasiSidi',
            'statistik',
            'tab',
            'search'
        ));
    }

    /**
     * Generate dan stream PDF surat undangan atau sertifikat rekomendasi untuk satu jemaat.
     */
    public function undanganPdf(Request $request, Jemaat $jemaat)
    {
        $jenis  = $request->get('jenis', 'baptis'); // 'baptis' atau 'sidi'
        $desain = $request->get('desain', 'resmi'); // 'resmi' (Surat Dinas) atau 'sertifikat' (Sertifikat Full A4)

        $jemaat->load('sektor');

        $logoPath = public_path('images/gkiLogo.png');

        $isSertifikat = in_array($desain, ['sertifikat', 'piagam']);

        $viewName = $isSertifikat
            ? 'admin.rekomendasi.undangan-sertifikat-pdf'
            : 'admin.rekomendasi.undangan-pdf';

        $pdf = Pdf::loadView($viewName, compact('jemaat', 'jenis', 'desain', 'logoPath'))
            ->setPaper('a4', 'portrait')
            ->setOption('defaultFont', $isSertifikat ? 'sans-serif' : 'serif')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isRemoteEnabled', true);

        $prefix = $isSertifikat ? 'sertifikat' : 'undangan';
        $namaFile = $prefix . '-' . $jenis . '-' . str_replace(' ', '-', strtolower($jemaat->nama)) . '.pdf';

        return $pdf->stream($namaFile);
    }
}
