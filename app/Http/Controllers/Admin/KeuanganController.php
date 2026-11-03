<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreKeuanganRequest;
use App\Http\Requests\Admin\UpdateKeuanganRequest;
use App\Models\KategoriKeuangan;
use App\Models\Kebaktian;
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
        $bulan        = $request->input('bulan', date('m'));
        $tahun        = $request->input('tahun', date('Y'));
        $tglMulai     = $request->input('tgl_mulai');
        $tglSelesai   = $request->input('tgl_selesai');
        $jenis        = $request->input('jenis');
        $kategoriId   = $request->input('id_kategori');
        $kebaktianId  = $request->input('id_kebaktian');
        $search       = $request->input('q');

        $query = Keuangan::with(['user', 'kategoriKeuangan', 'kebaktian.sektor'])
            ->orderBy('tanggal_transaksi', 'desc')
            ->orderBy('id', 'desc');

        // Filter rentang tanggal atau bulan/tahun
        if ($tglMulai && $tglSelesai) {
            $query->whereBetween('tanggal_transaksi', [$tglMulai, $tglSelesai]);
        } else {
            if ($bulan) {
                $query->whereMonth('tanggal_transaksi', $bulan);
            }
            if ($tahun) {
                $query->whereYear('tanggal_transaksi', $tahun);
            }
        }

        if ($jenis) {
            $query->where('jenis_transaksi', $jenis);
        }
        if ($kategoriId) {
            $query->where('id_kategori_keuangan', $kategoriId);
        }
        if ($kebaktianId) {
            $query->where('id_kebaktian', $kebaktianId);
        }
        if ($search) {
            $query->where('keterangan', 'like', "%{$search}%");
        }

        // Summary query berdasarkan filter aktif yang sama
        $summaryQuery = clone $query;
        $totalPemasukan   = (clone $summaryQuery)->where('jenis_transaksi', 'Pemasukan')->sum('jumlah');
        $totalPengeluaran = (clone $summaryQuery)->where('jenis_transaksi', 'Pengeluaran')->sum('jumlah');
        $saldo            = $totalPemasukan - $totalPengeluaran;

        $transaksi = $query->paginate(15)->withQueryString();

        $kategoriList  = KategoriKeuangan::orderBy('nama_kategori')->get();
        // Dropdown kebaktian berstatus selesai (FR-04)
        $kebaktianList = Kebaktian::selesai()
            ->with('sektor')
            ->orderBy('tanggal_kebaktian', 'desc')
            ->get();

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
            'kebaktianList',
            'tahunList',
            'bulan',
            'tahun',
            'tglMulai',
            'tglSelesai',
            'jenis',
            'kategoriId',
            'kebaktianId',
            'search'
        ));
    }

    public function store(StoreKeuanganRequest $request)
    {
        $data = $request->validated();
        $data['id_user'] = Auth::id();

        // Ambil jenis dari kategori untuk integritas data (PRD Aturan Bisnis 1)
        $kategori = KategoriKeuangan::findOrFail($data['id_kategori_keuangan']);
        $data['jenis_transaksi'] = $kategori->jenis;

        // Kosongkan id_kebaktian jika kategori bukan kategori persembahan
        if (!$kategori->is_persembahan) {
            $data['id_kebaktian'] = null;
        }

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

        $kategori = KategoriKeuangan::findOrFail($data['id_kategori_keuangan']);
        $data['jenis_transaksi'] = $kategori->jenis;

        if (!$kategori->is_persembahan) {
            $data['id_kebaktian'] = null;
        }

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
     * Halaman laporan rekapitulasi keuangan & laporan persembahan per kebaktian.
     */
    public function laporan(Request $request)
    {
        $tab        = $request->input('tab', 'transaksi');
        $bulan      = $request->input('bulan', date('m'));
        $tahun      = $request->input('tahun', date('Y'));
        $jenis      = $request->input('jenis');
        $kategoriId = $request->input('id_kategori');

        // Query dasar berdasarkan periode
        $periodeQuery = Keuangan::with(['kategoriKeuangan', 'kebaktian'])
            ->whereMonth('tanggal_transaksi', $bulan)
            ->whereYear('tanggal_transaksi', $tahun);

        $tabelQuery = clone $periodeQuery;
        if ($jenis) {
            $tabelQuery->where('jenis_transaksi', $jenis);
        }
        if ($kategoriId) {
            $tabelQuery->where('id_kategori_keuangan', $kategoriId);
        }

        $transaksi = (clone $tabelQuery)->orderBy('tanggal_transaksi', 'asc')->get();

        // Kartu ringkasan selalu dihitung dari seluruh periode
        $totalPemasukan   = (clone $periodeQuery)->where('jenis_transaksi', 'Pemasukan')->sum('jumlah');
        $totalPengeluaran = (clone $periodeQuery)->where('jenis_transaksi', 'Pengeluaran')->sum('jumlah');
        $saldo            = $totalPemasukan - $totalPengeluaran;

        // Data laporan persembahan per kebaktian (FR-21)
        $laporanKebaktian = Kebaktian::with(['sektor', 'kategorial', 'keuangan'])
            ->withSum('keuangan as total_persembahan_keuangan', 'jumlah')
            ->whereMonth('tanggal_kebaktian', $bulan)
            ->whereYear('tanggal_kebaktian', $tahun)
            ->orderBy('tanggal_kebaktian', 'asc')
            ->get();

        $kategoriList = KategoriKeuangan::orderBy('nama_kategori')->get();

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
            'laporanKebaktian',
            'totalPemasukan',
            'totalPengeluaran',
            'saldo',
            'kategoriList',
            'bulan',
            'tahun',
            'tahunList',
            'jenis',
            'kategoriId',
            'tab'
        ));
    }

    /**
     * Ekspor laporan keuangan ke format PDF.
     */
    public function exportPdf(Request $request)
    {
        $tab        = $request->input('tab', 'transaksi');
        $bulan      = $request->input('bulan', date('m'));
        $tahun      = $request->input('tahun', date('Y'));
        $jenis      = $request->input('jenis');
        $kategoriId = $request->input('id_kategori');

        $periodeQuery = Keuangan::with(['kategoriKeuangan', 'kebaktian'])
            ->whereMonth('tanggal_transaksi', $bulan)
            ->whereYear('tanggal_transaksi', $tahun);

        $tabelQuery = clone $periodeQuery;
        if ($jenis) {
            $tabelQuery->where('jenis_transaksi', $jenis);
        }
        if ($kategoriId) {
            $tabelQuery->where('id_kategori_keuangan', $kategoriId);
        }

        $transaksi        = (clone $tabelQuery)->orderBy('tanggal_transaksi', 'asc')->get();
        $totalPemasukan   = (clone $periodeQuery)->where('jenis_transaksi', 'Pemasukan')->sum('jumlah');
        $totalPengeluaran = (clone $periodeQuery)->where('jenis_transaksi', 'Pengeluaran')->sum('jumlah');
        $saldo            = $totalPemasukan - $totalPengeluaran;

        $laporanKebaktian = Kebaktian::with(['sektor', 'kategorial', 'keuangan'])
            ->withSum('keuangan as total_persembahan_keuangan', 'jumlah')
            ->whereMonth('tanggal_kebaktian', $bulan)
            ->whereYear('tanggal_kebaktian', $tahun)
            ->orderBy('tanggal_kebaktian', 'asc')
            ->get();

        $namaBulan    = Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F');
        $jenisLabel   = $jenis ? " — {$jenis}" : '';
        $periodeLabel = "Periode {$namaBulan} {$tahun}{$jenisLabel}";
        $logoPath     = public_path('images/gkiLogo.png');

        $view = ($tab === 'persembahan') ? 'admin.laporan.persembahan-kebaktian-pdf' : 'admin.laporan.keuangan-pdf';

        $pdf = Pdf::loadView($view, compact(
            'transaksi',
            'laporanKebaktian',
            'totalPemasukan',
            'totalPengeluaran',
            'saldo',
            'periodeLabel',
            'logoPath',
            'jenis',
            'namaBulan',
            'tahun'
        ))
            ->setPaper('a4', ($tab === 'persembahan') ? 'landscape' : 'portrait')
            ->setOption('defaultFont', 'sans-serif')
            ->setOption('isHtml5ParserEnabled', true);

        $suffix   = ($tab === 'persembahan') ? '-persembahan' : (($jenis ? "-{$jenis}" : '') . ($kategoriId ? "-kat{$kategoriId}" : ''));
        $filename = "laporan-keuangan-{$tahun}-{$bulan}{$suffix}.pdf";

        return $pdf->stream($filename);
    }
}
