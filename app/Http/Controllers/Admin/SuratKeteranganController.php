<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VerifikasiSuratKeteranganRequest;
use App\Models\SuratKeterangan;
use App\Notifications\AdminNotification;
use App\Notifications\JemaatNotification;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SuratKeteranganController extends Controller
{
    public function index(Request $request)
    {
        $jenisSurat = $request->input('jenis_surat');
        $status     = $request->input('status');

        $query = SuratKeterangan::with(['jemaat.sektor', 'user'])
            ->orderBy('created_at', 'desc');

        if ($jenisSurat) {
            $query->where('jenis_surat', $jenisSurat);
        }
        if ($status) {
            $query->where('status', $status);
        }

        $suratList = $query->paginate(15)->withQueryString();

        $rekapStatus = SuratKeterangan::selectRaw("
            SUM(CASE WHEN status = 'Menunggu' THEN 1 ELSE 0 END) AS menunggu,
            SUM(CASE WHEN status = 'Disetujui' THEN 1 ELSE 0 END) AS disetujui,
            SUM(CASE WHEN status = 'Ditolak' THEN 1 ELSE 0 END) AS ditolak
        ")->first();
        $totalMenunggu  = (int) ($rekapStatus->menunggu ?? 0);
        $totalDisetujui = (int) ($rekapStatus->disetujui ?? 0);
        $totalDitolak   = (int) ($rekapStatus->ditolak ?? 0);

        return view('admin.surat-keterangan.index', compact(
            'suratList',
            'jenisSurat',
            'status',
            'totalMenunggu',
            'totalDisetujui',
            'totalDitolak'
        ));
    }

    public function show(SuratKeterangan $suratKeterangan)
    {
        $suratKeterangan->load(['jemaat.sektor', 'user']);

        return view('admin.surat-keterangan.show', compact('suratKeterangan'));
    }

    public function verifikasi(VerifikasiSuratKeteranganRequest $request, SuratKeterangan $suratKeterangan)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $suratKeterangan) {
            if ($validated['status'] === 'Ditolak' && $suratKeterangan->berkas_surat && Storage::disk('public')->exists($suratKeterangan->berkas_surat)) {
                Storage::disk('public')->delete($suratKeterangan->berkas_surat);
            }

            $suratKeterangan->update([
                'id_user'             => Auth::id(),
                'status'              => $validated['status'],
                'catatan_verifikasi'  => $validated['catatan_verifikasi'] ?? null,
                'nomor_surat'         => $validated['status'] === 'Disetujui' ? ($validated['nomor_surat'] ?? null) : null,
                'tanggal_terbit'      => $validated['status'] === 'Disetujui' ? ($validated['tanggal_terbit'] ?? now()->toDateString()) : null,
                'berkas_surat'        => $validated['status'] === 'Disetujui' ? $suratKeterangan->berkas_surat : null,
            ]);

            // Jika Atestasi Keluar disetujui → nonaktifkan jemaat
            if ($validated['status'] === 'Disetujui' && $suratKeterangan->jenis_surat === 'Atestasi Keluar') {
                $suratKeterangan->jemaat->update([
                    'status_keanggotaan' => 'Non-Aktif',
                ]);
            }

            // Generate PDF surat jika disetujui
            if ($validated['status'] === 'Disetujui' && !empty($validated['nomor_surat'])) {
                $this->generateSuratPdf($suratKeterangan->fresh()->load(['jemaat.sektor', 'user']));
            }
        });

        // Notifikasi ke sekretaris (log aktivitas admin)
        Auth::user()->notify(new AdminNotification(
            title:   'Surat Keterangan Diverifikasi',
            message: 'Surat ' . $suratKeterangan->jenis_surat . ' untuk ' . $suratKeterangan->jemaat->nama . ' telah ' . strtolower($validated['status']) . '.',
            icon:    '📋',
            url:     route('admin.surat-keterangan.index'),
        ));

        // Notifikasi ke jemaat yang bersangkutan (jika memiliki akun)
        $jemaatUser = $suratKeterangan->jemaat->user ?? null;
        if ($jemaatUser) {
            $pesanJemaat = match ($validated['status']) {
                'Disetujui' => 'Permohonan surat ' . $suratKeterangan->jenis_surat . ' Anda telah disetujui. Surat dapat diambil atau diunduh sesuai ketentuan gereja.',
                'Ditolak'   => 'Permohonan surat ' . $suratKeterangan->jenis_surat . ' Anda belum dapat disetujui. Silakan periksa detail permohonan untuk melihat alasannya.',
                default     => 'Status permohonan surat ' . $suratKeterangan->jenis_surat . ' Anda telah diperbarui menjadi: ' . $validated['status'] . '.',
            };

            $ikonJemaat = match ($validated['status']) {
                'Disetujui' => '✅',
                'Ditolak'   => '❌',
                default     => '📋',
            };

            $jemaatUser->notify(new JemaatNotification(
                title:   'Permohonan Surat ' . $suratKeterangan->jenis_surat,
                message: $pesanJemaat,
                icon:    $ikonJemaat,
                url:     route('jemaat.surat-keterangan.index'),
            ));
        }

        return redirect()->route('admin.surat-keterangan.index')
            ->with('success', "Surat keterangan berhasil diverifikasi dengan status '{$validated['status']}'.");
    }

    /**
     * Generate PDF surat keterangan dan simpan ke storage.
     */
    private function generateSuratPdf(SuratKeterangan $surat): void
    {
        $logoPath = public_path('images/gkiLogo.png');

        $pdf = Pdf::loadView('admin.surat-keterangan.surat-pdf', compact('surat', 'logoPath'))
            ->setPaper('a4', 'portrait')
            ->setOption('defaultFont', 'serif')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isRemoteEnabled', true);

        $filename = 'surat-' . strtolower(str_replace(' ', '-', $surat->jenis_surat)) . '-' . $surat->id . '.pdf';
        $path     = 'surat-keterangan/' . $filename;

        Storage::disk('public')->put($path, $pdf->output());

        $surat->update(['berkas_surat' => $path]);
    }

    /**
     * Download surat PDF.
     */
    public function download(SuratKeterangan $suratKeterangan)
    {
        if (!$suratKeterangan->berkas_surat || !Storage::disk('public')->exists($suratKeterangan->berkas_surat)) {
            return back()->with('error', 'Berkas surat belum tersedia.');
        }

        return Storage::disk('public')->download(
            $suratKeterangan->berkas_surat,
            'surat-' . str_replace(' ', '-', strtolower($suratKeterangan->jenis_surat)) . '.pdf'
        );
    }

    public function destroy(SuratKeterangan $suratKeterangan)
    {
        if ($suratKeterangan->berkas_surat && Storage::disk('public')->exists($suratKeterangan->berkas_surat)) {
            Storage::disk('public')->delete($suratKeterangan->berkas_surat);
        }

        $suratKeterangan->delete();

        return redirect()->route('admin.surat-keterangan.index')
            ->with('success', 'Data surat keterangan berhasil dihapus.');
    }
}
