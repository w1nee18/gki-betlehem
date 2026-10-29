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
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman utama Dashboard Panel sesuai role pengguna.
     */
    public function index()
    {
        $user     = Auth::user();
        $userRole = $user->role->nama_role ?? 'Jemaat';

        $totalPemasukan   = Keuangan::where('jenis_transaksi', 'Pemasukan')->sum('jumlah');
        $totalPengeluaran = Keuangan::where('jenis_transaksi', 'Pengeluaran')->sum('jumlah');

        $statistik = [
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

        if ($userRole === 'Jemaat') {
            $jemaat = $user->jemaat;
            $statistik['jemaat_sakramen'] = $jemaat ? PengajuanSakramen::where('id_jemaat', $jemaat->id)->count() : 0;
            $statistik['jemaat_surat']    = $jemaat ? SuratKeterangan::where('id_jemaat', $jemaat->id)->count() : 0;
            $statistik['jemaat_kegiatan'] = $jemaat ? PendaftaranKegiatan::where('id_jemaat', $jemaat->id)->count() : 0;
        }

        // 5 Konten terbaru
        $kontenTerbaru = Konten::with('user')->orderBy('created_at', 'desc')->take(5)->get();

        // 5 Kebaktian terdekat/terbaru
        $kebaktianTerdekat = Kebaktian::with(['kategorial', 'user', 'sektor'])
            ->orderBy('tanggal_kebaktian', 'desc')
            ->take(5)
            ->get();

        // 5 Transaksi kas terbaru untuk Bendahara
        $transaksiTerbaru = Keuangan::with(['kategoriKeuangan', 'user'])
            ->orderBy('tanggal_transaksi', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'statistik',
            'kontenTerbaru',
            'kebaktianTerdekat',
            'transaksiTerbaru',
            'userRole'
        ));
    }
}
