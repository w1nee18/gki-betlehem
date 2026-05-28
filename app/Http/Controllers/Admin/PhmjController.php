<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePhmjRequest;
use App\Http\Requests\Admin\UpdatePhmjRequest;
use App\Models\Phmj;
use App\Models\PhmjJabatan;
use App\Notifications\AdminNotification;
use Illuminate\Support\Facades\Auth;

class PhmjController extends Controller
{
    public function index()
    {
        return view('admin.phmj.index');
    }

    public function create()
    {
        $jabatan = PhmjJabatan::all();

        return view('admin.phmj.create', compact('jabatan'));
    }

    public function store(StorePhmjRequest $request)
    {
        $data = $request->only([
            'nama', 'id_phmj_jabatan', 'periode_mulai', 'periode_selesai', 'deskripsi', 'status',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('phmj', 'public');
        }

        $phmj = Phmj::create($data);

        Auth::user()->notify(new AdminNotification(
            title:   'Data PHMJ Ditambahkan',
            message: $phmj->nama . ' berhasil ditambahkan ke daftar PHMJ.',
            icon:    '👤',
            url:     route('admin.phmj.index'),
        ));

        return redirect()->route('admin.phmj.index')
            ->with('success', 'Data PHMJ berhasil ditambahkan.');
    }

    public function edit(Phmj $phmj)
    {
        $jabatan = PhmjJabatan::all();

        return view('admin.phmj.edit', compact('phmj', 'jabatan'));
    }

    public function update(UpdatePhmjRequest $request, Phmj $phmj)
    {
        $data = $request->only([
            'nama', 'id_phmj_jabatan', 'periode_mulai', 'periode_selesai', 'deskripsi', 'status',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('phmj', 'public');
        }

        $phmj->update($data);

        Auth::user()->notify(new AdminNotification(
            title:   'Data PHMJ Diperbarui',
            message: $phmj->nama . ' berhasil diperbarui.',
            icon:    '👤',
            url:     route('admin.phmj.index'),
        ));

        return redirect()->route('admin.phmj.index')
            ->with('success', 'Data PHMJ berhasil diperbarui.');
    }

    public function destroy(Phmj $phmj)
    {
        $phmj->delete();

        return redirect()->route('admin.phmj.index')
            ->with('success', 'Data PHMJ berhasil dihapus.');
    }
}
