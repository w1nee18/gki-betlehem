<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreKontenRequest;
use App\Http\Requests\Admin\UpdateKontenRequest;
use App\Models\Konten;
use App\Notifications\AdminNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class KontenController extends Controller
{
    public function index(Request $request)
    {
        $jenis      = $request->query('jenis');
        $q          = $request->query('q');
        $jenisKonten = config('church.jenis_konten');

        $query = Konten::with('user')->orderBy('created_at', 'desc');

        if ($jenis && in_array($jenis, $jenisKonten)) {
            $query->where('jenis_konten', $jenis);
        }

        if ($q) {
            $query->where(function ($query) use ($q) {
                $query->where('judul_konten', 'like', "%{$q}%")
                      ->orWhere('deskripsi',  'like', "%{$q}%");
            });
        }

        $konten = $query->paginate(10)->withQueryString();

        return view('admin.konten.index', compact('konten', 'jenis', 'jenisKonten', 'q'));
    }

    public function create()
    {
        $jenisKonten = config('church.jenis_konten');

        return view('admin.konten.create', compact('jenisKonten'));
    }

    public function store(StoreKontenRequest $request)
    {
        $data             = $request->only(['jenis_konten', 'judul_konten', 'deskripsi', 'tanggal_konten', 'status']);
        $data['id_user']  = Auth::id();

        if ($request->hasFile('dokumen')) {
            $folder         = $this->getDokumenFolder($request->jenis_konten);
            $data['dokumen'] = $request->file('dokumen')->store($folder, 'public');
        }

        $konten = Konten::create($data);

        Auth::user()->notify(new AdminNotification(
            title:   'Publikasi Konten Ditambahkan',
            message: '"' . $konten->judul_konten . '" berhasil ditambahkan.',
            icon:    '📄',
            url:     route('admin.konten.index'),
        ));

        return redirect()->route('admin.konten.index', ['jenis' => $request->jenis_konten])
            ->with('success', 'Konten berhasil ditambahkan.');
    }

    public function edit(Konten $konten)
    {
        $jenisKonten = config('church.jenis_konten');

        return view('admin.konten.edit', compact('konten', 'jenisKonten'));
    }

    public function update(UpdateKontenRequest $request, Konten $konten)
    {
        $data = $request->only(['jenis_konten', 'judul_konten', 'deskripsi', 'tanggal_konten', 'status']);

        if ($request->hasFile('dokumen')) {
            // Hapus file lama jika ada
            if ($konten->dokumen && Storage::disk('public')->exists($konten->dokumen)) {
                Storage::disk('public')->delete($konten->dokumen);
            }

            $folder          = $this->getDokumenFolder($request->jenis_konten);
            $data['dokumen'] = $request->file('dokumen')->store($folder, 'public');
        }

        $konten->update($data);

        Auth::user()->notify(new AdminNotification(
            title:   'Publikasi Konten Diperbarui',
            message: '"' . $konten->judul_konten . '" berhasil diperbarui.',
            icon:    '📄',
            url:     route('admin.konten.index'),
        ));

        return redirect()->route('admin.konten.index', ['jenis' => $konten->jenis_konten])
            ->with('success', 'Konten berhasil diperbarui.');
    }

    public function destroy(Konten $konten)
    {
        $jenis = $konten->jenis_konten;

        if ($konten->dokumen && Storage::disk('public')->exists($konten->dokumen)) {
            Storage::disk('public')->delete($konten->dokumen);
        }

        $konten->delete();

        return redirect()->route('admin.konten.index', ['jenis' => $jenis])
            ->with('success', 'Konten berhasil dihapus.');
    }

    public function updateStatus(Request $request, Konten $konten)
    {
        $request->validate([
            'status' => 'required|in:draft,publish',
        ]);

        $konten->update(['status' => $request->status]);

        Auth::user()->notify(new AdminNotification(
            title:   'Status Konten Diperbarui',
            message: 'Status "' . $konten->judul_konten . '" diubah menjadi ' . ucfirst($konten->status) . '.',
            icon:    '🔄',
            url:     route('admin.konten.index'),
        ));

        return response()->json([
            'success' => true,
            'message' => 'Status "' . $konten->judul_konten . '" berhasil diubah menjadi ' . ucfirst($konten->status) . '.',
            'status'  => $konten->status,
        ]);
    }

    // ──────────────────────────────────────────────────────────────
    // PRIVATE HELPERS
    // ──────────────────────────────────────────────────────────────

    /**
     * Tentukan subfolder storage berdasarkan jenis konten.
     */
    private function getDokumenFolder(string $jenisKonten): string
    {
        return match ($jenisKonten) {
            'Warta Jemaat'     => 'konten/warta-jemaat',
            'Tata Ibadah'      => 'konten/tata-ibadah',
            'Kegiatan'         => 'konten/kegiatan',
            'Formulir Lainnya' => 'konten/formulir',
            'Berita'           => 'konten/berita',
            default            => 'konten/lainnya',
        };
    }
}
