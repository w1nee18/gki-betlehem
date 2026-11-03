<?php

namespace App\Http\Controllers\Jemaat;

use App\Http\Controllers\Controller;
use App\Http\Requests\Jemaat\UploadBerkasSakramenRequest;
use App\Http\Requests\StorePengajuanSakramenRequest;
use App\Models\DetailPemakaman;
use App\Models\DetailPernikahan;
use App\Models\PengajuanSakramen;
use App\Models\User;
use App\Notifications\AdminNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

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

        // Tandai notifikasi pengajuan sakramen milik jemaat ini sebagai sudah dibaca
        Auth::user()->unreadNotifications()
            ->where(function ($q) {
                $q->where('data', 'like', '%sakramen%')
                  ->orWhere('data', 'like', '%Sakramen%');
            })
            ->update(['read_at' => now()]);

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
     * Simpan pengajuan sakramen beserta detail terkait.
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

        // Notifikasi ke seluruh Sekretaris Gereja
        $sekretarisUsers = User::whereHas('role', fn ($q) => $q->where('nama_role', 'Sekretaris'))->get();
        foreach ($sekretarisUsers as $sekretaris) {
            $sekretaris->notify(new AdminNotification(
                title:   'Pengajuan Sakramen Baru',
                message: "{$jemaat->nama} mengajukan pelayanan {$validated['jenis_sakramen']} dan menunggu verifikasi.",
                icon:    '⛪',
                url:     route('admin.pengajuan-sakramen.index'),
            ));
        }

        return redirect()->route('jemaat.sakramen.index')
            ->with('success', 'Pengajuan sakramen berhasil dikirim dan sedang menunggu verifikasi.');
    }

    /**
     * Upload berkas bukti Baptis/Sidi yang sudah dimiliki jemaat (dokumen lama).
     */
    public function uploadBerkas(UploadBerkasSakramenRequest $request)
    {
        $jemaat = Auth::user()->jemaat;
        if (!$jemaat) {
            abort(403);
        }

        $jenis = $request->input('jenis'); // 'baptis' atau 'sidi'
        $field = 'berkas_' . $jenis;

        // Hapus file lama jika ada
        if ($jemaat->$field && Storage::disk('public')->exists($jemaat->$field)) {
            Storage::disk('public')->delete($jemaat->$field);
        }

        $path = $request->file('berkas')->store('sakramen/berkas-jemaat', 'public');
        $jemaat->update([$field => $path]);

        return back()->with('success', 'Berkas ' . ucfirst($jenis) . ' berhasil diunggah.');
    }

    /**
     * Download sertifikat resmi yang sudah diterbitkan sekretaris.
     */
    public function downloadSertifikat(PengajuanSakramen $pengajuanSakramen)
    {
        // Pastikan pengajuan milik jemaat yang sedang login
        $jemaat = Auth::user()->jemaat;
        if (!$jemaat || $pengajuanSakramen->id_jemaat !== $jemaat->id) {
            abort(403);
        }

        if (!$pengajuanSakramen->berkas_resmi || !Storage::disk('public')->exists($pengajuanSakramen->berkas_resmi)) {
            return back()->with('error', 'Sertifikat belum tersedia. Silakan hubungi sekretariat.');
        }

        return Storage::disk('public')->download(
            $pengajuanSakramen->berkas_resmi,
            'sertifikat-' . str_replace(' ', '-', strtolower($pengajuanSakramen->jenis_sakramen)) . '.pdf'
        );
    }

    /**
     * Download berkas bukti yang pernah diupload jemaat sendiri.
     */
    public function downloadBerkas(Request $request)
    {
        $jemaat = Auth::user()->jemaat;
        if (!$jemaat) {
            abort(403);
        }

        $jenis = $request->query('jenis'); // 'baptis' atau 'sidi'
        $field = 'berkas_' . $jenis;
        $path  = $jemaat->$field;

        if (!$path || !Storage::disk('public')->exists($path)) {
            return back()->with('error', 'File tidak ditemukan.');
        }

        return Storage::disk('public')->download($path, 'berkas-' . $jenis . '.' . pathinfo($path, PATHINFO_EXTENSION));
    }
}
