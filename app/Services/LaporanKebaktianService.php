<?php

namespace App\Services;

use App\Models\Kebaktian;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LaporanKebaktianService
{
    // ──────────────────────────────────────────────────────────────
    // DATE PARSING
    // ──────────────────────────────────────────────────────────────

    /**
     * Parse sepasang string tanggal (Y-m-d) menjadi Carbon instances.
     *
     * @return array{0: Carbon|null, 1: Carbon|null}
     */
    public function parseDates(string $startRaw, string $endRaw): array
    {
        $start = $end = null;

        try {
            if ($startRaw !== '') {
                $start = Carbon::createFromFormat('Y-m-d', $startRaw)->startOfDay();
            }
        } catch (\Exception) { /* format tidak valid — abaikan */ }

        try {
            if ($endRaw !== '') {
                $end = Carbon::createFromFormat('Y-m-d', $endRaw)->endOfDay();
            }
        } catch (\Exception) { /* format tidak valid — abaikan */ }

        return [$start, $end];
    }

    // ──────────────────────────────────────────────────────────────
    // QUERY HELPERS
    // ──────────────────────────────────────────────────────────────

    /**
     * Terapkan filter tanggal & sektor ke Eloquent query builder.
     */
    public function applyFilters(
        \Illuminate\Database\Eloquent\Builder $query,
        ?Carbon $start,
        ?Carbon $end,
        string $sektor = ''
    ): void {
        $this->applyDateFilter($query, $start, $end);

        if ($sektor !== '' && $sektor !== 'ALL') {
            $query->where('id_sektor', (int) $sektor);
        }
    }

    /**
     * Terapkan filter tanggal & sektor ke DB::table (raw) query builder,
     * dengan prefix nama tabel `kebaktian.`.
     */
    public function applyFiltersRaw(
        \Illuminate\Database\Query\Builder $query,
        ?Carbon $start,
        ?Carbon $end,
        string $sektor = ''
    ): void {
        $this->applyDateFilterRaw($query, $start, $end);

        if ($sektor !== '' && $sektor !== 'ALL') {
            $query->where('kebaktian.id_sektor', (int) $sektor);
        }
    }

    // ──────────────────────────────────────────────────────────────
    // STATISTIK
    // ──────────────────────────────────────────────────────────────

    /**
     * Hitung statistik agregat (jumlah kebaktian, total jemaat, total persembahan)
     * dengan single SQL query yang efisien.
     *
     * @return array{total_kebaktian: int, total_jemaat: int, total_persembahan: float}
     */
    public function getStats(?Carbon $start, ?Carbon $end, string $sektor = ''): array
    {
        $row = DB::table('kebaktian')
            ->leftJoin('kebaktian_detail', 'kebaktian.id', '=', 'kebaktian_detail.id_kebaktian')
            ->tap(fn ($q) => $this->applyFiltersRaw($q, $start, $end, $sektor))
            ->selectRaw('
                COUNT(kebaktian.id)                              AS total_kebaktian,
                COALESCE(SUM(kebaktian_detail.total_jemaat), 0) AS total_jemaat,
                COALESCE(SUM(COALESCE((SELECT SUM(jumlah) FROM keuangan WHERE keuangan.id_kebaktian = kebaktian.id), kebaktian_detail.persembahan, 0)), 0) AS total_persembahan
            ')
            ->first();

        return [
            'total_kebaktian'   => (int)   ($row->total_kebaktian   ?? 0),
            'total_jemaat'      => (int)   ($row->total_jemaat      ?? 0),
            'total_persembahan' => (float) ($row->total_persembahan ?? 0),
        ];
    }

    /**
     * Hitung statistik lengkap untuk PDF (termasuk breakdown pria/wanita/anak).
     *
     * @return array{total_jemaat: int, total_pria: int, total_wanita: int, total_anak: int, total_persembahan: float}
     */
    public function getStatsForPdf(?Carbon $start, ?Carbon $end, string $sektor = ''): array
    {
        $row = DB::table('kebaktian')
            ->leftJoin('kebaktian_detail', 'kebaktian.id', '=', 'kebaktian_detail.id_kebaktian')
            ->tap(fn ($q) => $this->applyFiltersRaw($q, $start, $end, $sektor))
            ->selectRaw('
                COALESCE(SUM(kebaktian_detail.total_jemaat),  0) AS total_jemaat,
                COALESCE(SUM(kebaktian_detail.jumlah_pria),   0) AS total_pria,
                COALESCE(SUM(kebaktian_detail.jumlah_wanita), 0) AS total_wanita,
                COALESCE(SUM(kebaktian_detail.jumlah_anak),   0) AS total_anak,
                COALESCE(SUM(COALESCE((SELECT SUM(jumlah) FROM keuangan WHERE keuangan.id_kebaktian = kebaktian.id), kebaktian_detail.persembahan, 0)), 0) AS total_persembahan
            ')
            ->first();

        return [
            'total_jemaat'      => (int)   ($row->total_jemaat      ?? 0),
            'total_pria'        => (int)   ($row->total_pria        ?? 0),
            'total_wanita'      => (int)   ($row->total_wanita      ?? 0),
            'total_anak'        => (int)   ($row->total_anak        ?? 0),
            'total_persembahan' => (float) ($row->total_persembahan ?? 0),
        ];
    }

    // ──────────────────────────────────────────────────────────────
    // LABEL HELPERS
    // ──────────────────────────────────────────────────────────────

    /**
     * Bangun label periode yang human-readable untuk tampilan PDF/header.
     */
    public function buildPeriodeLabel(?Carbon $start, ?Carbon $end): string
    {
        if (!$start && !$end) {
            return 'Semua Periode';
        }

        $fmt = fn (Carbon $d) => $d->locale('id')->translatedFormat('d F Y');

        if ($start && $end) {
            return $fmt($start) . ' s/d ' . $fmt($end);
        }

        return $start
            ? 'Mulai ' . $fmt($start)
            : 'Sampai ' . $fmt($end);
    }

    /**
     * Bangun URL export PDF dengan parameter filter aktif.
     */
    public function buildPdfUrl(string $dateStart, string $dateEnd, string $sektor): string
    {
        $params = [];

        if ($dateStart !== '') $params['date_start'] = $dateStart;
        if ($dateEnd   !== '') $params['date_end']   = $dateEnd;

        if ($sektor !== '' && $sektor !== 'ALL') {
            $params['sektor'] = $sektor;
        }

        return route('admin.laporan.kebaktian.pdf', $params);
    }

    // ──────────────────────────────────────────────────────────────
    // PRIVATE HELPERS
    // ──────────────────────────────────────────────────────────────

    private function applyDateFilter($query, ?Carbon $start, ?Carbon $end): void
    {
        if ($start && $end) {
            $query->whereBetween('tanggal_kebaktian', [$start, $end]);
        } elseif ($start) {
            $query->where('tanggal_kebaktian', '>=', $start);
        } elseif ($end) {
            $query->where('tanggal_kebaktian', '<=', $end);
        }
    }

    private function applyDateFilterRaw($query, ?Carbon $start, ?Carbon $end): void
    {
        if ($start && $end) {
            $query->whereBetween('kebaktian.tanggal_kebaktian', [$start, $end]);
        } elseif ($start) {
            $query->where('kebaktian.tanggal_kebaktian', '>=', $start);
        } elseif ($end) {
            $query->where('kebaktian.tanggal_kebaktian', '<=', $end);
        }
    }
}
