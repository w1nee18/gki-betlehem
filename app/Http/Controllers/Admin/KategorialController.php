<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategorial;
use App\Notifications\AdminNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class KategorialController extends Controller
{
    public function index()
    {
        $kategorial = Kategorial::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.kategorial.index', compact('kategorial'));
    }

    public function create()
    {
        return view('admin.kategorial.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategorial' => 'required|string|max:50',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['nama_kategorial', 'deskripsi']);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('kategorial', 'public');
        }

        $kat = Kategorial::create($data);
        Cache::forget('kategorial_all');

        // Kirim notifikasi kategorial baru
        Auth::user()->notify(new AdminNotification(
            title: 'Kategorial Ditambahkan',
            message: $kat->nama_kategorial . ' berhasil ditambahkan.',
            icon: '📂',
            url: route('admin.kategorial.index')
        ));

        return redirect()->route('admin.kategorial.index')->with('success', 'Kategorial berhasil ditambahkan.');
    }

    public function edit(Kategorial $kategorial)
    {
        return view('admin.kategorial.edit', compact('kategorial'));
    }

    public function update(Request $request, Kategorial $kategorial)
    {
        $request->validate([
            'nama_kategorial' => 'required|string|max:50',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['nama_kategorial', 'deskripsi']);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('kategorial', 'public');
        }

        $kategorial->update($data);
        Cache::forget('kategorial_all');

        // Kirim notifikasi update kategorial
        Auth::user()->notify(new AdminNotification(
            title: 'Kategorial Diperbarui',
            message: $kategorial->nama_kategorial . ' berhasil diperbarui.',
            icon: '📂',
            url: route('admin.kategorial.index')
        ));

        return redirect()->route('admin.kategorial.index')->with('success', 'Kategorial berhasil diperbarui.');
    }

    public function destroy(Kategorial $kategorial)
    {
        $kategorial->delete();
        Cache::forget('kategorial_all');
        return redirect()->route('admin.kategorial.index')->with('success', 'Kategorial berhasil dihapus.');
    }
}