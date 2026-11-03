<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreKategoriKeuanganRequest;
use App\Http\Requests\Admin\UpdateKategoriKeuanganRequest;
use App\Models\KategoriKeuangan;
use Illuminate\Http\Request;

class KategoriKeuanganController extends Controller
{
    public function index()
    {
        $kategoriList = KategoriKeuangan::withCount('keuangan')
            ->orderBy('jenis')
            ->orderBy('nama_kategori')
            ->paginate(15);

        return view('admin.keuangan.kategori.index', compact('kategoriList'));
    }

    public function store(StoreKategoriKeuanganRequest $request)
    {
        $data = $request->validated();
        $data['is_persembahan'] = $request->boolean('is_persembahan');

        KategoriKeuangan::create($data);

        return redirect()->route('admin.kategori-keuangan.index')
            ->with('success', 'Kategori keuangan berhasil ditambahkan.');
    }

    public function update(UpdateKategoriKeuanganRequest $request, KategoriKeuangan $kategoriKeuangan)
    {
        $data = $request->validated();
        $data['is_persembahan'] = $request->boolean('is_persembahan');

        $kategoriKeuangan->update($data);

        return redirect()->route('admin.kategori-keuangan.index')
            ->with('success', 'Kategori keuangan berhasil diperbarui.');
    }

    public function destroy(KategoriKeuangan $kategoriKeuangan)
    {
        if ($kategoriKeuangan->keuangan()->exists()) {
            return redirect()->route('admin.kategori-keuangan.index')
                ->with('error', 'Kategori ini tidak dapat dihapus karena masih digunakan pada transaksi keuangan.');
        }

        $kategoriKeuangan->delete();

        return redirect()->route('admin.kategori-keuangan.index')
            ->with('success', 'Kategori keuangan berhasil dihapus.');
    }
}
