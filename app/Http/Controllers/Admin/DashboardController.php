<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inventaris;
use App\Models\Jemaat;
use App\Models\Kategorial;
use App\Models\Kebaktian;
use App\Models\Kegiatan;
use App\Models\Keuangan;
use App\Models\Konten;
use App\Models\PendaftaranKegiatan;
use App\Models\PengajuanSakramen;
use App\Models\SuratKeterangan;
use App\Models\Phmj;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index()
    {
        $user     = Auth::user();
        $userRole = $user->role->nama_role ?? 'Jemaat';

        [$statistik, $kontenTerbaru, $kebaktianTerdekat, $transaksiTerbaru] = Cache::remember('admin_dashboard_summary', 60, function () {
            $kasAgg = Keuangan::selectRaw("
                COALESCE(SUM(CASE WHEN jenis_transaksi = 'Pemasukan' THEN jumlah ELSE 0 END), 0) AS total_pemasukan,
                COALESCE(SUM(CASE WHEN jenis_transaksi = 'Pengeluaran' THEN jumlah ELSE 0 END), 0) AS total_pengeluaran
            ")->first();

            $totalPemasukan   = (float) ($kasAgg->total_pemasukan ?? 0);
            $totalPengeluaran = (float) ($kasAgg->total_pengeluaran ?? 0);

            $stats = [
                'total_users'         => User::count(),
                'total_konten'        => Konten::count(),
                'total_kebaktian'     => Kebaktian::count(),
                'total_phmj'          => Phmj::count(),
                'total_kategorial'    => Kategorial::count(),
                'total_jemaat'        => Jemaat::count(),
                'total_inventaris'    => Inventaris::sum('jumlah'),
                'total_sakramen'      => PengajuanSakramen::where('status', 'Menunggu Verifikasi')->count(),
                'total_surat_pending' => SuratKeterangan::where('status', 'Menunggu')->count(),
                'total_kegiatan'      => Kegiatan::where('status', 'Dibuka')->count(),
                'total_pemasukan'     => $totalPemasukan,
                'total_pengeluaran'   => $totalPengeluaran,
                'saldo_kas'           => $totalPemasukan - $totalPengeluaran,
            ];

            $konten = Konten::with('user:id,nama')
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();

            $kebaktian = Kebaktian::with(['kategorial:id,nama_kategorial', 'user:id,nama', 'sektor:id,nama_wilayah'])
                ->orderBy('tanggal_kebaktian', 'desc')
                ->take(5)
                ->get();

            $transaksi = Keuangan::with(['kategoriKeuangan:id,nama_kategori', 'user:id,nama'])
                ->orderBy('tanggal_transaksi', 'desc')
                ->take(5)
                ->get();

            return [$stats, $konten, $kebaktian, $transaksi];
        });

        if ($userRole === 'Jemaat') {
            $jemaat = $user->jemaat;
            $statistik['jemaat_sakramen'] = $jemaat ? PengajuanSakramen::where('id_jemaat', $jemaat->id)->count() : 0;
            $statistik['jemaat_surat']    = $jemaat ? SuratKeterangan::where('id_jemaat', $jemaat->id)->count() : 0;
            $statistik['jemaat_kegiatan'] = $jemaat ? PendaftaranKegiatan::where('id_jemaat', $jemaat->id)->count() : 0;
        }

        return view('admin.dashboard', compact(
            'statistik',
            'kontenTerbaru',
            'kebaktianTerdekat',
            'transaksiTerbaru',
            'userRole'
        ));
    }
}