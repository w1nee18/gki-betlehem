<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kebaktian;
use App\Models\Kategorial;
use App\Models\Phmj;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KebaktianController extends Controller
{
    public function index()
    {
        $kebaktian = Kebaktian::with(['user', 'kategorial', 'detail', 'petugasKebaktian'])
            ->latest('tanggal_kebaktian')
            ->paginate(10);

        return view('admin.kebaktian.index', [
            'kebaktian' => $kebaktian,
            'kategorial' => Kategorial::all(),
            'phmjList' => Phmj::where('status', 'Aktif')->get()
        ]);
    }

    public function create()
    {
        return view('admin.kebaktian.create', [
            'kategorial' => Kategorial::all(),
            'phmjList' => Phmj::where('status', 'Aktif')->get()
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        DB::transaction(function () use ($data, $request) {
            $kebaktian = Kebaktian::create([
                ...$data,
                'id_user' => Auth::id(),
            ]);

            $this->saveDetail($kebaktian, $data);
            $this->syncPetugas($kebaktian, $request->petugas ?? []);
        });

        return redirect()->route('admin.kebaktian.index')
            ->with('success', 'Data kebaktian berhasil ditambahkan.');
    }

    public function edit(Kebaktian $kebaktian)
    {
        $kebaktian->load(['detail', 'petugasKebaktian.phmj']);

        return view('admin.kebaktian.edit', [
            'kebaktian' => $kebaktian,
            'kategorial' => Kategorial::all(),
            'phmjList' => Phmj::where('status', 'Aktif')->get()
        ]);
    }

    public function update(Request $request, Kebaktian $kebaktian)
    {
        $data = $this->validateData($request);

        DB::transaction(function () use ($kebaktian, $data, $request) {
            $kebaktian->update($data);

            $this->saveDetail($kebaktian, $data, true);
            $this->syncPetugas($kebaktian, $request->petugas ?? []);
        });

        return redirect()->route('admin.kebaktian.index')
            ->with('success', 'Data kebaktian berhasil diperbarui.');
    }

    public function destroy(Kebaktian $kebaktian)
    {
        $kebaktian->delete();

        return back()->with('success', 'Data kebaktian berhasil dihapus.');
    }

    // =========================
    // 🔥 PRIVATE METHODS
    // =========================

    private function validateData(Request $request)
    {
        $request->merge([
            'persembahan' => str_replace('.', '', $request->persembahan ?? '0')
        ]);

        return $request->validate([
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
    }

    private function saveDetail($kebaktian, $data, $update = false)
    {
        $detailData = [
            'jumlah_pria' => $data['jumlah_pria'] ?? 0,
            'jumlah_wanita' => $data['jumlah_wanita'] ?? 0,
            'jumlah_anak' => $data['jumlah_anak'] ?? 0,
            'total_jemaat' => ($data['jumlah_pria'] ?? 0)
                + ($data['jumlah_wanita'] ?? 0)
                + ($data['jumlah_anak'] ?? 0),
            'persembahan' => $data['persembahan'] ?? 0,
        ];

        if ($update) {
            $kebaktian->detail()->updateOrCreate(
                ['id_kebaktian' => $kebaktian->id],
                $detailData
            );
        } else {
            $kebaktian->detail()->create($detailData);
        }
    }

    private function syncPetugas($kebaktian, $petugasList)
    {
        $kebaktian->petugasKebaktian()->delete();

        foreach ($petugasList as $petugas) {
            if (!empty($petugas['id_phmj']) && !empty($petugas['pelayanan_phmj'])) {
                $kebaktian->petugasKebaktian()->create([
                    'id_phmj' => $petugas['id_phmj'],
                    'nama_petugas' => null,
                    'pelayanan' => $petugas['pelayanan_phmj'],
                ]);
            }

            if (!empty($petugas['nama_petugas']) && !empty($petugas['pelayanan_nama'])) {
                $kebaktian->petugasKebaktian()->create([
                    'id_phmj' => null,
                    'nama_petugas' => $petugas['nama_petugas'],
                    'pelayanan' => $petugas['pelayanan_nama'],
                ]);
            }
        }
    }
}