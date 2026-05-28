<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreKebaktianRequest;
use App\Http\Requests\Admin\UpdateKebaktianRequest;
use App\Models\Kebaktian;
use App\Models\Kategorial;
use App\Models\Phmj;
use App\Notifications\AdminNotification;
use Illuminate\Support\Facades\Auth;

class KebaktianController extends Controller
{
    public function index()
    {
        $kebaktian = Kebaktian::with(['user', 'kategorial', 'detail', 'petugasKebaktian'])
            ->orderBy('tanggal_kebaktian', 'desc')
            ->paginate(10);

        $kategorial = Kategorial::all();
        $phmjList   = Phmj::where('status', 'Aktif')->get();

        return view('admin.kebaktian.index', compact('kebaktian', 'kategorial', 'phmjList'));
    }

    public function create()
    {
        $kategorial = Kategorial::all();
        $phmjList   = Phmj::where('status', 'Aktif')->get();

        return view('admin.kebaktian.create', compact('kategorial', 'phmjList'));
    }

    public function store(StoreKebaktianRequest $request)
    {
        $kebaktian = Kebaktian::create([
            'id_user'           => Auth::id(),
            'tanggal_kebaktian' => $request->tanggal_kebaktian,
            'tempat_kebaktian'  => $request->tempat_kebaktian,
            'sektor'            => $request->sektor,
            'id_kategorial'     => $request->id_kategorial,
            'deskripsi'         => $request->deskripsi,
        ]);

        $kebaktian->detail()->create([
            'jumlah_pria'   => $request->jumlah_pria   ?? 0,
            'jumlah_wanita' => $request->jumlah_wanita ?? 0,
            'jumlah_anak'   => $request->jumlah_anak   ?? 0,
            'total_jemaat'  => ($request->jumlah_pria ?? 0)
                             + ($request->jumlah_wanita ?? 0)
                             + ($request->jumlah_anak   ?? 0),
            'persembahan'   => $request->persembahan ?? 0,
        ]);

        $this->syncPetugas($kebaktian, $request->petugas ?? []);

        Auth::user()->notify(new AdminNotification(
            title:   'Jadwal Kebaktian Ditambahkan',
            message: 'Kebaktian ' . ($request->deskripsi ?? $request->sektor) . ' berhasil ditambahkan.',
            icon:    '⛪',
            url:     route('admin.kebaktian.index'),
        ));

        return redirect()->route('admin.kebaktian.index')
            ->with('success', 'Data kebaktian berhasil ditambahkan.');
    }

    public function edit(Kebaktian $kebaktian)
    {
        $kebaktian->load(['detail', 'petugasKebaktian.phmj']);
        $kategorial = Kategorial::all();
        $phmjList   = Phmj::where('status', 'Aktif')->get();

        return view('admin.kebaktian.edit', compact('kebaktian', 'kategorial', 'phmjList'));
    }

    public function update(UpdateKebaktianRequest $request, Kebaktian $kebaktian)
    {
        $kebaktian->update($request->only([
            'tanggal_kebaktian',
            'tempat_kebaktian',
            'sektor',
            'id_kategorial',
            'deskripsi',
        ]));

        $kebaktian->detail()->updateOrCreate(
            ['id_kebaktian' => $kebaktian->id],
            [
                'jumlah_pria'   => $request->jumlah_pria   ?? 0,
                'jumlah_wanita' => $request->jumlah_wanita ?? 0,
                'jumlah_anak'   => $request->jumlah_anak   ?? 0,
                'total_jemaat'  => ($request->jumlah_pria ?? 0)
                                 + ($request->jumlah_wanita ?? 0)
                                 + ($request->jumlah_anak   ?? 0),
                'persembahan'   => $request->persembahan ?? 0,
            ]
        );

        // Sync petugas: hapus lama, buat ulang dari request
        $kebaktian->petugasKebaktian()->delete();
        $this->syncPetugas($kebaktian, $request->petugas ?? []);

        Auth::user()->notify(new AdminNotification(
            title:   'Jadwal Kebaktian Diperbarui',
            message: 'Data kebaktian ' . ($kebaktian->deskripsi ?? $kebaktian->sektor) . ' berhasil diperbarui.',
            icon:    '⛪',
            url:     route('admin.kebaktian.index'),
        ));

        return redirect()->route('admin.kebaktian.index')
            ->with('success', 'Data kebaktian berhasil diperbarui.');
    }

    public function destroy(Kebaktian $kebaktian)
    {
        $kebaktian->delete();

        return redirect()->route('admin.kebaktian.index')
            ->with('success', 'Data kebaktian berhasil dihapus.');
    }

    // ──────────────────────────────────────────────────────────────
    // PRIVATE HELPERS
    // ──────────────────────────────────────────────────────────────

    /**
     * Simpan daftar petugas pelayanan ke relasi kebaktian.
     * Mendukung dua tipe petugas: PHMJ (by id) dan Non-PHMJ (by nama).
     */
    private function syncPetugas(Kebaktian $kebaktian, array $petugas): void
    {
        foreach ($petugas as $item) {
            // Petugas PHMJ
            if (!empty($item['id_phmj']) && !empty($item['pelayanan_phmj'])) {
                $kebaktian->petugasKebaktian()->create([
                    'id_phmj'      => $item['id_phmj'],
                    'nama_petugas' => null,
                    'pelayanan'    => $item['pelayanan_phmj'],
                ]);
            }

            // Petugas Non-PHMJ (nama manual)
            if (!empty($item['nama_petugas']) && !empty($item['pelayanan_nama'])) {
                $kebaktian->petugasKebaktian()->create([
                    'id_phmj'      => null,
                    'nama_petugas' => $item['nama_petugas'],
                    'pelayanan'    => $item['pelayanan_nama'],
                ]);
            }
        }
    }
}
