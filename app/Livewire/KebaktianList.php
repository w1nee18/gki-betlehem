<?php

namespace App\Livewire;

use App\Models\Kebaktian;
use App\Models\Kategorial;
use App\Models\Phmj;
use Livewire\Component;
use Livewire\WithPagination;

class KebaktianList extends Component
{
    use WithPagination;

    public string $search      = '';
    public string $sektorFilter = '';

    /** Lists untuk dropdown di modal — di-load sekali saat mount */
    public $kategorial = [];
    public $phmjList   = [];

    protected $queryString = [
        'search'       => ['except' => '', 'as' => 'q'],
        'sektorFilter' => ['except' => '', 'as' => 'sektor'],
    ];

    public function mount(): void
    {
        $this->sektorFilter = request()->query('sektor', '');
        $this->search       = request()->query('q', '');

        $this->kategorial = Kategorial::all();
        $this->phmjList   = Phmj::where('status', 'Aktif')->get();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSektorFilter(): void
    {
        $this->resetPage();
    }

    public function selectSektor(string $val): void
    {
        $this->sektorFilter = $val;
        $this->resetPage();
    }

    public function render()
    {
        $query = Kebaktian::with([
            'user',
            'kategorial',
            'detail',
            'petugasKebaktian.phmj', // eager load phmj untuk hindari N+1
        ]);

        if ($this->sektorFilter) {
            $query->where('sektor', $this->sektorFilter);
        }

        if ($this->search) {
            $term = $this->search;
            $query->where(function ($q) use ($term) {
                $q->where('deskripsi',         'like', "%{$term}%")
                  ->orWhere('tempat_kebaktian', 'like', "%{$term}%")
                  ->orWhere('sektor',           'like', "%{$term}%")
                  ->orWhereHas('kategorial', fn ($sub) =>
                      $sub->where('nama_kategorial', 'like', "%{$term}%")
                  );
            });
        }

        $kebaktian   = $query->orderBy('tanggal_kebaktian', 'desc')->paginate(10);
        $sektorList  = config('church.sektor');

        return view('livewire.kebaktian-list', compact('kebaktian', 'sektorList'));
    }
}
