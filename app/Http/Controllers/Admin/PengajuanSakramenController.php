<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VerifikasiSakramenRequest;
use App\Models\PengajuanSakramen;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PengajuanSakramenController extends Controller
{
    public function index(Request $request)
    {
        $jenisSakramen = $request->input('jenis_sakramen');
        $status        = $request->input('status');

        $query = PengajuanSakramen::with(['jemaat.sektor', 'verifikator', 'detailPernikahan', 'detailPemakaman'])
            ->orderBy('created_at', 'desc');

        if ($jenisSakramen) {
            $query->where('jenis_sakramen', $jenisSakramen);
        }
        if ($status) {
            $query->where('status', $status);
        }

        $pengajuanList = $query->paginate(15)->withQueryString();

        // Ringkasan status
        $totalMenunggu = PengajuanSakramen::where('status', 'Menunggu Verifikasi')->count();
        $totalDisetujui = PengajuanSakramen::where('status', 'Disetujui')->count();
        $totalDitolak = PengajuanSakramen::where('status', 'Ditolak')->count();

        return view('admin.sakramen.index', compact(
            'pengajuanList',
            'jenisSakramen',
            'status',
            'totalMenunggu',
            'totalDisetujui',
            'totalDitolak'
        ));
    }

    public function show(PengajuanSakramen $pengajuanSakramen)
    {
        $pengajuanSakramen->load(['jemaat.sektor', 'verifikator', 'detailPernikahan', 'detailPemakaman']);

        return view('admin.sakramen.show', compact('pengajuanSakramen'));
    }

    public function verifikasi(VerifikasiSakramenRequest $request, PengajuanSakramen $pengajuanSakramen)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $pengajuanSakramen) {
            $pengajuanSakramen->update([
                'id_user'             => Auth::id(),
                'status'              => $validated['status'],
                'catatan_verifikasi'  => $validated['catatan_verifikasi'] ?? null,
                'tanggal_pelaksanaan' => $validated['tanggal_pelaksanaan'] ?? $pengajuanSakramen->tanggal_pelaksanaan,
                'tempat'              => $validated['tempat'] ?? $pengajuanSakramen->tempat,
            ]);

            // Jika disetujui, perbarui status keanggotaan sakramen jemaat terkait
            if ($validated['status'] === 'Disetujui') {
                $jemaat = $pengajuanSakramen->jemaat;
                $tglPelaksanaan = $validated['tanggal_pelaksanaan'] ?? $pengajuanSakramen->tanggal_pelaksanaan ?? now()->toDateString();

                if ($pengajuanSakramen->jenis_sakramen === 'Baptis') {
                    $jemaat->update([
                        'status_baptis'  => true,
                        'tanggal_baptis' => $tglPelaksanaan,
                    ]);
                } elseif ($pengajuanSakramen->jenis_sakramen === 'Sidi') {
                    $jemaat->update([
                        'status_sidi'  => true,
                        'tanggal_sidi' => $tglPelaksanaan,
                    ]);
                }
            }
        });

        return redirect()->route('admin.pengajuan-sakramen.show', $pengajuanSakramen)
            ->with('success', "Pengajuan sakramen berhasil diverifikasi dengan status '{$validated['status']}'.");
    }

    /**
     * Laporan rekapitulasi sakramen gereja.
     */
    public function laporan(Request $request)
    {
        $jenisSakramen = $request->input('jenis_sakramen');
        $status        = $request->input('status');
        $dateStart     = $request->input('date_start');
        $dateEnd       = $request->input('date_end');

        $query = PengajuanSakramen::with(['jemaat.sektor', 'verifikator', 'detailPernikahan', 'detailPemakaman'])
            ->orderBy('tanggal_pengajuan', 'desc');

        if ($jenisSakramen) {
            $query->where('jenis_sakramen', $jenisSakramen);
        }
        if ($status) {
            $query->where('status', $status);
        }
        if ($dateStart) {
            $query->whereDate('tanggal_pengajuan', '>=', $dateStart);
        }
        if ($dateEnd) {
            $query->whereDate('tanggal_pengajuan', '<=', $dateEnd);
        }

        $sakramen = $query->get();

        return view('admin.laporan.sakramen', compact(
            'sakramen',
            'jenisSakramen',
            'status',
            'dateStart',
            'dateEnd'
        ));
    }

    /**
     * Ekspor laporan sakramen ke format PDF.
     */
    public function exportPdf(Request $request)
    {
        $jenisSakramen = $request->input('jenis_sakramen');
        $status        = $request->input('status');
        $dateStart     = $request->input('date_start');
        $dateEnd       = $request->input('date_end');

        $query = PengajuanSakramen::with(['jemaat.sektor', 'verifikator', 'detailPernikahan', 'detailPemakaman'])
            ->orderBy('tanggal_pengajuan', 'asc');

        if ($jenisSakramen) {
            $query->where('jenis_sakramen', $jenisSakramen);
        }
        if ($status) {
            $query->where('status', $status);
        }
        if ($dateStart) {
            $query->whereDate('tanggal_pengajuan', '>=', $dateStart);
        }
        if ($dateEnd) {
            $query->whereDate('tanggal_pengajuan', '<=', $dateEnd);
        }

        $sakramen = $query->get();

        $periodeLabel = ($dateStart && $dateEnd)
            ? Carbon::parse($dateStart)->format('d/m/Y') . ' - ' . Carbon::parse($dateEnd)->format('d/m/Y')
            : 'Seluruh Periode';

        $logoPath = public_path('images/gkiLogo.png');

        $pdf = Pdf::loadView('admin.laporan.sakramen-pdf', compact(
            'sakramen',
            'jenisSakramen',
            'status',
            'periodeLabel',
            'logoPath'
        ))
            ->setPaper('a4', 'landscape')
            ->setOption('defaultFont', 'sans-serif')
            ->setOption('isHtml5ParserEnabled', true);

        $filename = 'laporan-sakramen-' . now()->format('YmdHis') . '.pdf';

        return $pdf->stream($filename);
    }
}
