<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreKategoriInventarisRequest;
use App\Http\Requests\Admin\UpdateKategoriInventarisRequest;
use App\Models\KategoriInventaris;
use Illuminate\Http\Request;

class KategoriInventarisController extends Controller
{
    public function index()
    {
        $kategoriList = KategoriInventaris::withCount('inventaris')
            ->orderBy('nama_kategori')
            ->paginate(15);

        return view('admin.inventaris.kategori.index', compact('kategoriList'));
    }

    public function store(StoreKategoriInventarisRequest $request)
    {
        KategoriInventaris::create($request->validated());

        return redirect()->route('admin.kategori-inventaris.index')
            ->with('success', 'Kategori inventaris berhasil ditambahkan.');
    }

    public function update(UpdateKategoriInventarisRequest $request, KategoriInventaris $kategoriInventari)
    {
        $kategoriInventari->update($request->validated());

        return redirect()->route('admin.kategori-inventaris.index')
            ->with('success', 'Kategori inventaris berhasil diperbarui.');
    }

    public function destroy(KategoriInventaris $kategoriInventari)
    {
        if ($kategoriInventari->inventaris()->exists()) {
            return redirect()->route('admin.kategori-inventaris.index')
                ->with('error', 'Kategori ini tidak dapat dihapus karena masih digunakan pada data barang inventaris.');
        }

        $kategoriInventari->delete();

        return redirect()->route('admin.kategori-inventaris.index')
            ->with('success', 'Kategori inventaris berhasil dihapus.');
    }
}
