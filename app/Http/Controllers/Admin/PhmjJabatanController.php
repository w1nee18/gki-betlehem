<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PhmjJabatan;
use Illuminate\Http\Request;

class PhmjJabatanController extends Controller
{
    public function index()
    {
        $jabatan = PhmjJabatan::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.phmj-jabatan.index', compact('jabatan'));
    }

    public function create()
    {
        return view('admin.phmj-jabatan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_jabatan' => 'required|string|max:50',
            'deskripsi' => 'nullable|string|max:255',
        ]);

        PhmjJabatan::create($request->only(['nama_jabatan', 'deskripsi']));

        return redirect()->route('admin.phmj-jabatan.index')->with('success', 'Jabatan berhasil ditambahkan.');
    }

    public function edit(PhmjJabatan $phmj_jabatan)
    {
        return view('admin.phmj-jabatan.edit', ['jabatan' => $phmj_jabatan]);
    }

    public function update(Request $request, PhmjJabatan $phmj_jabatan)
    {
        $request->validate([
            'nama_jabatan' => 'required|string|max:50',
            'deskripsi' => 'nullable|string|max:255',
        ]);

        $phmj_jabatan->update($request->only(['nama_jabatan', 'deskripsi']));

        return redirect()->route('admin.phmj-jabatan.index')->with('success', 'Jabatan berhasil diperbarui.');
    }

    public function destroy(PhmjJabatan $phmj_jabatan)
    {
        $phmj_jabatan->delete();
        return redirect()->route('admin.phmj-jabatan.index')->with('success', 'Jabatan berhasil dihapus.');
    }
}
