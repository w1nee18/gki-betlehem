<?php

namespace App\Livewire;

use App\Models\Kebaktian;
use App\Models\Sektor;
use App\Services\LaporanKebaktianService;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;
use Livewire\WithPagination;

class LaporanKebaktian extends Component
{
    use WithPagination;

    // ──────────────────────────────────────────────────────────────
    // FILTER PROPERTIES
    // ──────────────────────────────────────────────────────────────

    /** Tanggal mulai (Y-m-d atau '' jika kosong) */
    public string $dateStart = '';

    /** Tanggal selesai (Y-m-d atau '' jika kosong) */
    public string $dateEnd = '';

    /**
     * Filter sektor:
     *   ''    → initial (query tidak berjalan)
     *   'ALL' → semua sektor
     *   'Betania', dll → sektor spesifik
     */
    public string $sektorFilter = 'ALL';

    /** Daftar sektor dari config — diisi saat mount */
    public array $sektorList = [];

    // ──────────────────────────────────────────────────────────────
    // LIFECYCLE
    // ──────────────────────────────────────────────────────────────

    public function mount(): void
    {
        $this->sektorList = Cache::remember('sektor_all', 86400, function () {
            return Sektor::orderBy('nama_wilayah')->get();
        })->toArray();
    }

    public function updatingDateStart(): void    { $this->resetPage(); }
    public function updatingDateEnd(): void      { $this->resetPage(); }
    public function updatingSektorFilter(): void { $this->resetPage(); }

    // ──────────────────────────────────────────────────────────────
    // HELPERS
    // ──────────────────────────────────────────────────────────────

    /**
     * Apakah setidaknya satu filter aktif.
     * Jika tidak ada → empty state, query tidak dijalankan.
     */
    public function hasFilter(): bool
    {
        return $this->dateStart !== ''
            || $this->dateEnd   !== ''
            || $this->sektorFilter !== '';
    }

    // ──────────────────────────────────────────────────────────────
    // RENDER
    // ──────────────────────────────────────────────────────────────

    public function render()
    {
        /** @var LaporanKebaktianService $service */
        $service = app(LaporanKebaktianService::class);

        $emptyStats = [
            'total_kebaktian'   => 0,
            'total_jemaat'      => 0,
            'total_persembahan' => 0,
        ];

        // Belum ada filter → tampilkan empty state
        if (!$this->hasFilter()) {
            return view('livewire.laporan-kebaktian', [
                'kebaktian' => null,
                'stats'     => $emptyStats,
                'pdfUrl'    => route('admin.laporan.kebaktian.pdf'),
                'hasFilter' => false,
            ]);
        }

        [$start, $end] = $service->parseDates($this->dateStart, $this->dateEnd);

        // Statistik agregat — single query
        $stats = $service->getStats($start, $end, $this->sektorFilter);

        // Data tabel — paginated + eager loading
        $kebaktianQuery = Kebaktian::select([
                'id', 'tanggal_kebaktian', 'id_kategorial', 'tempat_kebaktian', 'id_sektor',
            ])
            ->with([
                'kategorial:id,nama_kategorial',
                'sektor:id,nama_wilayah',
                'detail:id_kebaktian,total_jemaat,persembahan',
            ])
            ->orderBy('tanggal_kebaktian', 'desc');

        $service->applyFilters($kebaktianQuery, $start, $end, $this->sektorFilter);

        $kebaktian = $kebaktianQuery->paginate(15);

        return view('livewire.laporan-kebaktian', [
            'kebaktian' => $kebaktian,
            'stats'     => $stats,
            'pdfUrl'    => $service->buildPdfUrl($this->dateStart, $this->dateEnd, $this->sektorFilter),
            'hasFilter' => true,
        ]);
    }
}
