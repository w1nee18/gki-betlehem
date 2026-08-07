<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSektorRequest;
use App\Http\Requests\Admin\UpdateSektorRequest;
use App\Models\Sektor;
use App\Notifications\AdminNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class SektorController extends Controller
{
    public function index()
    {
        return view('admin.sektor.index');
    }

    public function create()
    {
        return view('admin.sektor.create');
    }

    public function store(StoreSektorRequest $request)
    {
        $sektor = Sektor::create($request->validated());
        Cache::forget('sektor_all');

        Auth::user()->notify(new AdminNotification(
            title:   'Sektor Ditambahkan',
            message: 'Sektor ' . $sektor->nama_wilayah . ' berhasil ditambahkan.',
            icon:    '📍',
            url:     route('admin.sektor.index'),
        ));

        return redirect()->route('admin.sektor.index')
            ->with('success', 'Sektor berhasil ditambahkan.');
    }

    public function edit(Sektor $sektor)
    {
        return view('admin.sektor.edit', compact('sektor'));
    }

    public function update(UpdateSektorRequest $request, Sektor $sektor)
    {
        $sektor->update($request->validated());
        Cache::forget('sektor_all');

        Auth::user()->notify(new AdminNotification(
            title:   'Sektor Diperbarui',
            message: 'Sektor ' . $sektor->nama_wilayah . ' berhasil diperbarui.',
            icon:    '📍',
            url:     route('admin.sektor.index'),
        ));

        return redirect()->route('admin.sektor.index')
            ->with('success', 'Sektor berhasil diperbarui.');
    }

    public function destroy(Sektor $sektor)
    {
        // Cegah hapus sektor jika masih ada jemaat
        if ($sektor->jemaat()->exists() || $sektor->kebaktian()->exists()) {
            return redirect()->route('admin.sektor.index')
                ->with('error', 'Sektor tidak dapat dihapus karena masih digunakan oleh data Jemaat atau Kebaktian.');
        }

        $sektor->delete();
        Cache::forget('sektor_all');

        return redirect()->route('admin.sektor.index')
            ->with('success', 'Sektor berhasil dihapus.');
    }
}
