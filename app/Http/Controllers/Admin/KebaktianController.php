<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kebaktian;
use App\Models\Kategorial;
use App\Models\KebaktianDetail;
use App\Models\PetugasKebaktian;
use App\Models\Phmj;
use App\Notifications\AdminNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KebaktianController extends Controller
{
    public function index()
    {
        $kebaktian = Kebaktian::with(['user', 'kategorial', 'detail', 'petugasKebaktian'])
            ->orderBy('tanggal_kebaktian', 'desc')
            ->paginate(10);
        $kategorial = Kategorial::all();
        $phmjList = Phmj::where('status', 'Aktif')->get();
        return view('admin.kebaktian.index', compact('kebaktian', 'kategorial', 'phmjList'));
    }

    public function create()
    {
        $kategorial = Kategorial::all();
        $phmjList = Phmj::where('status', 'Aktif')->get();
        return view('admin.kebaktian.create', compact('kategorial', 'phmjList'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'persembahan' => str_replace('.', '', $request->persembahan ?? '0')
        ]);

        $request->validate([
            'tanggal_kebaktian' => 'required|date',
            'tempat_kebaktian' => 'required|string|max:50',
            'sektor' => 'nullable|string|max:50',
            'id_kategorial' => 'required|exists:kategorial,id',
            'deskripsi' => 'nullable|string|max:255',
            'jumlah_pria' => 'nullable|integer|min:0',
            'jumlah_wanita' => 'nullable|integer|min:0',
            'jumlah_anak' => 'nullable|integer|min:0',
            'persembahan' => 'nullable|integer|min:0',
        ]);

        $kebaktian = Kebaktian::create([
            'id_user' => Auth::id(),
            'tanggal_kebaktian' => $request->tanggal_kebaktian,
            'tempat_kebaktian' => $request->tempat_kebaktian,
            'sektor' => $request->sektor,
            'id_kategorial' => $request->id_kategorial,
            'deskripsi' => $request->deskripsi,
        ]);

        $kebaktian->detail()->create([
            'jumlah_pria' => $request->jumlah_pria ?? 0,
            'jumlah_wanita' => $request->jumlah_wanita ?? 0,
            'jumlah_anak' => $request->jumlah_anak ?? 0,
            'total_jemaat' => ($request->jumlah_pria ?? 0) + ($request->jumlah_wanita ?? 0) + ($request->jumlah_anak ?? 0),
            'persembahan' => $request->persembahan ?? 0,
        ]);

        // Petugas
        if ($request->has('petugas')) {
            foreach ($request->petugas as $petugas) {
                // If PHMJ is selected and its pelayanan is filled
                if (!empty($petugas['id_phmj']) && !empty($petugas['pelayanan_phmj'])) {
                    $kebaktian->petugasKebaktian()->create([
                        'id_phmj' => $petugas['id_phmj'],
                        'nama_petugas' => null,
                        'pelayanan' => $petugas['pelayanan_phmj'],
                    ]);
                }

                // If Nama Petugas is filled and its pelayanan is filled
                if (!empty($petugas['nama_petugas']) && !empty($petugas['pelayanan_nama'])) {
                    $kebaktian->petugasKebaktian()->create([
                        'id_phmj' => null,
                        'nama_petugas' => $petugas['nama_petugas'],
                        'pelayanan' => $petugas['pelayanan_nama'],
                    ]);
                }
            }
        }

        // Kirim notifikasi kebaktian baru
        Auth::user()->notify(new AdminNotification(
            title: 'Jadwal Kebaktian Ditambahkan',
            message: 'Kebaktian ' . ($request->deskripsi ?? $request->sektor) . ' berhasil ditambahkan.',
            icon: '⛪',
            url: route('admin.kebaktian.index')
        ));

        return redirect()->route('admin.kebaktian.index')->with('success', 'Data kebaktian berhasil ditambahkan.');
    }

    public function edit(Kebaktian $kebaktian)
    {
        $kebaktian->load(['detail', 'petugasKebaktian.phmj']);
        $kategorial = Kategorial::all();
        $phmjList = Phmj::where('status', 'Aktif')->get();
        return view('admin.kebaktian.edit', compact('kebaktian', 'kategorial', 'phmjList'));
    }

    public function update(Request $request, Kebaktian $kebaktian)
    {
        $request->merge([
            'persembahan' => str_replace('.', '', $request->persembahan ?? '0')
        ]);

        $request->validate([
            'tanggal_kebaktian' => 'required|date',
            'tempat_kebaktian' => 'required|string|max:50',
            'sektor' => 'nullable|string|max:50',
            'id_kategorial' => 'required|exists:kategorial,id',
            'deskripsi' => 'nullable|string|max:255',
            'jumlah_pria' => 'nullable|integer|min:0',
            'jumlah_wanita' => 'nullable|integer|min:0',
            'jumlah_anak' => 'nullable|integer|min:0',
            'persembahan' => 'nullable|integer|min:0',
        ]);

        $kebaktian->update($request->only([
            'tanggal_kebaktian',
            'tempat_kebaktian',
            'sektor',
            'id_kategorial',
            'deskripsi'
        ]));

        $kebaktian->detail()->updateOrCreate(
            ['id_kebaktian' => $kebaktian->id],
            [
                'jumlah_pria' => $request->jumlah_pria ?? 0,
                'jumlah_wanita' => $request->jumlah_wanita ?? 0,
                'jumlah_anak' => $request->jumlah_anak ?? 0,
                'total_jemaat' => ($request->jumlah_pria ?? 0) + ($request->jumlah_wanita ?? 0) + ($request->jumlah_anak ?? 0),
                'persembahan' => $request->persembahan ?? 0,
            ]
        );

        // Sync petugas
        $kebaktian->petugasKebaktian()->delete();
        if ($request->has('petugas')) {
            foreach ($request->petugas as $petugas) {
                // If PHMJ is selected and its pelayanan is filled
                if (!empty($petugas['id_phmj']) && !empty($petugas['pelayanan_phmj'])) {
                    $kebaktian->petugasKebaktian()->create([
                        'id_phmj' => $petugas['id_phmj'],
                        'nama_petugas' => null,
                        'pelayanan' => $petugas['pelayanan_phmj'],
                    ]);
                }

                // If Nama Petugas is filled and its pelayanan is filled
                if (!empty($petugas['nama_petugas']) && !empty($petugas['pelayanan_nama'])) {
                    $kebaktian->petugasKebaktian()->create([
                        'id_phmj' => null,
                        'nama_petugas' => $petugas['nama_petugas'],
                        'pelayanan' => $petugas['pelayanan_nama'],
                    ]);
                }
            }
        }

        // Kirim notifikasi update kebaktian
        Auth::user()->notify(new AdminNotification(
            title: 'Jadwal Kebaktian Diperbarui',
            message: 'Data kebaktian ' . ($kebaktian->deskripsi ?? $kebaktian->sektor) . ' berhasil diperbarui.',
            icon: '⛪',
            url: route('admin.kebaktian.index')
        ));

        return redirect()->route('admin.kebaktian.index')->with('success', 'Data kebaktian berhasil diperbarui.');
    }

    public function destroy(Kebaktian $kebaktian)
    {
        $kebaktian->delete();
        return redirect()->route('admin.kebaktian.index')->with('success', 'Data kebaktian berhasil dihapus.');
    }
}
