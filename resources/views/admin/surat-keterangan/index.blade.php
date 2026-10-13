@extends('layouts.admin')
@section('title', 'Surat Keterangan & Atestasi')
@section('content')
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 class="page-greeting" style="margin-bottom: 4px;">Surat Keterangan & Atestasi</h2>
        <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Kelola permohonan surat keterangan dan atestasi pindah jemaat</p>
    </div>
</div>

{{-- Kartu Ringkasan --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #f59e0b; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Menunggu</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #d97706;">{{ $totalMenunggu }} Permohonan</div>
    </div>
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #10b981; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Disetujui</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #059669;">{{ $totalDisetujui }} Surat</div>
    </div>
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #ef4444; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Ditolak</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #dc2626;">{{ $totalDitolak }} Berkas</div>
    </div>
</div>

{{-- Filter --}}
<div class="admin-card" style="margin-bottom: 20px; padding: 16px 20px;">
    <form method="GET" action="{{ route('admin.surat-keterangan.index') }}" style="display: flex; gap: 14px; align-items: center; flex-wrap: wrap;">
        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Jenis:</label>
            <select name="jenis_surat" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem;" onchange="this.form.submit()">
                <option value="">Semua Jenis</option>
                <option value="Atestasi Keluar" {{ $jenisSurat == 'Atestasi Keluar' ? 'selected' : '' }}>Atestasi Keluar</option>
                <option value="Atestasi Masuk" {{ $jenisSurat == 'Atestasi Masuk' ? 'selected' : '' }}>Atestasi Masuk</option>
                <option value="Keterangan Aktif" {{ $jenisSurat == 'Keterangan Aktif' ? 'selected' : '' }}>Keterangan Aktif</option>
                <option value="Keterangan Lain" {{ $jenisSurat == 'Keterangan Lain' ? 'selected' : '' }}>Keterangan Lain</option>
            </select>
        </div>
        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Status:</label>
            <select name="status" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem;" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="Menunggu" {{ $status == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="Disetujui" {{ $status == 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
                <option value="Ditolak" {{ $status == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>
        @if($jenisSurat || $status)
            <a href="{{ route('admin.surat-keterangan.index') }}" style="color: #64748b; font-size: 0.85rem; text-decoration: none; padding: 6px 12px; background: #f1f5f9; border-radius: 6px;">
                <i class="fas fa-undo"></i> Reset
            </a>
        @endif
    </form>
</div>

{{-- Tabel --}}
<div class="admin-card">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">No</th>
                    <th style="width: 150px;">Jenis Surat</th>
                    <th>Nama Pemohon</th>
                    <th style="width: 130px;">Sektor</th>
                    <th style="width: 120px;">Tgl Pengajuan</th>
                    <th>Gereja Terkait</th>
                    <th style="width: 120px; text-align: center;">Status</th>
                    <th style="width: 90px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($suratList as $i => $item)
                    <tr>
                        <td style="text-align: center;">{{ $suratList->firstItem() + $i }}</td>
                        <td>
                            <span style="font-weight: 600; color: #8C643E; font-size: 0.9rem;">{{ $item->jenis_surat }}</span>
                        </td>
                        <td>
                            <div style="font-weight: 600; font-size: 0.92rem; color: #1e293b;">{{ $item->jemaat->nama ?? '-' }}</div>
                        </td>
                        <td style="font-size: 0.88rem; color: #475569;">{{ $item->jemaat?->sektor?->nama_wilayah ?? '-' }}</td>
                        <td style="font-size: 0.88rem; color: #64748b;">{{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y') }}</td>
                        <td style="font-size: 0.88rem; color: #334155;">
                            @if($item->jenis_surat === 'Atestasi Keluar')
                                Tujuan: {{ $item->tujuan_gereja ?? '-' }}
                            @elseif($item->jenis_surat === 'Atestasi Masuk')
                                Asal: {{ $item->asal_gereja ?? '-' }}
                            @else
                                <span style="color: #94a3b8;">—</span>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            <span class="badge {{ match($item->status) {
                                'Disetujui' => 'green',
                                'Menunggu' => 'yellow',
                                'Ditolak' => 'red',
                                default => 'gray'
                            } }}">{{ $item->status }}</span>
                        </td>
                        <td class="action-cell" style="text-align: center;">
                            <a href="{{ route('admin.surat-keterangan.show', $item) }}" class="btn-sm btn-edit" title="Tinjau">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px; color: #94a3b8;">
                            <i class="fas fa-file-alt" style="font-size: 2rem; display: block; margin-bottom: 8px; opacity: 0.4;"></i>
                            Tidak ada permohonan surat keterangan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($suratList->hasPages())
        <div class="pagination-wrapper" style="padding: 16px;">
            {{ $suratList->links() }}
        </div>
    @endif
</div>
@endsection
