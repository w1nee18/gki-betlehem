<?php

namespace App\Livewire;

use App\Models\Jemaat;
use App\Models\Sektor;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;
use Livewire\WithPagination;

class JemaatList extends Component
{
    use WithPagination;

    public string $search       = '';
    public string $sektorFilter = '';
    public string $statusFilter = '';

    public $sektorList = [];

    protected $queryString = [
        'search'       => ['except' => '', 'as' => 'q'],
        'sektorFilter' => ['except' => '', 'as' => 'sektor'],
        'statusFilter' => ['except' => '', 'as' => 'status'],
    ];

    public function mount(): void
    {
        $this->search       = request()->query('q', '');
        $this->sektorFilter = request()->query('sektor', '');
        $this->statusFilter = request()->query('status', '');
        $this->sektorList   = Cache::remember('sektor_all', 86400, function () {
            return Sektor::orderBy('nama_wilayah')->get();
        });
    }

    public function updatingSearch(): void       { $this->resetPage(); }
    public function updatingSektorFilter(): void { $this->resetPage(); }
    public function updatingStatusFilter(): void { $this->resetPage(); }

    public function render()
    {
        $query = Jemaat::with('sektor')->orderBy('nama');

        if ($this->sektorFilter) {
            $query->where('id_sektor', $this->sektorFilter);
        }

        if ($this->statusFilter) {
            $query->where('status_keanggotaan', $this->statusFilter);
        }

        if ($this->search) {
            $term = $this->search;
            $query->where(function ($q) use ($term) {
                $q->where('nama',  'like', "%{$term}%")
                  ->orWhere('nik', 'like', "%{$term}%")
                  ->orWhere('no_tlp', 'like', "%{$term}%")
                  ->orWhereHas('sektor', fn ($s) =>
                      $s->where('nama_wilayah', 'like', "%{$term}%")
                  );
            });
        }

        $jemaat = $query->paginate(10);

        return view('livewire.jemaat-list', compact('jemaat'));
    }
}
