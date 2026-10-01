<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PermohonanDoa;
use Illuminate\Http\Request;

class PermohonanDoaController extends Controller
{
    public function index()
    {
        $doaList = PermohonanDoa::orderBy('tanggal_pengajuan', 'desc')->paginate(20);

        return view('admin.permohonan-doa.index', compact('doaList'));
    }

    public function destroy(PermohonanDoa $permohonanDoa)
    {
        $permohonanDoa->delete();

        return back()->with('success', 'Pokok permohonan doa berhasil dihapus.');
    }
}
