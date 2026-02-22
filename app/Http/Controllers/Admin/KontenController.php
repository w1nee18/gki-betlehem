<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Konten;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KontenController extends Controller
{
    public function index()
    {
        $konten = Konten::with('user')->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.konten.index', compact('konten'));
    }

    public function create()
    {
        return view('admin.konten.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_konten' => 'required|string|max:50',
            'judul_konten' => 'required|string|max:50',
            'deskripsi' => 'nullable|string',
            'tanggal_konten' => 'required|date',
            'dokumen' => 'nullable|file|max:2048',
            'status' => 'required|string|max:50',
        ]);

        $data = $request->only(['jenis_konten', 'judul_konten', 'deskripsi', 'tanggal_konten', 'status']);
        $data['id_user'] = Auth::id();

        if ($request->hasFile('dokumen')) {
            $data['dokumen'] = $request->file('dokumen')->store('dokumen', 'public');
        }

        Konten::create($data);

        return redirect()->route('admin.konten.index')->with('success', 'Konten berhasil ditambahkan.');
    }

    public function edit(Konten $konten)
    {
        return view('admin.konten.edit', compact('konten'));
    }

    public function update(Request $request, Konten $konten)
    {
        $request->validate([
            'jenis_konten' => 'required|string|max:50',
            'judul_konten' => 'required|string|max:50',
            'deskripsi' => 'nullable|string',
            'tanggal_konten' => 'required|date',
            'dokumen' => 'nullable|file|max:2048',
            'status' => 'required|string|max:50',
        ]);

        $data = $request->only(['jenis_konten', 'judul_konten', 'deskripsi', 'tanggal_konten', 'status']);

        if ($request->hasFile('dokumen')) {
            $data['dokumen'] = $request->file('dokumen')->store('dokumen', 'public');
        }

        $konten->update($data);

        return redirect()->route('admin.konten.index')->with('success', 'Konten berhasil diperbarui.');
    }

    public function destroy(Konten $konten)
    {
        $konten->delete();
        return redirect()->route('admin.konten.index')->with('success', 'Konten berhasil dihapus.');
    }
}
