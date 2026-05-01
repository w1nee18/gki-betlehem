<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kebaktian;
use App\Models\Kategorial;
use App\Models\KebaktianDetail;
use App\Models\PetugasKebaktian;
use App\Models\Phmj;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KebaktianController extends Controller
{
    public function index()
    {
        $kebaktian = Kebaktian::with(['user', 'kategorial', 'detail'])
            ->orderBy('tanggal_kebaktian', 'desc')
            ->paginate(10);
        $kategorial = Kategorial::all();
        $phmjList   = Phmj::where('status', 'Aktif')->get();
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
        $request->validate([
            'tanggal_kebaktian' => 'required|date',
            'tempat_kebaktian' => 'required|string|max:50',
            'sektor' => 'nullable|string|max:50',
            'id_kategorial' => 'required|exists:kategorial,id',
            'deskripsi' => 'nullable|string|max:255',
            'total_jemaat' => 'nullable|integer|min:0',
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
            'total_jemaat' => $request->total_jemaat ?? 0,
            'jumlah_pria' => $request->jumlah_pria ?? 0,
            'jumlah_wanita' => $request->jumlah_wanita ?? 0,
            'jumlah_anak' => $request->jumlah_anak ?? 0,
            'persembahan' => $request->persembahan ?? 0,
        ]);

        // Petugas
        if ($request->has('petugas')) {
            foreach ($request->petugas as $petugas) {
                if (!empty($petugas['id_phmj']) && !empty($petugas['pelayanan'])) {
                    $kebaktian->petugasKebaktian()->create([
                        'id_phmj' => $petugas['id_phmj'],
                        'pelayanan' => $petugas['pelayanan'],
                    ]);
                }
            }
        }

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
        $request->validate([
            'tanggal_kebaktian' => 'required|date',
            'tempat_kebaktian' => 'required|string|max:50',
            'sektor' => 'nullable|string|max:50',
            'id_kategorial' => 'required|exists:kategorial,id',
            'deskripsi' => 'nullable|string|max:255',
            'total_jemaat' => 'nullable|integer|min:0',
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
                'total_jemaat' => $request->total_jemaat ?? 0,
                'jumlah_pria' => $request->jumlah_pria ?? 0,
                'jumlah_wanita' => $request->jumlah_wanita ?? 0,
                'jumlah_anak' => $request->jumlah_anak ?? 0,
                'persembahan' => $request->persembahan ?? 0,
            ]
        );

        // Sync petugas
        $kebaktian->petugasKebaktian()->delete();
        if ($request->has('petugas')) {
            foreach ($request->petugas as $petugas) {
                if (!empty($petugas['id_phmj']) && !empty($petugas['pelayanan'])) {
                    $kebaktian->petugasKebaktian()->create([
                        'id_phmj' => $petugas['id_phmj'],
                        'pelayanan' => $petugas['pelayanan'],
                    ]);
                }
            }
        }

        return redirect()->route('admin.kebaktian.index')->with('success', 'Data kebaktian berhasil diperbarui.');
    }

    public function destroy(Kebaktian $kebaktian)
    {
        $kebaktian->delete();
        return redirect()->route('admin.kebaktian.index')->with('success', 'Data kebaktian berhasil dihapus.');
    }
}
