<?php

namespace App\Http\Controllers\Jemaat;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePermohonanDoaRequest;
use App\Models\PermohonanDoa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PermohonanDoaController extends Controller
{
    /**
     * Riwayat permohonan doa yang diajukan oleh jemaat login.
     */
    public function index()
    {
        $jemaat = Auth::user()->jemaat;
        if (!$jemaat) {
            return redirect()->route('jemaat.status');
        }

        $doaList = PermohonanDoa::where('id_jemaat', $jemaat->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('pages.jemaat.permohonan-doa.index', compact('doaList', 'jemaat'));
    }

    /**
     * Form kirim pokok doa baru.
     */
    public function create()
    {
        $jemaat = Auth::user()->jemaat;

        return view('pages.jemaat.permohonan-doa.create', compact('jemaat'));
    }

    /**
     * Simpan permohonan doa.
     */
    public function store(StorePermohonanDoaRequest $request)
    {
        $jemaat = Auth::user()->jemaat;
        if (!$jemaat) {
            abort(403);
        }

        $validated = $request->validated();

        PermohonanDoa::create([
            'id_jemaat'         => $jemaat->id,
            'is_anonim'         => $request->boolean('is_anonim'),
            'kategori'          => $validated['kategori'] ?? 'Umum',
            'isi_permohonan'    => $validated['isi_permohonan'],
            'status'            => 'Baru',
            'is_publik'         => $request->boolean('is_publik'),
            'tanggal_pengajuan' => now(),
        ]);

        return redirect()->route('jemaat.permohonan-doa.index')
            ->with('success', 'Permohonan doa Anda telah berhasil dikirim ke Majelis & Tim Doa Jemaat GKI Betlehem.');
    }
}
