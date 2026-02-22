<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategorial;
use Illuminate\Http\Request;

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

        Kategorial::create($data);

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

        return redirect()->route('admin.kategorial.index')->with('success', 'Kategorial berhasil diperbarui.');
    }

    public function destroy(Kategorial $kategorial)
    {
        $kategorial->delete();
        return redirect()->route('admin.kategorial.index')->with('success', 'Kategorial berhasil dihapus.');
    }
}
