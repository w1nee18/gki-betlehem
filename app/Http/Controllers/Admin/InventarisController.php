<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreInventarisRequest;
use App\Http\Requests\Admin\UpdateInventarisRequest;
use App\Models\Inventaris;
use App\Models\KategoriInventaris;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class InventarisController extends Controller
{
    public function index(Request $request)
    {
        $kategoriId = $request->input('id_kategori');
        $kondisi    = $request->input('kondisi');
        $search     = $request->input('search');

        $query = Inventaris::with(['kategoriInventaris', 'user'])
            ->orderBy('nama_barang', 'asc');

        if ($kategoriId) {
            $query->where('id_kategori_inventaris', $kategoriId);
        }
        if ($kondisi) {
            $query->where('kondisi', $kondisi);
        }
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%")
                  ->orWhere('keterangan', 'like', "%{$search}%");
            });
        }

        $inventaris = $query->paginate(15)->withQueryString();

        // Statistik ringkasan
        $totalBarang = Inventaris::sum('jumlah');
        $totalBaik = Inventaris::where('kondisi', 'Baik')->sum('jumlah');
        $totalRusakRingan = Inventaris::where('kondisi', 'Rusak Ringan')->sum('jumlah');
        $totalRusakBerat = Inventaris::where('kondisi', 'Rusak Berat')->sum('jumlah');

        $kategoriList = KategoriInventaris::orderBy('nama_kategori')->get();

        return view('admin.inventaris.index', compact(
            'inventaris',
            'kategoriList',
            'totalBarang',
            'totalBaik',
            'totalRusakRingan',
            'totalRusakBerat',
            'kategoriId',
            'kondisi',
            'search'
        ));
    }

    public function store(StoreInventarisRequest $request)
    {
        $data = $request->validated();
        $data['id_user'] = Auth::id();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('inventaris', 'public');
        }

        Inventaris::create($data);

        return redirect()->route('admin.inventaris.index')
            ->with('success', 'Barang inventaris berhasil dicatat.');
    }

    public function update(UpdateInventarisRequest $request, Inventaris $inventari)
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            if ($inventari->foto && Storage::disk('public')->exists($inventari->foto)) {
                Storage::disk('public')->delete($inventari->foto);
            }
            $data['foto'] = $request->file('foto')->store('inventaris', 'public');
        }

        $inventari->update($data);

        return redirect()->route('admin.inventaris.index')
            ->with('success', 'Data barang inventaris berhasil diperbarui.');
    }

    public function destroy(Inventaris $inventari)
    {
        if ($inventari->foto && Storage::disk('public')->exists($inventari->foto)) {
            Storage::disk('public')->delete($inventari->foto);
        }

        $inventari->delete();

        return redirect()->route('admin.inventaris.index')
            ->with('success', 'Barang inventaris berhasil dihapus.');
    }
}
