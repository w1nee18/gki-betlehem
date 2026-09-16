<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PermohonanDoa;
use Illuminate\Http\Request;

class PermohonanDoaController extends Controller
{
    public function index(Request $request)
    {
        $status   = $request->input('status');
        $kategori = $request->input('kategori');

        $query = PermohonanDoa::with('jemaat.sektor')
            ->orderBy('created_at', 'desc');

        if ($status) {
            $query->where('status', $status);
        }
        if ($kategori) {
            $query->where('kategori', $kategori);
        }

        $doaList = $query->paginate(15)->withQueryString();

        $totalBaru = PermohonanDoa::where('status', 'Baru')->count();
        $totalDidoakan = PermohonanDoa::where('status', 'Didoakan')->count();
        $totalSelesai = PermohonanDoa::where('status', 'Selesai')->count();

        $kategoriList = PermohonanDoa::select('kategori')
            ->whereNotNull('kategori')
            ->distinct()
            ->pluck('kategori');

        return view('admin.permohonan-doa.index', compact(
            'doaList',
            'status',
            'kategori',
            'totalBaru',
            'totalDidoakan',
            'totalSelesai',
            'kategoriList'
        ));
    }

    public function updateStatus(Request $request, PermohonanDoa $permohonanDoa)
    {
        $request->validate([
            'status' => 'required|in:Baru,Didoakan,Selesai',
        ]);

        $permohonanDoa->update(['status' => $request->status]);

        return back()->with('success', "Status permohonan doa berhasil diperbarui menjadi '{$request->status}'.");
    }

    public function togglePublik(Request $request, PermohonanDoa $permohonanDoa)
    {
        $permohonanDoa->update([
            'is_publik' => !$permohonanDoa->is_publik,
        ]);

        $statusLabel = $permohonanDoa->is_publik ? 'ditampilkan ke Pokok Doa Publik' : 'disembunyikan dari Publik';

        return back()->with('success', "Permohonan doa berhasil {$statusLabel}.");
    }

    public function destroy(PermohonanDoa $permohonanDoa)
    {
        $permohonanDoa->delete();

        return back()->with('success', 'Data permohonan doa berhasil dihapus.');
    }
}
