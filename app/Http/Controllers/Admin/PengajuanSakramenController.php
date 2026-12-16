<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VerifikasiSakramenRequest;
use App\Models\Jemaat;
use App\Models\PengajuanSakramen;
use App\Notifications\JemaatNotification;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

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

        $totalMenunggu  = PengajuanSakramen::where('status', 'Menunggu Verifikasi')->count();
        $totalDisetujui = PengajuanSakramen::where('status', 'Disetujui')->count();
        $totalDitolak   = PengajuanSakramen::where('status', 'Ditolak')->count();
        $jemaatAktifList = Jemaat::where('status_keanggotaan', 'Aktif')->orderBy('nama')->get(['id', 'nama', 'nik']);

        return view('admin.sakramen.index', compact(
            'pengajuanList',
            'jenisSakramen',
            'status',
            'totalMenunggu',
            'totalDisetujui',
            'totalDitolak',
            'jemaatAktifList'
        ));
    }

    public function show(PengajuanSakramen $pengajuanSakramen)
    {
        $pengajuanSakramen->load(['jemaat.sektor', 'verifikator', 'detailPernikahan', 'detailPemakaman']);

        $jemaatAktifList = Jemaat::where('status_keanggotaan', 'Aktif')->orderBy('nama')->get(['id', 'nama', 'nik']);
        return view('admin.sakramen.show', compact('pengajuanSakramen', 'jemaatAktifList'));
    }

    public function verifikasi(VerifikasiSakramenRequest $request, PengajuanSakramen $pengajuanSakramen)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $pengajuanSakramen) {
            $dokumenLampiran = is_array($pengajuanSakramen->dokumen_lampiran) ? $pengajuanSakramen->dokumen_lampiran : [];
            if ($pengajuanSakramen->jenis_sakramen === 'Pemakaman' && request()->hasFile('doc_surat_kematian')) {
                $oldPath = $dokumenLampiran['doc_surat_kematian']['path'] ?? null;
                if ($oldPath && Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
                $suratKematianPath = request()->file('doc_surat_kematian')->store("sakramen/lampiran/{$pengajuanSakramen->id_jemaat}", 'public');
                $dokumenLampiran['doc_surat_kematian'] = [
                    'label' => 'Surat Keterangan Kematian (Bukti - Unggahan Sekretaris)',
                    'path'  => $suratKematianPath,
                ];
            }

            $nomorSertifikat = $validated['nomor_sertifikat'] ?? null;
            if ($validated['status'] === 'Disetujui' && empty($nomorSertifikat)) {
                $kodeJenis = match ($pengajuanSakramen->jenis_sakramen) {
                    'Baptis'     => 'SB',
                    'Sidi'       => 'SS',
                    'Pernikahan' => 'SN',
                    'Pemakaman'  => 'SP',
                    default      => 'SK',
                };
                $urutan = PengajuanSakramen::whereYear('created_at', now()->year)
                    ->whereNotNull('nomor_sertifikat')
                    ->count() + 1;
                $nomorSertifikat = sprintf('%03d/%s/GKI-BTL/%s', $urutan, $kodeJenis, now()->format('Y'));
            }

            $pengajuanSakramen->update([
                'id_user'             => Auth::id(),
                'status'              => $validated['status'],
                'catatan_verifikasi'  => $validated['catatan_verifikasi'] ?? null,
                'tanggal_pelaksanaan' => $validated['tanggal_pelaksanaan'] ?? $pengajuanSakramen->tanggal_pelaksanaan,
                'tempat'              => $validated['tempat'] ?? $pengajuanSakramen->tempat,
                'nomor_sertifikat'    => $validated['status'] === 'Disetujui' ? $nomorSertifikat : null,
                'dokumen_lampiran'    => $dokumenLampiran,
            ]);

            // Jika disetujui, perbarui status keanggotaan sakramen jemaat terkait
            if ($validated['status'] === 'Disetujui') {
                $jemaat         = $pengajuanSakramen->jemaat;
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
                } elseif ($pengajuanSakramen->jenis_sakramen === 'Pemakaman' && !empty($validated['ubah_status_meninggal'])) {
                    $targetJemaat = null;
                    if (!empty($validated['jemaat_almarhum_id'])) {
                        $targetJemaat = Jemaat::find($validated['jemaat_almarhum_id']);
                    } else {
                        $nikAlmarhum = $pengajuanSakramen->detail_data['NIK Almarhum/ah'] ?? null;
                        if ($nikAlmarhum && $nikAlmarhum !== '-') {
                            $targetJemaat = Jemaat::where('nik', $nikAlmarhum)->first();
                        }
                        if (!$targetJemaat && $pengajuanSakramen->detailPemakaman) {
                            $targetJemaat = Jemaat::where('nama', $pengajuanSakramen->detailPemakaman->nama_almarhum)->first();
                        }
                    }

                    if ($targetJemaat) {
                        $updateData = ['status_keanggotaan' => 'Meninggal'];
                        if (!empty($targetJemaat->status_akun)) {
                            $updateData['status_akun'] = 'Non-Aktif';
                        }
                        $targetJemaat->update($updateData);
                    }
                }

                $uploadedPath = null;
                if (request()->hasFile('berkas_resmi')) {
                    if ($pengajuanSakramen->berkas_resmi && Storage::disk('public')->exists($pengajuanSakramen->berkas_resmi)) {
                        Storage::disk('public')->delete($pengajuanSakramen->berkas_resmi);
                    }
                    $fileResmi = request()->file('berkas_resmi');
                    $ext = strtolower($fileResmi->getClientOriginalExtension());
                    if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                        [$imgW, $imgH] = getimagesize($fileResmi->getRealPath());
                        $isLandscape = $imgW > $imgH;
                        $pageW = $isLandscape ? 285 : 198;
                        $pageH = $isLandscape ? 198 : 285;
                        $ratio = min($pageW / max($imgW, 1), $pageH / max($imgH, 1));
                        $finalW = round($imgW * $ratio, 2);
                        $finalH = round($imgH * $ratio, 2);
                        $orientation = $isLandscape ? 'landscape' : 'portrait';
                        $imgBase64 = 'data:image/' . ($ext === 'jpg' ? 'jpeg' : $ext) . ';base64,' . base64_encode(file_get_contents($fileResmi->getRealPath()));
                        $htmlWrap = '<!DOCTYPE html><html><head><style>@page{size:A4 ' . $orientation . ';margin:6mm;}body{margin:0;padding:0;text-align:center;}img{width:' . $finalW . 'mm;height:' . $finalH . 'mm;}</style></head><body><img src="' . $imgBase64 . '"></body></html>';
                        $pdfImg = Pdf::loadHTML($htmlWrap)->setPaper('a4', $orientation);
                        $uploadedPath = 'sakramen/sertifikat/sertifikat-' . strtolower($pengajuanSakramen->jenis_sakramen) . '-' . $pengajuanSakramen->id . '.pdf';
                        Storage::disk('public')->put($uploadedPath, $pdfImg->output());
                    } else {
                        $uploadedPath = $fileResmi->store('sakramen/sertifikat', 'public');
                    }
                    $pengajuanSakramen->update(['berkas_resmi' => $uploadedPath]);
                } else {
                    $this->generateSertifikat($pengajuanSakramen->fresh()->load(['jemaat.sektor', 'detailPernikahan', 'detailPemakaman']));
                    $uploadedPath = $pengajuanSakramen->fresh()->berkas_resmi;
                }

                if ($uploadedPath && $pengajuanSakramen->jenis_sakramen === 'Baptis') {
                    $jemaat->update(['berkas_baptis' => $uploadedPath]);
                } elseif ($uploadedPath && $pengajuanSakramen->jenis_sakramen === 'Sidi') {
                    $jemaat->update(['berkas_sidi' => $uploadedPath]);
                }
            }

            // ── Notifikasi ke jemaat (jika memiliki akun) ─────────────────────
            $jemaatUser    = $pengajuanSakramen->jemaat->user ?? null;
            $jenisSakramen = $pengajuanSakramen->jenis_sakramen;

            if ($jemaatUser) {
                $pesanJemaat = match ($validated['status']) {
                    'Disetujui' => 'Pengajuan ' . $jenisSakramen . ' Anda telah disetujui. Silakan periksa detail pengajuan untuk informasi jadwal pelaksanaan.',
                    'Ditolak'   => 'Pengajuan ' . $jenisSakramen . ' Anda belum dapat disetujui. Silakan periksa detail pengajuan untuk melihat catatan dari sekretaris.',
                    default     => 'Status pengajuan ' . $jenisSakramen . ' Anda telah diperbarui menjadi: ' . $validated['status'] . '.',
                };

                $ikonJemaat = match ($validated['status']) {
                    'Disetujui' => '✅',
                    'Ditolak'   => '❌',
                    default     => '📄',
                };

                $jemaatUser->notify(new JemaatNotification(
                    title:   'Pengajuan Sakramen ' . $jenisSakramen,
                    message: $pesanJemaat,
                    icon:    $ikonJemaat,
                    url:     route('jemaat.sakramen.index'),
                ));
            }
        });

        return redirect()->route('admin.pengajuan-sakramen.index')
            ->with('success', "Pengajuan sakramen berhasil diverifikasi dengan status '{$validated['status']}'.");
    }

    /**
     * Generate PDF sertifikat resmi dan simpan ke storage.
     */
    private function generateSertifikat(PengajuanSakramen $pengajuan): void
    {
        $logoPath = public_path('images/gkiLogo.png');

        $pdf = Pdf::loadView('admin.sakramen.sertifikat-pdf', compact('pengajuan', 'logoPath'))
            ->setPaper('a4', 'portrait')
            ->setOption('defaultFont', 'serif')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isRemoteEnabled', true);

        $filename = 'sertifikat-' . strtolower($pengajuan->jenis_sakramen) . '-' . $pengajuan->id . '.pdf';
        $path     = 'sakramen/sertifikat/' . $filename;

        Storage::disk('public')->put($path, $pdf->output());

        $pengajuan->update(['berkas_resmi' => $path]);
    }

    /**
     * Download sertifikat resmi (digunakan admin/sekretaris).
     */
    public function downloadSertifikat(PengajuanSakramen $pengajuanSakramen)
    {
        if (!$pengajuanSakramen->berkas_resmi || !Storage::disk('public')->exists($pengajuanSakramen->berkas_resmi)) {
            return back()->with('error', 'Berkas sertifikat belum tersedia.');
        }

        return Storage::disk('public')->download(
            $pengajuanSakramen->berkas_resmi,
            'sertifikat-' . str_replace(' ', '-', strtolower($pengajuanSakramen->jenis_sakramen)) . '.pdf'
        );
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

        // ── Nilai Analitik: Ringkasan per Jenis Sakramen ──
        $baseQuery = PengajuanSakramen::query();
        if ($dateStart) $baseQuery->whereDate('tanggal_pengajuan', '>=', $dateStart);
        if ($dateEnd)   $baseQuery->whereDate('tanggal_pengajuan', '<=', $dateEnd);

        $totalBaptis     = (clone $baseQuery)->where('jenis_sakramen', 'Baptis')->count();
        $totalSidi       = (clone $baseQuery)->where('jenis_sakramen', 'Sidi')->count();
        $totalPernikahan = (clone $baseQuery)->where('jenis_sakramen', 'Pernikahan')->count();
        $totalPemakaman  = (clone $baseQuery)->where('jenis_sakramen', 'Pemakaman')->count();
        $totalDisetujui  = (clone $baseQuery)->where('status', 'Disetujui')->count();
        $totalMenunggu   = (clone $baseQuery)->where('status', 'Menunggu Verifikasi')->count();
        $totalDitolak    = (clone $baseQuery)->where('status', 'Ditolak')->count();
        $totalSemua      = (clone $baseQuery)->count();

        return view('admin.laporan.sakramen', compact(
            'sakramen',
            'jenisSakramen',
            'status',
            'dateStart',
            'dateEnd',
            'totalBaptis',
            'totalSidi',
            'totalPernikahan',
            'totalPemakaman',
            'totalDisetujui',
            'totalMenunggu',
            'totalDitolak',
            'totalSemua'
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
