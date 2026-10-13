<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreKegiatanRequest;
use App\Http\Requests\Admin\UpdateKegiatanRequest;
use App\Models\Kegiatan;
use App\Notifications\AdminNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class KegiatanController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status');

        $query = Kegiatan::withCount(['pendaftaran' => function ($q) {
            $q->where('status', 'Terdaftar');
        }])->orderBy('tanggal_mulai', 'desc');

        if ($status) {
            $query->where('status', $status);
        }

        $kegiatanList = $query->paginate(15)->withQueryString();

        $totalKegiatan  = Kegiatan::count();
        $totalDibuka    = Kegiatan::where('status', 'Pendaftaran Dibuka')->count();
        $totalSelesai   = Kegiatan::where('status', 'Selesai')->count();

        return view('admin.kegiatan.index', compact(
            'kegiatanList',
            'status',
            'totalKegiatan',
            'totalDibuka',
            'totalSelesai'
        ));
    }

    public function create()
    {
        return view('admin.kegiatan.create');
    }

    public function store(StoreKegiatanRequest $request)
    {
        $data = $request->validated();
        $data['id_user'] = Auth::id();

        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('kegiatan', 'public');
        }

        $kegiatan = Kegiatan::create($data);

        Auth::user()->notify(new AdminNotification(
            title:   'Kegiatan Berhasil Ditambahkan',
            message: 'Kegiatan "' . $kegiatan->nama_kegiatan . '" telah berhasil dibuat dan otomatis tampil di halaman depan serta portal jemaat.',
            icon:    '📅',
            url:     route('admin.kegiatan.index'),
        ));

        return redirect()->route('admin.kegiatan.index')
            ->with('success', 'Kegiatan "' . $kegiatan->nama_kegiatan . '" berhasil ditambahkan dan langsung aktif di agenda gereja.');
    }

    public function show(Kegiatan $kegiatan)
    {
        $kegiatan->load(['pendaftaran.jemaat.sektor', 'user']);
        $pesertaList = $kegiatan->pendaftaran()
            ->with('jemaat.sektor')
            ->orderBy('tanggal_daftar', 'desc')
            ->get();

        return view('admin.kegiatan.show', compact('kegiatan', 'pesertaList'));
    }

    public function edit(Kegiatan $kegiatan)
    {
        return view('admin.kegiatan.edit', compact('kegiatan'));
    }

    public function update(UpdateKegiatanRequest $request, Kegiatan $kegiatan)
    {
        $data = $request->validated();

        if ($request->hasFile('poster')) {
            if ($kegiatan->poster && Storage::disk('public')->exists($kegiatan->poster)) {
                Storage::disk('public')->delete($kegiatan->poster);
            }
            $data['poster'] = $request->file('poster')->store('kegiatan', 'public');
        }

        $kegiatan->update($data);

        Auth::user()->notify(new AdminNotification(
            title:   'Kegiatan Diperbarui',
            message: 'Informasi kegiatan "' . $kegiatan->nama_kegiatan . '" telah berhasil diperbarui.',
            icon:    '✏️',
            url:     route('admin.kegiatan.index'),
        ));

        return redirect()->route('admin.kegiatan.index')
            ->with('success', 'Kegiatan "' . $kegiatan->nama_kegiatan . '" berhasil diperbarui.');
    }

    public function destroy(Kegiatan $kegiatan)
    {
        $namaKegiatan = $kegiatan->nama_kegiatan;

        if ($kegiatan->poster && Storage::disk('public')->exists($kegiatan->poster)) {
            Storage::disk('public')->delete($kegiatan->poster);
        }

        $kegiatan->delete();

        return redirect()->route('admin.kegiatan.index')
            ->with('success', 'Kegiatan "' . $namaKegiatan . '" berhasil dihapus dari agenda.');
    }
}
