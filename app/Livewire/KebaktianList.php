<?php

namespace App\Livewire;

use App\Models\Kebaktian;
use App\Models\Jemaat;
use App\Models\Kategorial;
use App\Models\Phmj;
use App\Models\Sektor;
use Illuminate\Support\Facades\Cache;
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

        $this->kategorial = Cache::remember('kategorial_all', 86400, function () {
            return Kategorial::all();
        });
        $this->phmjList   = Phmj::with('jabatan')->where('status', 'Aktif')->get();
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

    public function updateStatus(int $id, string $status): void
    {
        if (in_array($status, ['Terjadwal', 'Selesai'])) {
            Kebaktian::where('id', $id)->update(['status' => $status]);
            session()->flash('success', "Status kebaktian berhasil diubah menjadi {$status}.");
        }
    }

    public function render()
    {
        $query = Kebaktian::with([
            'user',
            'kategorial',
            'sektor',
            'jemaatTuanRumah.sektor',
            'detail',
            'petugasKebaktian.phmj',
            'keuangan',
        ]);

        if ($this->sektorFilter) {
            $query->where('id_sektor', $this->sektorFilter);
        }

        if ($this->search) {
            $term = $this->search;
            $query->where(function ($q) use ($term) {
                $q->where('deskripsi',         'like', "%{$term}%")
                  ->orWhere('tempat_kebaktian', 'like', "%{$term}%")
                  ->orWhereHas('sektor', fn ($sub) =>
                      $sub->where('nama_wilayah', 'like', "%{$term}%")
                  )
                  ->orWhereHas('kategorial', fn ($sub) =>
                      $sub->where('nama_kategorial', 'like', "%{$term}%")
                  );
            });
        }

        $kebaktian  = $query->orderBy('tanggal_kebaktian', 'desc')->paginate(10);
        
        $sektorList = Cache::remember('sektor_all', 86400, function () {
            return Sektor::orderBy('nama_wilayah')->get();
        });
        
        $jemaatList = Jemaat::where('status_keanggotaan', 'Aktif')->orderBy('nama')->with('sektor')->get();

        return view('livewire.kebaktian-list', compact('kebaktian', 'sektorList', 'jemaatList'));
    }
}
