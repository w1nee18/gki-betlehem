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

    public string $search = '';
    public string $sektorFilter = '';

    // Lists for select dropdowns in modals
    public $kategorial = [];
    public $phmjList = [];

    protected $queryString = [
        'search' => ['except' => '', 'as' => 'q'],
        'sektorFilter' => ['except' => '', 'as' => 'sektor'],
    ];

    public function mount()
    {
        $this->sektorFilter = request()->query('sektor', '');
        $this->search = request()->query('q', '');
        
        $this->kategorial = Kategorial::all();
        $this->phmjList = Phmj::where('status', 'Aktif')->get();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingSektorFilter()
    {
        $this->resetPage();
    }

    public function selectSektor($val)
    {
        $this->sektorFilter = $val;
        $this->resetPage();
    }

    public function render()
    {
        $query = Kebaktian::with(['user', 'kategorial', 'detail', 'petugasKebaktian']);

        if ($this->sektorFilter) {
            $query->where('sektor', $this->sektorFilter);
        }

        if ($this->search) {
            $query->where(function($q) {
                $q->where('deskripsi', 'like', '%' . $this->search . '%')
                  ->orWhere('tempat_kebaktian', 'like', '%' . $this->search . '%')
                  ->orWhere('sektor', 'like', '%' . $this->search . '%')
                  ->orWhereHas('kategorial', function($subQ) {
                      $subQ->where('nama_kategorial', 'like', '%' . $this->search . '%');
                  });
            });
        }

        $kebaktian = $query->orderBy('tanggal_kebaktian', 'desc')->paginate(10);

        return view('livewire.kebaktian-list', compact('kebaktian'));
    }
}
