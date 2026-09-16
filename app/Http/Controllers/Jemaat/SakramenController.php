<?php

namespace App\Http\Controllers\Jemaat;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePengajuanSakramenRequest;
use App\Models\DetailPemakaman;
use App\Models\DetailPernikahan;
use App\Models\PengajuanSakramen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SakramenController extends Controller
{
    /**
     * Tampilkan riwayat pengajuan sakramen jemaat yang sedang login.
     */
    public function index()
    {
        $jemaat = Auth::user()->jemaat;
        if (!$jemaat) {
            return redirect()->route('jemaat.status');
        }

        $pengajuanList = PengajuanSakramen::with(['detailPernikahan', 'detailPemakaman'])
            ->where('id_jemaat', $jemaat->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('pages.jemaat.sakramen.index', compact('pengajuanList', 'jemaat'));
    }

    /**
     * Tampilkan formulir pengajuan sakramen baru.
     */
    public function create()
    {
        $jemaat = Auth::user()->jemaat;

        return view('pages.jemaat.sakramen.create', compact('jemaat'));
    }

    /**
     * Simpan pengajuan sakramen beserta detail terkait dalam database transaction.
     */
    public function store(StorePengajuanSakramenRequest $request)
    {
        $jemaat = Auth::user()->jemaat;
        if (!$jemaat) {
            abort(403, 'Profil jemaat tidak ditemukan untuk akun ini.');
        }

        $validated = $request->validated();

        DB::transaction(function () use ($validated, $jemaat) {
            $pengajuan = PengajuanSakramen::create([
                'id_jemaat'           => $jemaat->id,
                'jenis_sakramen'      => $validated['jenis_sakramen'],
                'tanggal_pengajuan'   => now()->toDateString(),
                'tanggal_pelaksanaan' => $validated['tanggal_pelaksanaan'] ?? null,
                'tempat'              => $validated['tempat'] ?? null,
                'status'              => 'Menunggu Verifikasi',
            ]);

            if ($validated['jenis_sakramen'] === 'Pernikahan') {
                DetailPernikahan::create([
                    'id_pengajuan'    => $pengajuan->id,
                    'nama_pasangan'   => $validated['nama_pasangan'],
                    'nik_pasangan'    => $validated['nik_pasangan'] ?? null,
                    'alamat_pasangan' => $validated['alamat_pasangan'] ?? null,
                ]);
            }

            if ($validated['jenis_sakramen'] === 'Pemakaman') {
                DetailPemakaman::create([
                    'id_pengajuan'     => $pengajuan->id,
                    'nama_almarhum'    => $validated['nama_almarhum'],
                    'tanggal_wafat'    => $validated['tanggal_wafat'],
                    'tempat_pemakaman' => $validated['tempat_pemakaman'] ?? null,
                ]);
            }
        });

        return redirect()->route('jemaat.sakramen.index')
            ->with('success', 'Pengajuan sakramen berhasil dikirim dan sedang menunggu verifikasi oleh Sekretariat.');
    }
}
