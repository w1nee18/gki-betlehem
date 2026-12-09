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
    public function index()
    {
        $jemaat = Auth::user()->jemaat;
        if (!$jemaat) {
            return redirect()->route('jemaat.status');
        }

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

    public function create()
    {
        $jemaat = Auth::user()->jemaat;
        return view('pages.jemaat.sakramen.create', compact('jemaat'));
    }

    public function store(StorePengajuanSakramenRequest $request)
    {
        $jemaat = Auth::user()->jemaat;
        if (!$jemaat) {
            abort(403, 'Profil jemaat tidak ditemukan untuk akun ini.');
        }

        $validated = $request->validated();
        $jenis     = $validated['jenis_sakramen'];

        $detailData      = [];
        $dokumenLampiran = [];

        $simpanFile = function (string $inputName, string $label) use ($request, $jemaat, &$dokumenLampiran) {
            if ($request->hasFile($inputName)) {
                $path = $request->file($inputName)->store("sakramen/lampiran/{$jemaat->id}", 'public');
                $dokumenLampiran[$inputName] = [
                    'label' => $label,
                    'path'  => $path,
                ];
            }
        };

        if ($jenis === 'Baptis') {
            $detailData = [
                'Nama Calon Baptis'   => $validated['nama_calon_baptis'],
                'Tempat Lahir'        => $validated['tempat_lahir_calon'],
                'Tanggal Lahir'       => $validated['tanggal_lahir_calon'],
                'Jenis Kelamin'       => $validated['jenis_kelamin_calon'] === 'L' ? 'Laki-laki' : 'Perempuan',
                'Nama Ayah'           => $validated['nama_ayah'] ?? '-',
                'Nama Ibu'            => $validated['nama_ibu'] ?? '-',
            ];
            $simpanFile('doc_kk', 'Kartu Keluarga (KK)');
            $simpanFile('doc_akta_nikah_ortu', 'Akta Nikah / Akte Kawin Orang Tua');
            $simpanFile('doc_akta_lahir', 'Akta Kelahiran Anak');
        }

        if ($jenis === 'Sidi') {
            $detailData = [
                'Nama Peserta Sidi'   => $validated['nama_peserta_sidi'],
                'Tempat Lahir'        => $validated['tempat_lahir_sidi'],
                'Tanggal Lahir'       => $validated['tanggal_lahir_sidi'],
                'Nomor Surat Baptis'  => $validated['nomor_surat_baptis'],
                'Tanggal Surat Baptis'=> $validated['tanggal_surat_baptis'],
                'Gereja Tempat Baptis'=> $validated['gereja_baptis'],
                'Angkatan Katekisasi' => $validated['angkatan_katekisasi'] ?? '-',
            ];
            $simpanFile('doc_surat_baptis', 'Surat Baptis');
            $simpanFile('doc_kk', 'Kartu Keluarga (KK)');
            $simpanFile('doc_akta_lahir', 'Akta Kelahiran');
        }

        if ($jenis === 'Pernikahan') {
            $pasanganNama = $jemaat->jenis_kelamin === 'L'
                ? $validated['nama_mempelai_wanita']
                : $validated['nama_mempelai_pria'];

            $detailData = [
                'Mempelai Pria'         => $validated['nama_mempelai_pria'],
                'Mempelai Wanita'       => $validated['nama_mempelai_wanita'],
                'NIK Pasangan'          => $validated['nik_pasangan'] ?? '-',
                'Asal Gereja Pasangan'  => $validated['asal_gereja_pasangan'],
                'Alamat Pasangan'       => $validated['alamat_pasangan'] ?? '-',
                'Saksi Pernikahan 1'    => $validated['nama_saksi_1'],
                'Saksi Pernikahan 2'    => $validated['nama_saksi_2'] ?? '-',
            ];
            $simpanFile('doc_surat_baptis_nikah', 'Surat Baptis (Kedua Mempelai)');
            $simpanFile('doc_surat_sidi_nikah', 'Surat Sidi (Kedua Mempelai)');
            $simpanFile('doc_kk_nikah', 'Kartu Keluarga (KK)');
            $simpanFile('doc_ktp_pasangan', 'KTP Kedua Mempelai');
            $simpanFile('doc_akta_lahir_nikah', 'Akta Kelahiran Kedua Mempelai');
            $simpanFile('doc_surat_n1_n4', 'Surat Keterangan Belum Menikah (N1-N4) / Rekomendasi Gereja');
            $simpanFile('doc_pas_foto', 'Pas Foto Berdampingan (4x6)');
        }

        if ($jenis === 'Pemakaman') {
            $detailData = [
                'Nama Almarhum/ah'       => $validated['nama_almarhum'],
                'NIK Almarhum/ah'        => $validated['nik_almarhum'] ?? '-',
                'Tanggal Meninggal'      => $validated['tanggal_wafat'],
                'Jam Meninggal'          => $validated['jam_wafat'] ?? '-',
                'Tempat Meninggal'       => $validated['tempat_meninggal'],
                'Tempat Pemakaman'       => $validated['tempat_pemakaman'],
                'Penanggung Jawab'       => $validated['nama_penanggung_jawab'],
                'Kontak Penanggung Jawab'=> $validated['kontak_penanggung_jawab'],
            ];
            $simpanFile('doc_ktp_kk_almarhum', 'KTP / KK Almarhum');
            $simpanFile('doc_surat_kematian', 'Surat Keterangan Kematian (RS / Kelurahan)');
        }

        DB::transaction(function () use ($validated, $jemaat, $jenis, $detailData, $dokumenLampiran) {
            $pengajuan = PengajuanSakramen::create([
                'id_jemaat'           => $jemaat->id,
                'id_user'             => Auth::id(),
                'jenis_sakramen'      => $jenis,
                'tanggal_pengajuan'   => now()->toDateString(),
                'tanggal_pelaksanaan' => $validated['tanggal_pelaksanaan'] ?? null,
                'tempat'              => $validated['tempat'] ?? ($validated['tempat_pemakaman'] ?? null),
                'detail_data'         => $detailData,
                'dokumen_lampiran'    => $dokumenLampiran,
                'status'              => 'Menunggu Verifikasi',
            ]);

            if ($jenis === 'Pernikahan') {
                $pasanganNama = $jemaat->jenis_kelamin === 'L'
                    ? $validated['nama_mempelai_wanita']
                    : $validated['nama_mempelai_pria'];

                DetailPernikahan::create([
                    'id_pengajuan'    => $pengajuan->id,
                    'nama_pasangan'   => $pasanganNama,
                    'nik_pasangan'    => $validated['nik_pasangan'] ?? null,
                    'alamat_pasangan' => $validated['alamat_pasangan'] ?? null,
                ]);
            }

            if ($jenis === 'Pemakaman') {
                DetailPemakaman::create([
                    'id_pengajuan'     => $pengajuan->id,
                    'nama_almarhum'    => $validated['nama_almarhum'],
                    'tanggal_wafat'    => $validated['tanggal_wafat'],
                    'tempat_pemakaman' => $validated['tempat_pemakaman'] ?? null,
                ]);
            }
        });

        $sekretarisUsers = User::whereHas('role', fn ($q) => $q->where('nama_role', 'Sekretaris'))->get();
        foreach ($sekretarisUsers as $sekretaris) {
            $sekretaris->notify(new AdminNotification(
                title:   'Pengajuan Pelayanan ' . $jenis,
                message: "{$jemaat->nama} mengajukan pelayanan {$jenis} beserta berkas persyaratan dan menunggu verifikasi.",
                icon:    '⛪',
                url:     route('admin.pengajuan-sakramen.index'),
            ));
        }

        return redirect()->route('jemaat.sakramen.index')
            ->with('success', 'Pengajuan pelayanan ' . $jenis . ' beserta dokumen persyaratan berhasil dikirim.');
    }

    public function uploadBerkas(UploadBerkasSakramenRequest $request)
    {
        $jemaat = Auth::user()->jemaat;
        if (!$jemaat) {
            abort(403);
        }

        $jenis = $request->input('jenis');
        $field = 'berkas_' . $jenis;
        $jenisSakramen = ucfirst($jenis); // Baptis atau Sidi

        if ($jemaat->$field && Storage::disk('public')->exists($jemaat->$field)) {
            Storage::disk('public')->delete($jemaat->$field);
        }

        $path = $request->file('berkas')->store('sakramen/berkas-jemaat', 'public');
        $jemaat->update([$field => $path]);

        // Sinkronkan ke antrean PengajuanSakramen agar wajib ditinjau & disetujui Sekretaris
        $pengajuan = PengajuanSakramen::where('id_jemaat', $jemaat->id)
            ->where('jenis_sakramen', $jenisSakramen)
            ->where('status', 'Menunggu Verifikasi')
            ->latest()
            ->first();

        $lampiranBaru = [
            'berkas_syarat_' . $jenis => [
                'label' => 'Dokumen Syarat ' . $jenisSakramen . ' (Unggahan Jemaat)',
                'path'  => $path,
            ],
        ];

        if ($pengajuan) {
            $existing = is_array($pengajuan->dokumen_lampiran) ? $pengajuan->dokumen_lampiran : [];
            $pengajuan->update([
                'dokumen_lampiran' => array_merge($existing, $lampiranBaru),
            ]);
        } else {
            PengajuanSakramen::create([
                'id_jemaat'         => $jemaat->id,
                'id_user'           => Auth::id(),
                'jenis_sakramen'    => $jenisSakramen,
                'tanggal_pengajuan' => now()->toDateString(),
                'detail_data'       => [
                    'Nama Jemaat'       => $jemaat->nama,
                    'Keterangan'        => 'Unggah dokumen persyaratan ' . $jenisSakramen . ' untuk ditinjau Sekretaris',
                ],
                'dokumen_lampiran'  => $lampiranBaru,
                'status'            => 'Menunggu Verifikasi',
            ]);
        }

        $sekretarisUsers = User::whereHas('role', fn ($q) => $q->where('nama_role', 'Sekretaris'))->get();
        foreach ($sekretarisUsers as $sekretaris) {
            $sekretaris->notify(new AdminNotification(
                title:   'Dokumen Syarat ' . $jenisSakramen . ' Menunggu Persetujuan',
                message: $jemaat->nama . ' mengunggah berkas persyaratan ' . $jenisSakramen . ' dan menunggu tinjauan Sekretaris.',
                icon:    '📎',
                url:     route('admin.pengajuan-sakramen.index'),
            ));
        }

        return back()->with('success', 'Berkas ' . $jenisSakramen . ' berhasil diunggah dan masuk antrean peninjauan Sekretaris.');
    }

    public function downloadSertifikat(PengajuanSakramen $pengajuanSakramen)
    {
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

    public function downloadBerkas(Request $request)
    {
        $jemaat = Auth::user()->jemaat;
        if (!$jemaat) {
            abort(403);
        }

        $jenis = $request->query('jenis');
        $field = 'berkas_' . $jenis;
        $path  = $jemaat->$field;

        if (!$path || !Storage::disk('public')->exists($path)) {
            return back()->with('error', 'File tidak ditemukan.');
        }

        return Storage::disk('public')->download($path, 'berkas-' . $jenis . '.' . pathinfo($path, PATHINFO_EXTENSION));
    }
}
