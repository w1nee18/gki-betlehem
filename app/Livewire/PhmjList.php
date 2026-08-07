<?php

namespace App\Livewire;

use App\Models\Phmj;
use App\Models\PhmjJabatan;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;
use Livewire\WithPagination;

class PhmjList extends Component
{
    use WithPagination;

    public string $search = '';

    // List for select dropdowns in modals
    public $jabatan = [];

    protected $queryString = [
        'search' => ['except' => '', 'as' => 'q'],
    ];

    public function mount()
    {
        $this->search = request()->query('q', '');
        $this->jabatan = Cache::remember('phmj_jabatan_all', 86400, function () {
            return PhmjJabatan::all();
        });
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Phmj::with('jabatan')->orderBy('created_at', 'desc');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('nama', 'like', '%' . $this->search . '%')
                  ->orWhereHas('jabatan', function ($sub) {
                      $sub->where('nama_jabatan', 'like', '%' . $this->search . '%');
                  });
            });
        }

        $phmj = $query->paginate(10);

        return view('livewire.phmj-list', compact('phmj'));
    }
}
