<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreJemaatRequest;
use App\Http\Requests\Admin\UpdateJemaatRequest;
use App\Models\Jemaat;
use App\Models\Sektor;
use App\Notifications\AdminNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class JemaatController extends Controller
{
    public function index()
    {
        return view('admin.jemaat.index');
    }

    public function create()
    {
        $sektor = Sektor::orderBy('nama_wilayah')->get();
        return view('admin.jemaat.create', compact('sektor'));
    }

    public function store(StoreJemaatRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('jemaat', 'public');
        }

        $jemaat = Jemaat::create($data);

        Auth::user()->notify(new AdminNotification(
            title:   'Jemaat Ditambahkan',
            message: $jemaat->nama . ' berhasil ditambahkan ke daftar jemaat.',
            icon:    '👤',
            url:     route('admin.jemaat.index'),
        ));

        return redirect()->route('admin.jemaat.index')
            ->with('success', 'Data jemaat berhasil ditambahkan.');
    }

    public function edit(Jemaat $jemaat)
    {
        $sektor = Sektor::orderBy('nama_wilayah')->get();
        return view('admin.jemaat.edit', compact('jemaat', 'sektor'));
    }

    public function update(UpdateJemaatRequest $request, Jemaat $jemaat)
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($jemaat->foto) {
                Storage::disk('public')->delete($jemaat->foto);
            }
            $data['foto'] = $request->file('foto')->store('jemaat', 'public');
        }

        $jemaat->update($data);

        Auth::user()->notify(new AdminNotification(
            title:   'Jemaat Diperbarui',
            message: $jemaat->nama . ' berhasil diperbarui.',
            icon:    '👤',
            url:     route('admin.jemaat.index'),
        ));

        return redirect()->route('admin.jemaat.index')
            ->with('success', 'Data jemaat berhasil diperbarui.');
    }

    public function destroy(Jemaat $jemaat)
    {
        // Hapus foto jika ada
        if ($jemaat->foto) {
            Storage::disk('public')->delete($jemaat->foto);
        }

        $jemaat->delete();

        return redirect()->route('admin.jemaat.index')
            ->with('success', 'Data jemaat berhasil dihapus.');
    }
}
