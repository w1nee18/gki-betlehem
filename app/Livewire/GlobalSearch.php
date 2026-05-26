<?php

namespace App\Livewire;

use App\Models\Kategorial;
use App\Models\Kebaktian;
use App\Models\Konten;
use App\Models\Phmj;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Component;

class GlobalSearch extends Component
{
    /** Kata kunci pencarian yang di-bind ke input */
    public string $search = '';

    /**
     * Computed property — otomatis re-compute saat $search berubah.
     * Debounce dihandle oleh wire:model.live.debounce.400ms di view.
     */
    #[Computed]
    public function results(): array
    {
        // Minimal 2 karakter sebelum search dimulai
        if (strlen(trim($this->search)) < 2) {
            return [];
        }

        $keyword = '%' . trim($this->search) . '%';
        $results = [];

        // --- Publikasi Konten ---
        $konten = Konten::where('judul_konten', 'like', $keyword)
            ->orWhere('jenis_konten', 'like', $keyword)
            ->orderBy('created_at', 'desc')
            ->limit(4)
            ->get(['id', 'judul_konten', 'jenis_konten', 'status']);

        foreach ($konten as $item) {
            $results[] = [
                'icon'     => '📄',
                'category' => 'Publikasi Konten',
                'title'    => $item->judul_konten,
                'subtitle' => $item->jenis_konten . ' · ' . ucfirst($item->status),
                'url'      => route('admin.konten.index'),
            ];
        }

        // --- Jadwal Kebaktian ---
        $kebaktian = Kebaktian::with('kategorial')
            ->where('deskripsi', 'like', $keyword)
            ->orWhere('tempat_kebaktian', 'like', $keyword)
            ->orWhere('sektor', 'like', $keyword)
            ->orderBy('tanggal_kebaktian', 'desc')
            ->limit(3)
            ->get();

        foreach ($kebaktian as $item) {
            $results[] = [
                'icon'     => '⛪',
                'category' => 'Jadwal Kebaktian',
                'title'    => $item->deskripsi ?? ('Kebaktian ' . $item->sektor),
                'subtitle' => $item->tempat_kebaktian . ' · ' . ($item->tanggal_kebaktian ? $item->tanggal_kebaktian->format('d M Y') : ''),
                'url'      => route('admin.kebaktian.index'),
            ];
        }

        // --- Data PHMJ ---
        $phmj = Phmj::with('jabatan')
            ->where('nama', 'like', $keyword)
            ->orWhereHas('jabatan', fn($q) => $q->where('nama_jabatan', 'like', $keyword))
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();

        foreach ($phmj as $item) {
            $results[] = [
                'icon'     => '👤',
                'category' => 'Data PHMJ',
                'title'    => $item->nama,
                'subtitle' => optional($item->jabatan)->nama_jabatan ?? '' . ' · ' . ucfirst($item->status ?? ''),
                'url'      => route('admin.phmj.index'),
            ];
        }

        // --- Kategorial ---
        $kategorial = Kategorial::where('nama_kategorial', 'like', $keyword)
            ->orWhere('deskripsi', 'like', $keyword)
            ->limit(3)
            ->get(['id', 'nama_kategorial', 'deskripsi']);

        foreach ($kategorial as $item) {
            $results[] = [
                'icon'     => '📂',
                'category' => 'Kategorial',
                'title'    => $item->nama_kategorial,
                'subtitle' => $item->deskripsi ? Str::limit($item->deskripsi, 50) : 'Kategorial kebaktian',
                'url'      => route('admin.kategorial.index'),
            ];
        }

        return $results;
    }

    public function render()
    {
        return view('livewire.global-search');
    }
}
