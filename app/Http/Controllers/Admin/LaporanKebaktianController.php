<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kebaktian;
use App\Services\LaporanKebaktianService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanKebaktianController extends Controller
{
    public function __construct(
        private readonly LaporanKebaktianService $laporanService
    ) {}

    /**
     * Render halaman laporan kebaktian (Livewire component).
     */
    public function index()
    {
        return view('admin.laporan.kebaktian');
    }

    /**
     * Export laporan kebaktian ke PDF sesuai filter aktif.
     */
    public function exportPdf(Request $request)
    {
        $dateStartRaw = $request->input('date_start', '');
        $dateEndRaw   = $request->input('date_end',   '');
        $sektor       = $request->input('sektor',     '');

        [$start, $end] = $this->laporanService->parseDates($dateStartRaw, $dateEndRaw);

        $periodeLabel = $this->laporanService->buildPeriodeLabel($start, $end);
        $sektorLabel  = $sektor ?: 'Semua Sektor';

        // Query data kebaktian dengan eager loading
        $query = Kebaktian::select([
                'id', 'tanggal_kebaktian', 'id_kategorial', 'tempat_kebaktian', 'id_sektor', 'deskripsi',
            ])
            ->with([
                'kategorial:id,nama_kategorial',
                'detail:id_kebaktian,total_jemaat,jumlah_pria,jumlah_wanita,jumlah_anak,persembahan',
                'sektor:id,nama_wilayah',
            ])
            ->orderBy('tanggal_kebaktian', 'asc');

        $this->laporanService->applyFilters($query, $start, $end, $sektor);

        $kebaktian = $query->get();

        // Hitung statistik
        $stats = $this->laporanService->getStatsForPdf($start, $end, $sektor);

        $logoPath = public_path('images/gkiLogo.png');

        $pdf = Pdf::loadView('admin.laporan.kebaktian-pdf', [
            'kebaktian'        => $kebaktian,
            'totalJemaat'      => $stats['total_jemaat'],
            'totalPria'        => $stats['total_pria'],
            'totalWanita'      => $stats['total_wanita'],
            'totalAnak'        => $stats['total_anak'],
            'totalPersembahan' => $stats['total_persembahan'],
            'periodeLabel'     => $periodeLabel,
            'sektorLabel'      => $sektorLabel,
            'logoPath'         => $logoPath,
        ])
            ->setPaper('a4', 'landscape')
            ->setOption('defaultFont', 'sans-serif')
            ->setOption('isHtml5ParserEnabled', true);

        $filename = 'laporan-kebaktian-' . now()->format('YmdHis') . '.pdf';

        return $pdf->stream($filename);
    }
}
