<?php

namespace App\Livewire;

use App\Models\Sektor;
use Livewire\Component;
use Livewire\WithPagination;

class SektorList extends Component
{
    use WithPagination;

    public string $search = '';

    protected $queryString = [
        'search' => ['except' => '', 'as' => 'q'],
    ];

    public function mount(): void
    {
        $this->search = request()->query('q', '');
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Sektor::withCount('jemaat')->orderBy('nama_wilayah');

        if ($this->search) {
            $query->where('nama_wilayah', 'like', '%' . $this->search . '%')
                  ->orWhere('kategori_wilayah', 'like', '%' . $this->search . '%');
        }

        $sektor = $query->paginate(10);

        return view('livewire.sektor-list', compact('sektor'));
    }
}
