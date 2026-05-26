<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Phmj;
use App\Models\PhmjJabatan;
use App\Notifications\AdminNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PhmjController extends Controller
{
    public function index()
    {
        $phmj   = Phmj::with('jabatan')->orderBy('created_at', 'desc')->paginate(10);
        $jabatan = PhmjJabatan::all();
        return view('admin.phmj.index', compact('phmj', 'jabatan'));
    }

    public function create()
    {
        $jabatan = PhmjJabatan::all();
        return view('admin.phmj.create', compact('jabatan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:50',
            'id_phmj_jabatan' => 'required|exists:phmj_jabatan,id',
            'periode_mulai' => 'required|date',
            'periode_selesai' => 'nullable|date|after_or_equal:periode_mulai',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|max:2048',
            'status' => 'required|string|max:50',
        ]);

        $data = $request->only(['nama', 'id_phmj_jabatan', 'periode_mulai', 'periode_selesai', 'deskripsi', 'status']);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('phmj', 'public');
        }

        $phmj = Phmj::create($data);

        // Kirim notifikasi PHMJ baru
        Auth::user()->notify(new AdminNotification(
            title: 'Data PHMJ Ditambahkan',
            message: $phmj->nama . ' berhasil ditambahkan ke daftar PHMJ.',
            icon: '👤',
            url: route('admin.phmj.index')
        ));

        return redirect()->route('admin.phmj.index')->with('success', 'Data PHMJ berhasil ditambahkan.');
    }

    public function edit(Phmj $phmj)
    {
        $jabatan = PhmjJabatan::all();
        return view('admin.phmj.edit', compact('phmj', 'jabatan'));
    }

    public function update(Request $request, Phmj $phmj)
    {
        $request->validate([
            'nama' => 'required|string|max:50',
            'id_phmj_jabatan' => 'required|exists:phmj_jabatan,id',
            'periode_mulai' => 'required|date',
            'periode_selesai' => 'nullable|date|after_or_equal:periode_mulai',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|max:2048',
            'status' => 'required|string|max:50',
        ]);

        $data = $request->only(['nama', 'id_phmj_jabatan', 'periode_mulai', 'periode_selesai', 'deskripsi', 'status']);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('phmj', 'public');
        }

        $phmj->update($data);

        // Kirim notifikasi update PHMJ
        Auth::user()->notify(new AdminNotification(
            title: 'Data PHMJ Diperbarui',
            message: $phmj->nama . ' berhasil diperbarui.',
            icon: '👤',
            url: route('admin.phmj.index')
        ));

        return redirect()->route('admin.phmj.index')->with('success', 'Data PHMJ berhasil diperbarui.');
    }

    public function destroy(Phmj $phmj)
    {
        $phmj->delete();
        return redirect()->route('admin.phmj.index')->with('success', 'Data PHMJ berhasil dihapus.');
    }
}
