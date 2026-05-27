<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kebaktian;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanKebaktianController extends Controller
{
    /**
     * Render halaman laporan kebaktian (Livewire component).
     */
    public function index()
    {
        return view('admin.laporan.kebaktian');
    }

    /**
     * Export laporan kebaktian ke PDF sesuai filter aktif.
     * Menerima parameter:
     *   date_start : Y-m-d format (opsional)
     *   date_end   : Y-m-d format (opsional)
     *   sektor     : nama sektor spesifik (opsional, kosong = semua sektor)
     */
    public function exportPdf(Request $request)
    {
        $dateStartRaw = $request->input('date_start', '');
        $dateEndRaw   = $request->input('date_end',   '');
        $sektor       = $request->input('sektor', '');

        // Parse tanggal
        $start = $end = null;
        try {
            if ($dateStartRaw) $start = Carbon::createFromFormat('Y-m-d', $dateStartRaw)->startOfDay();
        } catch (\Exception $e) {}

        try {
            if ($dateEndRaw) $end = Carbon::createFromFormat('Y-m-d', $dateEndRaw)->endOfDay();
        } catch (\Exception $e) {}

        // Label sektor untuk tampilan PDF
        $sektorLabel = $sektor ?: 'Semua Sektor';

        // Label periode untuk tampilan PDF
        $periodeLabel = $this->buildPeriodeLabel($start, $end, $dateStartRaw, $dateEndRaw);

        // ── Query data kebaktian dengan eager loading ──
        $query = Kebaktian::select([
                'id', 'tanggal_kebaktian', 'id_kategorial', 'tempat_kebaktian', 'sektor', 'deskripsi',
            ])
            ->with([
                'kategorial:id,nama_kategorial',
                'detail:id_kebaktian,total_jemaat,jumlah_pria,jumlah_wanita,jumlah_anak,persembahan',
            ])
            ->orderBy('tanggal_kebaktian', 'asc');

        // Terapkan filter tanggal
        if ($start && $end) {
            $query->whereBetween('tanggal_kebaktian', [$start, $end]);
        } elseif ($start) {
            $query->where('tanggal_kebaktian', '>=', $start);
        } elseif ($end) {
            $query->where('tanggal_kebaktian', '<=', $end);
        }

        // Terapkan filter sektor
        if ($sektor) {
            $query->where('sektor', $sektor);
        }

        $kebaktian = $query->get();

        // ── Hitung total dengan single aggregate ──
        $statsQuery = DB::table('kebaktian')
            ->leftJoin('kebaktian_detail', 'kebaktian.id', '=', 'kebaktian_detail.id_kebaktian');

        if ($start && $end) {
            $statsQuery->whereBetween('kebaktian.tanggal_kebaktian', [$start, $end]);
        } elseif ($start) {
            $statsQuery->where('kebaktian.tanggal_kebaktian', '>=', $start);
        } elseif ($end) {
            $statsQuery->where('kebaktian.tanggal_kebaktian', '<=', $end);
        }

        if ($sektor) {
            $statsQuery->where('kebaktian.sektor', $sektor);
        }

        $statsRow = $statsQuery->selectRaw('
            COALESCE(SUM(kebaktian_detail.total_jemaat), 0) AS total_jemaat,
            COALESCE(SUM(kebaktian_detail.jumlah_pria),  0) AS total_pria,
            COALESCE(SUM(kebaktian_detail.jumlah_wanita), 0) AS total_wanita,
            COALESCE(SUM(kebaktian_detail.jumlah_anak),  0) AS total_anak,
            COALESCE(SUM(kebaktian_detail.persembahan),  0) AS total_persembahan
        ')->first();

        $totalJemaat      = (int)   ($statsRow->total_jemaat      ?? 0);
        $totalPria        = (int)   ($statsRow->total_pria        ?? 0);
        $totalWanita      = (int)   ($statsRow->total_wanita      ?? 0);
        $totalAnak        = (int)   ($statsRow->total_anak        ?? 0);
        $totalPersembahan = (float) ($statsRow->total_persembahan ?? 0);

        $logoPath = public_path('images/gkiLogo.png');

        $pdf = Pdf::loadView('admin.laporan.kebaktian-pdf', compact(
            'kebaktian',
            'totalJemaat',
            'totalPria',
            'totalWanita',
            'totalAnak',
            'totalPersembahan',
            'periodeLabel',
            'sektorLabel',
            'logoPath',
        ))
            ->setPaper('a4', 'landscape')
            ->setOption('defaultFont', 'sans-serif')
            ->setOption('isHtml5ParserEnabled', true);

        $filename = 'laporan-kebaktian-' . now()->format('YmdHis') . '.pdf';

        return $pdf->stream($filename);
    }

    // ──────────────────────────────────────────────────────────────
    // PRIVATE HELPERS
    // ──────────────────────────────────────────────────────────────

    private function buildPeriodeLabel(?Carbon $start, ?Carbon $end, string $startRaw, string $endRaw): string
    {
        if (!$start && !$end) {
            return 'Semua Periode';
        }

        $fmt = fn (Carbon $d) => $d->locale('id')->translatedFormat('d F Y');

        if ($start && $end) {
            return $fmt($start) . ' s/d ' . $fmt($end);
        }

        if ($start) {
            return 'Mulai ' . $fmt($start);
        }

        return 'Sampai ' . $fmt($end);
    }
}
