<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreKebaktianRequest;
use App\Http\Requests\Admin\UpdateKebaktianRequest;
use App\Models\Kebaktian;
use App\Models\Kategorial;
use App\Models\Jemaat;
use App\Models\Phmj;
use App\Models\Sektor;
use App\Notifications\AdminNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class KebaktianController extends Controller
{
    public function index()
    {
        $kebaktian = Kebaktian::with(['user', 'kategorial', 'sektor', 'jemaatTuanRumah', 'detail', 'petugasKebaktian'])
            ->orderBy('tanggal_kebaktian', 'desc')
            ->paginate(10);

[$kategorial, $phmjList, $sektorList, $jemaatList] = $this->getFormReferences();

        return view('admin.kebaktian.index', compact('kebaktian', 'kategorial', 'phmjList', 'sektorList', 'jemaatList'));
    }

    public function create()
    {
[$kategorial, $phmjList, $sektorList, $jemaatList] = $this->getFormReferences();

        return view('admin.kebaktian.create', compact('kategorial', 'phmjList', 'sektorList', 'jemaatList'));
    }

    public function store(StoreKebaktianRequest $request)
    {
        $kebaktian = Kebaktian::create([
            'id_user'           => Auth::id(),
            'nama_kebaktian'    => $request->nama_kebaktian ?: ($request->jenis_kebaktian ?: ($request->deskripsi ?: 'Kebaktian Jemaat')),
            'jenis_kebaktian'   => $request->jenis_kebaktian,
            'status'            => $request->status ?? 'Terjadwal',
            'tanggal_kebaktian' => $request->tanggal_kebaktian,
            'tempat_kebaktian'  => $request->tempat_kebaktian,
            'id_sektor'         => $request->id_sektor,
            'id_jemaat'         => $request->id_jemaat,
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
            message: 'Kebaktian ' . ($request->deskripsi ?? $kebaktian->sektor?->nama_wilayah ?? '-') . ' berhasil ditambahkan.',
            icon:    '⛪',
            url:     route('admin.kebaktian.index'),
        ));

        return redirect()->route('admin.kebaktian.index')
            ->with('success', 'Data kebaktian berhasil ditambahkan.');
    }

    public function edit(Kebaktian $kebaktian)
    {
        $kebaktian->load(['detail', 'petugasKebaktian.phmj']);
[$kategorial, $phmjList, $sektorList, $jemaatList] = $this->getFormReferences();

        return view('admin.kebaktian.edit', compact('kebaktian', 'kategorial', 'phmjList', 'sektorList', 'jemaatList'));
    }

    public function update(UpdateKebaktianRequest $request, Kebaktian $kebaktian)
    {
        $kebaktian->update([
            'nama_kebaktian'    => $request->nama_kebaktian ?: ($request->jenis_kebaktian ?: ($request->deskripsi ?: 'Kebaktian Jemaat')),
            'jenis_kebaktian'   => $request->jenis_kebaktian,
            'status'            => $request->status ?? $kebaktian->status,
            'tanggal_kebaktian' => $request->tanggal_kebaktian,
            'tempat_kebaktian'  => $request->tempat_kebaktian,
            'id_sektor'         => $request->id_sektor,
            'id_jemaat'         => $request->id_jemaat,
            'id_kategorial'     => $request->id_kategorial,
            'deskripsi'         => $request->deskripsi,
        ]);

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
            message: 'Data kebaktian ' . ($kebaktian->deskripsi ?? $kebaktian->sektor?->nama_wilayah ?? '-') . ' berhasil diperbarui.',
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

    public function updateStatus(\Illuminate\Http\Request $request, Kebaktian $kebaktian)
    {
        $status = $request->input('status', 'Selesai');
        if (!in_array($status, ['Terjadwal', 'Selesai'])) {
            $status = 'Selesai';
        }
        $kebaktian->update(['status' => $status]);

        return back()->with('success', "Status kebaktian berhasil diubah menjadi {$status}.");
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

    private function getFormReferences(): array
    {
        return Cache::remember('admin_kebaktian_form_refs', 120, function () {
            return [
                Kategorial::select(['id', 'nama_kategorial'])->orderBy('nama_kategorial')->get(),
                Phmj::with('jabatan:id,nama_jabatan')->where('status', 'Aktif')->select(['id', 'nama', 'id_jabatan'])->get(),
                Sektor::select(['id', 'nama_wilayah'])->orderBy('nama_wilayah')->get(),
                Jemaat::with('sektor:id,nama_wilayah')->where('status_keanggotaan', 'Aktif')->select(['id', 'nama', 'id_sektor'])->orderBy('nama')->get(),
            ];
        });
    }
}
