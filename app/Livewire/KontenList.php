<?php

namespace App\Livewire;

use App\Models\Konten;
use Livewire\Component;
use Livewire\WithPagination;

class KontenList extends Component
{
    use WithPagination;

    public string $search = '';
    public string $jenis  = '';

    /** Daftar jenis konten dari config — di-load saat mount */
    public array $jenisKonten = [];

    protected $queryString = [
        'search' => ['except' => '', 'as' => 'q'],
        'jenis'  => ['except' => ''],
    ];

    public function mount(): void
    {
        $this->jenis      = request()->query('jenis', '');
        $this->search     = request()->query('q', '');
        $this->jenisKonten = config('church.jenis_konten');
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingJenis(): void
    {
        $this->resetPage();
    }

    public function selectJenis(string $val): void
    {
        $this->jenis = $val;
        $this->resetPage();
    }

    public function render()
    {
        $query = Konten::with('user')->orderBy('created_at', 'desc');

        if ($this->jenis) {
            $query->where('jenis_konten', $this->jenis);
        }

        if ($this->search) {
            $term = $this->search;
            $query->where(function ($q) use ($term) {
                $q->where('judul_konten', 'like', "%{$term}%")
                  ->orWhere('deskripsi',  'like', "%{$term}%");
            });
        }

        $konten = $query->paginate(10);

        return view('livewire.konten-list', compact('konten'));
    }
}
