<?php

namespace App\Livewire;

use App\Models\Kebaktian;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class LaporanKebaktian extends Component
{
    use WithPagination;

    // ──────────────────────────────────────────────────────────────
    // FILTER PROPERTIES
    // ──────────────────────────────────────────────────────────────

    /** Tanggal mulai (format: Y-m-d dari Flatpickr, atau '' jika kosong) */
    public string $dateStart = '';

    /** Tanggal selesai (format: Y-m-d dari Flatpickr, atau '' jika kosong) */
    public string $dateEnd = '';

    /**
     * Filter sektor:
     *   ''    → Pilih Sektor (initial state — query TIDAK berjalan)
     *   'ALL' → Semua Sektor (query berjalan tanpa filter sektor)
     *   'Betania', 'Silo', dll → sektor spesifik
     */
    public string $sektorFilter = 'ALL';

    /** Daftar sektor yang tersedia */
    public array $sektorList = ['Betania', 'Galilea', 'Moria', 'Kalvari', 'Sikhem'];

    // ──────────────────────────────────────────────────────────────
    // LIFECYCLE HOOKS — reset pagination saat filter berubah
    // ──────────────────────────────────────────────────────────────

    public function updatingDateStart(): void    { $this->resetPage(); }
    public function updatingDateEnd(): void      { $this->resetPage(); }
    public function updatingSektorFilter(): void { $this->resetPage(); }

    // ──────────────────────────────────────────────────────────────
    // HELPERS
    // ──────────────────────────────────────────────────────────────

    /**
     * Apakah ada setidaknya satu filter aktif.
     * Jika tidak ada → halaman menampilkan empty state, query tidak berjalan.
     */
    public function hasFilter(): bool
    {
        return $this->dateStart !== ''
            || $this->dateEnd   !== ''
            || $this->sektorFilter !== '';
    }

    /**
     * Parse dateStart dan dateEnd ke Carbon instances.
     * Return [Carbon|null $start, Carbon|null $end]
     */
    protected function parsedDates(): array
    {
        $start = $end = null;

        try {
            if ($this->dateStart !== '') {
                $start = Carbon::createFromFormat('Y-m-d', $this->dateStart)->startOfDay();
            }
        } catch (\Exception $e) { /* abaikan format tidak valid */ }

        try {
            if ($this->dateEnd !== '') {
                $end = Carbon::createFromFormat('Y-m-d', $this->dateEnd)->endOfDay();
            }
        } catch (\Exception $e) { /* abaikan format tidak valid */ }

        return [$start, $end];
    }

    /**
     * Terapkan filter tanggal dan sektor ke query builder.
     * Mendukung: hanya start, hanya end, keduanya, atau tanpa filter tanggal.
     *
     * @param \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Query\Builder $query
     */
    protected function applyFilters($query, ?Carbon $start, ?Carbon $end): void
    {
        // Filter tanggal
        if ($start && $end) {
            $query->whereBetween('tanggal_kebaktian', [$start, $end]);
        } elseif ($start) {
            $query->where('tanggal_kebaktian', '>=', $start);
        } elseif ($end) {
            $query->where('tanggal_kebaktian', '<=', $end);
        }

        // Filter sektor — skip jika 'ALL' atau kosong
        if ($this->sektorFilter !== '' && $this->sektorFilter !== 'ALL') {
            $query->where('sektor', $this->sektorFilter);
        }
    }

    /**
     * Sama seperti applyFilters() tetapi untuk DB::table (dengan prefix tabel).
     */
    protected function applyFiltersRaw($query, ?Carbon $start, ?Carbon $end): void
    {
        if ($start && $end) {
            $query->whereBetween('kebaktian.tanggal_kebaktian', [$start, $end]);
        } elseif ($start) {
            $query->where('kebaktian.tanggal_kebaktian', '>=', $start);
        } elseif ($end) {
            $query->where('kebaktian.tanggal_kebaktian', '<=', $end);
        }

        if ($this->sektorFilter !== '' && $this->sektorFilter !== 'ALL') {
            $query->where('kebaktian.sektor', $this->sektorFilter);
        }
    }

    /**
     * Build URL export PDF dengan filter aktif sebagai query string.
     */
    public function buildPdfUrl(): string
    {
        $params = [];

        if ($this->dateStart !== '') $params['date_start'] = $this->dateStart;
        if ($this->dateEnd   !== '') $params['date_end']   = $this->dateEnd;

        // Sektor: hanya kirim jika bukan 'ALL' dan bukan kosong
        if ($this->sektorFilter !== '' && $this->sektorFilter !== 'ALL') {
            $params['sektor'] = $this->sektorFilter;
        }

        return route('admin.laporan.kebaktian.pdf', $params);
    }

    // ──────────────────────────────────────────────────────────────
    // RENDER
    // ──────────────────────────────────────────────────────────────

    public function render()
    {
        $emptyStats = [
            'total_kebaktian'   => 0,
            'total_jemaat'      => 0,
            'total_persembahan' => 0,
        ];

        // ── Belum ada filter → tampilkan empty state, tidak query DB ──
        if (!$this->hasFilter()) {
            return view('livewire.laporan-kebaktian', [
                'kebaktian' => null,
                'stats'     => $emptyStats,
                'pdfUrl'    => route('admin.laporan.kebaktian.pdf'),
                'hasFilter' => false,
            ]);
        }

        [$start, $end] = $this->parsedDates();

        // ── STATISTIK: Single aggregate SQL query — sangat efisien ──
        $statsRow = DB::table('kebaktian')
            ->leftJoin('kebaktian_detail', 'kebaktian.id', '=', 'kebaktian_detail.id_kebaktian')
            ->tap(fn ($q) => $this->applyFiltersRaw($q, $start, $end))
            ->selectRaw('
                COUNT(kebaktian.id)                              AS total_kebaktian,
                COALESCE(SUM(kebaktian_detail.total_jemaat), 0) AS total_jemaat,
                COALESCE(SUM(kebaktian_detail.persembahan),  0) AS total_persembahan
            ')
            ->first();

        $stats = [
            'total_kebaktian'   => (int)   ($statsRow->total_kebaktian   ?? 0),
            'total_jemaat'      => (int)   ($statsRow->total_jemaat      ?? 0),
            'total_persembahan' => (float) ($statsRow->total_persembahan ?? 0),
        ];

        // ── TABEL: Paginated query dengan eager loading (N+1 proof) ──
        $kebaktianQuery = Kebaktian::select([
                'id',
                'tanggal_kebaktian',
                'id_kategorial',
                'tempat_kebaktian',
                'sektor',
            ])
            ->with([
                'kategorial:id,nama_kategorial',
                'detail:id_kebaktian,total_jemaat,persembahan',
            ])
            ->tap(fn ($q) => $this->applyFilters($q, $start, $end))
            ->orderBy('tanggal_kebaktian', 'desc');

        $kebaktian = $kebaktianQuery->paginate(15);

        return view('livewire.laporan-kebaktian', [
            'kebaktian' => $kebaktian,
            'stats'     => $stats,
            'pdfUrl'    => $this->buildPdfUrl(),
            'hasFilter' => true,
        ]);
    }
}
