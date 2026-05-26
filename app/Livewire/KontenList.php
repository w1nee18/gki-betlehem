<?php

namespace App\Livewire;

use App\Models\Konten;
use Livewire\Component;
use Livewire\WithPagination;

class KontenList extends Component
{
    use WithPagination;

    public string $search = '';
    public string $jenis = '';
    
    public array $jenisKonten = [];

    // Livewire 3 query string binding
    protected $queryString = [
        'search' => ['except' => '', 'as' => 'q'],
        'jenis' => ['except' => ''],
    ];

    public function mount()
    {
        // Load initial filter and search states from request query
        $this->jenis = request()->query('jenis', '');
        $this->search = request()->query('q', '');
        
        $this->jenisKonten = [
            'Warta Jemaat',
            'Tata Ibadah',
            'Kegiatan',
            'Formulir Lainnya',
            'Berita',
        ];
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingJenis()
    {
        $this->resetPage();
    }

    public function selectJenis($val)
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
            $query->where(function($q) {
                $q->where('judul_konten', 'like', '%' . $this->search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $this->search . '%');
            });
        }

        $konten = $query->paginate(10);

        return view('livewire.konten-list', compact('konten'));
    }
}
