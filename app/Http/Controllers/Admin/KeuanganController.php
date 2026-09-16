<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreKeuanganRequest;
use App\Http\Requests\Admin\UpdateKeuanganRequest;
use App\Models\KategoriKeuangan;
use App\Models\Keuangan;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class KeuanganController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));
        $jenis = $request->input('jenis');
        $kategoriId = $request->input('id_kategori');

        $query = Keuangan::with(['user', 'kategoriKeuangan'])
            ->orderBy('tanggal_transaksi', 'desc')
            ->orderBy('id', 'desc');

        if ($bulan) {
            $query->whereMonth('tanggal_transaksi', $bulan);
        }
        if ($tahun) {
            $query->whereYear('tanggal_transaksi', $tahun);
        }
        if ($jenis) {
            $query->where('jenis_transaksi', $jenis);
        }
        if ($kategoriId) {
            $query->where('id_kategori_keuangan', $kategoriId);
        }

        $transaksi = $query->paginate(15)->withQueryString();

        // Hitung total ringkasan untuk filter periode aktif
        $summaryQuery = Keuangan::query();
        if ($bulan) {
            $summaryQuery->whereMonth('tanggal_transaksi', $bulan);
        }
        if ($tahun) {
            $summaryQuery->whereYear('tanggal_transaksi', $tahun);
        }

        $totalPemasukan = (clone $summaryQuery)->where('jenis_transaksi', 'Pemasukan')->sum('jumlah');
        $totalPengeluaran = (clone $summaryQuery)->where('jenis_transaksi', 'Pengeluaran')->sum('jumlah');
        $saldo = $totalPemasukan - $totalPengeluaran;

        $kategoriList = KategoriKeuangan::orderBy('nama_kategori')->get();
        $tahunList = Keuangan::selectRaw('YEAR(tanggal_transaksi) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();

        if (!in_array(date('Y'), $tahunList)) {
            array_unshift($tahunList, date('Y'));
        }

        return view('admin.keuangan.index', compact(
            'transaksi',
            'totalPemasukan',
            'totalPengeluaran',
            'saldo',
            'kategoriList',
            'tahunList',
            'bulan',
            'tahun',
            'jenis',
            'kategoriId'
        ));
    }

    public function store(StoreKeuanganRequest $request)
    {
        $data = $request->validated();
        $data['id_user'] = Auth::id();

        if ($request->hasFile('bukti_transaksi')) {
            $data['bukti_transaksi'] = $request->file('bukti_transaksi')->store('keuangan', 'public');
        }

        Keuangan::create($data);

        return redirect()->route('admin.keuangan.index')
            ->with('success', 'Transaksi keuangan berhasil dicatat.');
    }

    public function update(UpdateKeuanganRequest $request, Keuangan $keuangan)
    {
        $data = $request->validated();

        if ($request->hasFile('bukti_transaksi')) {
            if ($keuangan->bukti_transaksi && Storage::disk('public')->exists($keuangan->bukti_transaksi)) {
                Storage::disk('public')->delete($keuangan->bukti_transaksi);
            }
            $data['bukti_transaksi'] = $request->file('bukti_transaksi')->store('keuangan', 'public');
        }

        $keuangan->update($data);

        return redirect()->route('admin.keuangan.index')
            ->with('success', 'Transaksi keuangan berhasil diperbarui.');
    }

    public function destroy(Keuangan $keuangan)
    {
        if ($keuangan->bukti_transaksi && Storage::disk('public')->exists($keuangan->bukti_transaksi)) {
            Storage::disk('public')->delete($keuangan->bukti_transaksi);
        }

        $keuangan->delete();

        return redirect()->route('admin.keuangan.index')
            ->with('success', 'Transaksi keuangan berhasil dihapus.');
    }

    /**
     * Halaman laporan rekapitulasi keuangan.
     */
    public function laporan(Request $request)
    {
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));

        $query = Keuangan::with('kategoriKeuangan')
            ->whereMonth('tanggal_transaksi', $bulan)
            ->whereYear('tanggal_transaksi', $tahun);

        $transaksi = (clone $query)->orderBy('tanggal_transaksi', 'asc')->get();

        $totalPemasukan = (clone $query)->where('jenis_transaksi', 'Pemasukan')->sum('jumlah');
        $totalPengeluaran = (clone $query)->where('jenis_transaksi', 'Pengeluaran')->sum('jumlah');
        $saldo = $totalPemasukan - $totalPengeluaran;

        $breakdownKategori = (clone $query)
            ->selectRaw('id_kategori_keuangan, jenis_transaksi, SUM(jumlah) as total')
            ->groupBy('id_kategori_keuangan', 'jenis_transaksi')
            ->with('kategoriKeuangan')
            ->get();

        $tahunList = Keuangan::selectRaw('YEAR(tanggal_transaksi) as year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();

        if (!in_array(date('Y'), $tahunList)) {
            array_unshift($tahunList, date('Y'));
        }

        return view('admin.laporan.keuangan', compact(
            'transaksi',
            'totalPemasukan',
            'totalPengeluaran',
            'saldo',
            'breakdownKategori',
            'bulan',
            'tahun',
            'tahunList'
        ));
    }

    /**
     * Ekspor laporan keuangan ke format PDF.
     */
    public function exportPdf(Request $request)
    {
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));

        $query = Keuangan::with('kategoriKeuangan')
            ->whereMonth('tanggal_transaksi', $bulan)
            ->whereYear('tanggal_transaksi', $tahun);

        $transaksi = (clone $query)->orderBy('tanggal_transaksi', 'asc')->get();

        $totalPemasukan = (clone $query)->where('jenis_transaksi', 'Pemasukan')->sum('jumlah');
        $totalPengeluaran = (clone $query)->where('jenis_transaksi', 'Pengeluaran')->sum('jumlah');
        $saldo = $totalPemasukan - $totalPengeluaran;

        $breakdownKategori = (clone $query)
            ->selectRaw('id_kategori_keuangan, jenis_transaksi, SUM(jumlah) as total')
            ->groupBy('id_kategori_keuangan', 'jenis_transaksi')
            ->with('kategoriKeuangan')
            ->get();

        $namaBulan = Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F');
        $periodeLabel = "Periode {$namaBulan} {$tahun}";
        $logoPath = public_path('images/gkiLogo.png');

        $pdf = Pdf::loadView('admin.laporan.keuangan-pdf', compact(
            'transaksi',
            'totalPemasukan',
            'totalPengeluaran',
            'saldo',
            'breakdownKategori',
            'periodeLabel',
            'logoPath'
        ))
            ->setPaper('a4', 'portrait')
            ->setOption('defaultFont', 'sans-serif')
            ->setOption('isHtml5ParserEnabled', true);

        $filename = "laporan-keuangan-{$tahun}-{$bulan}.pdf";

        return $pdf->stream($filename);
    }
}
