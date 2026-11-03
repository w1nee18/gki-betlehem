<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jemaat;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RekomendasiController extends Controller
{
    /** Usia minimum rekomendasi baptis pemuda/dewasa (tahun). */
    const USIA_MIN_BAPTIS_DEWASA = 12;

    /** Usia minimum rekomendasi sidi (tahun). */
    const USIA_MIN_SIDI = 17;

    /**
     * Tampilkan daftar rekomendasi baptis dan sidi dengan filter kriteria & tindak lanjut.
     */
    public function index(Request $request)
    {
        $tab          = $request->get('tab', 'baptis');
        $search       = $request->get('search', '');
        $tindakLanjut = $request->get('tindak_lanjut', 'belum'); // 'belum', 'sudah', 'semua'
        $kategoriUsia = $request->get('usia', 'dewasa'); // 'dewasa' (>=12 thn), 'anak' (<12 thn), 'semua'

        // ── 1. Rekomendasi Baptis ──────────────────────────────────────
        $queryBaptis = Jemaat::with(['sektor', 'pengajuanSakramen'])
            ->where('status_keanggotaan', 'Aktif')
            ->where('status_baptis', false);

        // Filter kriteria usia baptis
        if ($kategoriUsia === 'dewasa') {
            $queryBaptis->where(function ($q) {
                $q->whereNull('tanggal_lahir')
                  ->orWhereDate('tanggal_lahir', '<=', Carbon::now()->subYears(self::USIA_MIN_BAPTIS_DEWASA)->toDateString());
            });
        } elseif ($kategoriUsia === 'anak') {
            $queryBaptis->whereNotNull('tanggal_lahir')
                        ->whereDate('tanggal_lahir', '>', Carbon::now()->subYears(self::USIA_MIN_BAPTIS_DEWASA)->toDateString());
        }

        // Filter tindak lanjut baptis
        if ($tindakLanjut === 'belum') {
            $queryBaptis->whereNull('tindak_lanjut_baptis')
                ->whereDoesntHave('pengajuanSakramen', function ($q) {
                    $q->where('jenis_sakramen', 'Baptis')
                      ->whereIn('status', ['Menunggu Verifikasi', 'Disetujui']);
                });
        } elseif ($tindakLanjut === 'sudah') {
            $queryBaptis->where(function ($q) {
                $q->whereNotNull('tindak_lanjut_baptis')
                  ->orWhereHas('pengajuanSakramen', function ($sub) {
                      $sub->where('jenis_sakramen', 'Baptis')
                          ->whereIn('status', ['Menunggu Verifikasi', 'Disetujui']);
                  });
            });
        }

        if ($search && $tab === 'baptis') {
            $queryBaptis->where('nama', 'like', "%{$search}%");
        }

        $rekomendasiBaptis = $queryBaptis
            ->orderByRaw('CASE WHEN tanggal_lahir IS NULL THEN 1 ELSE 0 END, TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) DESC, nama ASC')
            ->paginate(15, ['*'], 'page_baptis')
            ->appends($request->query());

        // ── 2. Rekomendasi Sidi ────────────────────────────────────────
        $querySidi = Jemaat::with(['sektor', 'pengajuanSakramen'])
            ->where('status_keanggotaan', 'Aktif')
            ->where('status_baptis', true)
            ->where('status_sidi', false)
            ->whereNotNull('tanggal_lahir')
            ->whereDate('tanggal_lahir', '<=', Carbon::now()->subYears(self::USIA_MIN_SIDI)->toDateString());

        // Filter tindak lanjut sidi
        if ($tindakLanjut === 'belum') {
            $querySidi->whereNull('tindak_lanjut_sidi')
                ->whereDoesntHave('pengajuanSakramen', function ($q) {
                    $q->where('jenis_sakramen', 'Sidi')
                      ->whereIn('status', ['Menunggu Verifikasi', 'Disetujui']);
                });
        } elseif ($tindakLanjut === 'sudah') {
            $querySidi->where(function ($q) {
                $q->whereNotNull('tindak_lanjut_sidi')
                  ->orWhereHas('pengajuanSakramen', function ($sub) {
                      $sub->where('jenis_sakramen', 'Sidi')
                          ->whereIn('status', ['Menunggu Verifikasi', 'Disetujui']);
                  });
            });
        }

        if ($search && $tab === 'sidi') {
            $querySidi->where('nama', 'like', "%{$search}%");
        }

        $rekomendasiSidi = $querySidi
            ->orderByRaw('TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) DESC, nama ASC')
            ->paginate(15, ['*'], 'page_sidi')
            ->appends($request->query());

        // ── 3. Statistik Ringkasan ─────────────────────────────────────
        $totalBelumBaptis = Jemaat::where('status_keanggotaan', 'Aktif')
            ->where('status_baptis', false)
            ->whereNull('tindak_lanjut_baptis')
            ->whereDoesntHave('pengajuanSakramen', fn ($q) => $q->where('jenis_sakramen', 'Baptis')->whereIn('status', ['Menunggu Verifikasi', 'Disetujui']))
            ->count();

        $totalBelumSidi = Jemaat::where('status_keanggotaan', 'Aktif')
            ->where('status_baptis', true)
            ->where('status_sidi', false)
            ->whereNotNull('tanggal_lahir')
            ->whereDate('tanggal_lahir', '<=', Carbon::now()->subYears(self::USIA_MIN_SIDI)->toDateString())
            ->whereNull('tindak_lanjut_sidi')
            ->whereDoesntHave('pengajuanSakramen', fn ($q) => $q->where('jenis_sakramen', 'Sidi')->whereIn('status', ['Menunggu Verifikasi', 'Disetujui']))
            ->count();

        $statistik = [
            'total_rekomendasi_baptis' => $totalBelumBaptis,
            'total_rekomendasi_sidi'   => $totalBelumSidi,
            'total_belum_tindak_lanjut'=> $totalBelumBaptis + $totalBelumSidi,
        ];

        return view('admin.rekomendasi.index', compact(
            'rekomendasiBaptis',
            'rekomendasiSidi',
            'statistik',
            'tab',
            'search',
            'tindakLanjut',
            'kategoriUsia'
        ));
    }

    /**
     * Tandai rekomendasi sebagai sudah ditindaklanjuti atau batalkan tindak lanjut.
     */
    public function tindakLanjuti(Request $request, Jemaat $jemaat)
    {
        $jenis  = $request->input('jenis', 'baptis'); // 'baptis' atau 'sidi'
        $action = $request->input('action', 'selesai'); // 'selesai' atau 'batal'

        $field = $jenis === 'sidi' ? 'tindak_lanjut_sidi' : 'tindak_lanjut_baptis';
        $jemaat->update([
            $field => $action === 'selesai' ? now()->toDateString() : null,
        ]);

        $pesan = $action === 'selesai'
            ? "Rekomendasi " . ucfirst($jenis) . " untuk {$jemaat->nama} telah ditandai sudah ditindaklanjuti."
            : "Status tindak lanjut rekomendasi " . ucfirst($jenis) . " untuk {$jemaat->nama} telah dibatalkan.";

        return back()->with('success', $pesan);
    }

    /**
     * Generate dan stream PDF surat undangan atau sertifikat rekomendasi untuk satu jemaat.
     */
    public function undanganPdf(Request $request, Jemaat $jemaat)
    {
        $jenis  = $request->get('jenis', 'baptis'); // 'baptis' atau 'sidi'
        $desain = $request->get('desain', 'resmi'); // 'resmi' atau 'sertifikat'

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

        $prefix     = $isSertifikat ? 'sertifikat' : 'undangan';
        $namaBersih = preg_replace('/[^a-z0-9\-]/', '', str_replace(' ', '-', strtolower($jemaat->nama)));
        $namaFile   = $prefix . '-' . $jenis . '-' . $namaBersih . '.pdf';

        return $pdf->stream($namaFile);
    }
}
