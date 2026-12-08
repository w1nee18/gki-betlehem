@extends('layouts.admin')
@section('title', 'Kelola Pengajuan Sakramen')
@section('content')

<style>
    .adm-sakramen-wrap { max-width: 1280px; margin: 0 auto; }
    .adm-sakramen-hero {
        background: linear-gradient(135deg, #6F4E2E 0%, #8C643E 60%, #A67B52 100%);
        border-radius: 16px;
        padding: 22px 26px;
        color: #ffffff;
        margin-bottom: 22px;
        box-shadow: 0 10px 24px -8px rgba(140, 100, 62, 0.32);
    }
    .adm-sakramen-hero h2 { margin: 0 0 4px 0; font-size: 1.38rem; font-weight: 700; color: #fff; }
    .adm-sakramen-hero p { margin: 0; font-size: 0.88rem; color: rgba(255,255,255,0.88); }

    .adm-stat-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 20px;
    }
    .adm-stat-card {
        background: #ffffff;
        border: 1px solid #eadfd3;
        border-radius: 14px;
        padding: 18px 20px;
        box-shadow: 0 3px 10px rgba(30, 41, 59, 0.04);
    }
    .adm-filter-bar {
        background: #ffffff;
        border: 1px solid #eadfd3;
        border-radius: 14px;
        padding: 16px 20px;
        margin-bottom: 20px;
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: center;
        justify-content: space-between;
    }
    .adm-filter-inputs {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
    }
    .adm-table-card {
        background: #ffffff;
        border: 1px solid #eadfd3;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 4px 14px rgba(30, 41, 59, 0.04);
    }
    .adm-table { width: 100%; border-collapse: collapse; }
    .adm-table th {
        background: #faf7f4;
        color: #64748b;
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 12px 14px;
        border-bottom: 1px solid #efe6dc;
        text-align: left;
        white-space: nowrap;
    }
    .adm-table td {
        padding: 13px 14px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.86rem;
        color: #334155;
        vertical-align: middle;
    }
    .adm-table tbody tr:hover { background: #fcfaf8; }

    .adm-btn-aksi {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 0.79rem;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        border: 1px solid #8C643E;
        background: #8C643E;
        color: #ffffff;
        transition: background 0.15s;
    }
    .adm-btn-aksi:hover { background: #735030; color: #fff; }

    .adm-btn-pdf {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 6px 10px;
        border-radius: 8px;
        font-size: 0.78rem;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        border: 1px solid #059669;
        background: #ecfdf5;
        color: #065f46;
    }

    .adm-mobile-list { display: none; }

    @media (max-width: 768px) {
        .adm-stat-grid { grid-template-columns: 1fr; gap: 12px; }
        .adm-desktop-table { display: none; }
        .adm-mobile-list { display: flex; flex-direction: column; gap: 12px; }
        .adm-mobile-card {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px;
            background: #fcfaf8;
        }
    }
</style>

<div class="adm-sakramen-wrap">
    <div class="adm-sakramen-hero">
        <h2>Verifikasi Pengajuan Sakramen &amp; Pelayanan</h2>
        <p>Periksa kelengkapan berkas persyaratan jemaat, tetapkan jadwal pelayanan, dan terbitkan sertifikat resmi.</p>
    </div>

    @if(session('success'))
        <div style="margin-bottom: 18px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 12px 16px; border-radius: 10px; font-size: 0.88rem;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Ringkasan Status --}}
    <div class="adm-stat-grid">
        <div class="adm-stat-card" style="border-left: 4px solid #f59e0b;">
            <div style="font-size: 0.78rem; font-weight: 600; color: #64748b; text-transform: uppercase;">Menunggu Verifikasi</div>
            <div style="font-size: 1.65rem; font-weight: 800; color: #d97706; margin-top: 4px;">{{ $totalMenunggu }}</div>
        </div>
        <div class="adm-stat-card" style="border-left: 4px solid #10b981;">
            <div style="font-size: 0.78rem; font-weight: 600; color: #64748b; text-transform: uppercase;">Disetujui / Selesai</div>
            <div style="font-size: 1.65rem; font-weight: 800; color: #059669; margin-top: 4px;">{{ $totalDisetujui }}</div>
        </div>
        <div class="adm-stat-card" style="border-left: 4px solid #ef4444;">
            <div style="font-size: 0.78rem; font-weight: 600; color: #64748b; text-transform: uppercase;">Ditolak</div>
            <div style="font-size: 1.65rem; font-weight: 800; color: #dc2626; margin-top: 4px;">{{ $totalDitolak }}</div>
        </div>
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('admin.pengajuan-sakramen.index') }}" class="adm-filter-bar">
        <div class="adm-filter-inputs">
            <select name="jenis_sakramen" class="form-control" style="height: 38px; font-size: 0.85rem; min-width: 190px;" onchange="this.form.submit()">
                <option value="">Semua Jenis Pelayanan</option>
                <option value="Baptis" {{ $jenisSakramen == 'Baptis' ? 'selected' : '' }}>1. Baptisan Kudus</option>
                <option value="Sidi" {{ $jenisSakramen == 'Sidi' ? 'selected' : '' }}>2. Peneguhan Sidi</option>
                <option value="Pernikahan" {{ $jenisSakramen == 'Pernikahan' ? 'selected' : '' }}>3. Pemberkatan Pernikahan</option>
                <option value="Pemakaman" {{ $jenisSakramen == 'Pemakaman' ? 'selected' : '' }}>4. Pelayanan Kedukaan</option>
            </select>

            <select name="status" class="form-control" style="height: 38px; font-size: 0.85rem; min-width: 190px;" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="Menunggu Verifikasi" {{ $status == 'Menunggu Verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="Disetujui" {{ $status == 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
                <option value="Ditolak" {{ $status == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>

            @if($jenisSakramen || $status)
                <a href="{{ route('admin.pengajuan-sakramen.index') }}" style="font-size: 0.83rem; color: #8C643E; font-weight: 600; text-decoration: none; padding: 6px 10px;">
                    Reset Filter
                </a>
            @endif
        </div>
        <div style="font-size: 0.82rem; color: #64748b;">
            Menampilkan <strong>{{ $pengajuanList->count() }}</strong> dari <strong>{{ $pengajuanList->total() }}</strong> data
        </div>
    </form>

    {{-- Tabel & Mobile List --}}
    <div class="adm-table-card">
        <div class="adm-desktop-table" style="overflow-x: auto;">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th style="width: 48px; text-align: center;">No</th>
                        <th>Pemohon &amp; Sektor</th>
                        <th>Jenis Pelayanan</th>
                        <th>Berkas Lampiran</th>
                        <th>Tgl Pengajuan</th>
                        <th style="text-align: center;">Status</th>
                        <th style="text-align: center; width: 200px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengajuanList as $i => $item)
                        @php
                            $jumlahDok = is_array($item->dokumen_lampiran) ? count($item->dokumen_lampiran) : 0;
                            $badgeClass = match($item->status) {
                                'Disetujui' => 'green',
                                'Ditolak'   => 'red',
                                default     => 'yellow',
                            };
                        @endphp
                        <tr>
                            <td style="text-align: center; font-weight: 600; color: #64748b;">{{ $pengajuanList->firstItem() + $i }}</td>
                            <td>
                                <div style="font-weight: 700; color: #1e293b;">{{ $item->jemaat->nama ?? '-' }}</div>
                                <div style="font-size: 0.78rem; color: #64748b;">Sektor: {{ $item->jemaat->sektor?->nama_wilayah ?? '-' }}</div>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: #1e293b;">{{ $item->jenis_sakramen }}</div>
                                @if($item->nomor_sertifikat)
                                    <div style="font-size: 0.74rem; color: #8C643E; font-family: monospace;">{{ $item->nomor_sertifikat }}</div>
                                @endif
                            </td>
                            <td>
                                <span style="display: inline-block; padding: 3px 9px; border-radius: 999px; font-size: 0.75rem; font-weight: 600; background: #f1f5f9; color: #334155;">
                                    {{ $jumlahDok }} Berkas Syarat
                                </span>
                            </td>
                            <td style="white-space: nowrap; color: #475569;">
                                {{ $item->tanggal_pengajuan ? \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y') : '-' }}
                            </td>
                            <td style="text-align: center;">
                                <span class="badge {{ $badgeClass }}">{{ $item->status }}</span>
                            </td>
                            <td style="text-align: center;">
                                <div style="display: inline-flex; gap: 6px; align-items: center;">
                                    <a href="{{ route('admin.pengajuan-sakramen.show', $item) }}" class="adm-btn-aksi">
                                        Periksa &amp; Verifikasi
                                    </a>
                                    @if($item->berkas_resmi)
                                        <a href="{{ route('admin.pengajuan-sakramen.download', $item) }}" class="adm-btn-pdf" title="Unduh Sertifikat">
                                            PDF
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 38px; color: #94a3b8;">
                                Tidak ada pengajuan sakramen yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Tampilan HP --}}
        <div class="adm-mobile-list">
            @forelse($pengajuanList as $item)
                @php
                    $jumlahDok = is_array($item->dokumen_lampiran) ? count($item->dokumen_lampiran) : 0;
                    $badgeClass = match($item->status) {
                        'Disetujui' => 'green',
                        'Ditolak'   => 'red',
                        default     => 'yellow',
                    };
                @endphp
                <div class="adm-mobile-card">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; margin-bottom: 8px;">
                        <div>
                            <div style="font-weight: 700; color: #1e293b;">{{ $item->jemaat->nama ?? '-' }}</div>
                            <div style="font-size: 0.78rem; color: #64748b;">{{ $item->jenis_sakramen }} &bull; {{ $jumlahDok }} Berkas</div>
                        </div>
                        <span class="badge {{ $badgeClass }}">{{ $item->status }}</span>
                    </div>
                    <div style="display: flex; gap: 8px; margin-top: 10px;">
                        <a href="{{ route('admin.pengajuan-sakramen.show', $item) }}" class="adm-btn-aksi" style="flex: 1; justify-content: center;">
                            Periksa &amp; Verifikasi
                        </a>
                        @if($item->berkas_resmi)
                            <a href="{{ route('admin.pengajuan-sakramen.download', $item) }}" class="adm-btn-pdf">
                                Sertifikat PDF
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div style="text-align: center; padding: 26px; color: #94a3b8;">Tidak ada data pengajuan.</div>
            @endforelse
        </div>

        @if($pengajuanList->hasPages())
            <div class="pagination-wrapper" style="padding-top: 16px;">{{ $pengajuanList->links() }}</div>
        @endif
    </div>
</div>
@endsection
