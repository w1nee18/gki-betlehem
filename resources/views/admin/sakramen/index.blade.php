@extends('layouts.admin')
@section('title', 'Verifikasi Sakramen')
@section('content')
<div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 class="page-greeting" style="margin-bottom: 4px;">Data Pelayanan Sakramen</h2>
        <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Kelola pengajuan sakramen jemaat dan rekomendasi pelayanan Baptis serta Sidi</p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="{{ route('admin.laporan.sakramen') }}" class="btn-admin-secondary" style="padding: 9px 16px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; color: #334155; background: #fff;">
            <i class="fas fa-file-invoice"></i> Laporan Sakramen
        </a>
    </div>
</div>

{{-- Tab Navigasi Modul Sakramen --}}
<div style="display: flex; gap: 8px; margin-bottom: 22px; border-bottom: 2px solid #e2e8f0; padding-bottom: 2px;">
    <a href="{{ route('admin.pengajuan-sakramen.index') }}"
       style="padding: 10px 18px; font-size: 0.92rem; font-weight: 600; text-decoration: none; border-bottom: 3px solid #8C643E; color: #8C643E; margin-bottom: -3px; display: inline-flex; align-items: center; gap: 8px;">
        <i class="fas fa-file-signature"></i> Pengajuan Sakramen Jemaat
        @if($totalMenunggu > 0)
            <span class="badge yellow" style="font-size: 0.75rem; padding: 2px 7px;">{{ $totalMenunggu }}</span>
        @endif
    </a>
    <a href="{{ route('admin.rekomendasi.index') }}"
       style="padding: 10px 18px; font-size: 0.92rem; font-weight: 600; text-decoration: none; border-bottom: 3px solid transparent; color: #64748b; margin-bottom: -3px; display: inline-flex; align-items: center; gap: 8px;">
        <i class="fas fa-hand-holding-heart"></i> Rekomendasi Pelayanan Sakramen
    </a>
</div>

{{-- Kartu Ringkasan Status --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #f59e0b; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Menunggu Verifikasi</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #d97706;">
            {{ $totalMenunggu }} Pengajuan
        </div>
    </div>
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #10b981; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Disetujui</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #059669;">
            {{ $totalDisetujui }} Pelaksanaan
        </div>
    </div>
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #ef4444; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Ditolak</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #dc2626;">
            {{ $totalDitolak }} Berkas
        </div>
    </div>
</div>

{{-- Bar Filter --}}
<div class="admin-card" style="margin-bottom: 20px; padding: 16px 20px;">
    <form method="GET" action="{{ route('admin.pengajuan-sakramen.index') }}" style="display: flex; gap: 14px; align-items: center; flex-wrap: wrap;">
        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Jenis Sakramen:</label>
            <select name="jenis_sakramen" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem;" onchange="this.form.submit()">
                <option value="">Semua Jenis Sakramen</option>
                <option value="Baptis" {{ $jenisSakramen == 'Baptis' ? 'selected' : '' }}>Baptisan Kudus</option>
                <option value="Sidi" {{ $jenisSakramen == 'Sidi' ? 'selected' : '' }}>Peneguhan Sidi</option>
                <option value="Pernikahan" {{ $jenisSakramen == 'Pernikahan' ? 'selected' : '' }}>Pernikahan</option>
                <option value="Pemakaman" {{ $jenisSakramen == 'Pemakaman' ? 'selected' : '' }}>Pemakaman</option>
            </select>
        </div>

        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Status:</label>
            <select name="status" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem;" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="Menunggu Verifikasi" {{ $status == 'Menunggu Verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="Disetujui" {{ $status == 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
                <option value="Ditolak" {{ $status == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>

        @if($jenisSakramen || $status)
            <a href="{{ route('admin.pengajuan-sakramen.index') }}" style="color: #64748b; font-size: 0.85rem; text-decoration: none; padding: 6px 12px; background: #f1f5f9; border-radius: 6px;">
                <i class="fas fa-undo"></i> Reset
            </a>
        @endif
    </form>
</div>

{{-- Tabel Data Pengajuan --}}
<div class="admin-card">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">No</th>
                    <th style="width: 140px;">Jenis Sakramen</th>
                    <th>Nama Pemohon</th>
                    <th style="width: 130px;">Sektor</th>
                    <th style="width: 110px;">Tgl Pengajuan</th>
                    <th style="width: 130px;">Rencana Tgl</th>
                    <th style="width: 140px; text-align: center;">Status</th>
                    <th style="width: 90px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengajuanList as $i => $item)
                    <tr>
                        <td style="text-align: center;">{{ $pengajuanList->firstItem() + $i }}</td>
                        <td>
                            <span style="font-weight: 600; color: #8C643E; font-size: 0.9rem;">
                                {{ $item->jenis_sakramen }}
                            </span>
                        </td>
                        <td>
                            <div style="font-weight: 600; font-size: 0.92rem; color: #1e293b;">
                                {{ $item->jemaat->nama ?? '-' }}
                            </div>
                            @if($item->jenis_sakramen === 'Pernikahan' && $item->detailPernikahan)
                                <div style="font-size: 0.8rem; color: #64748b;">
                                    Pasangan: {{ $item->detailPernikahan->nama_pasangan }}
                                </div>
                            @elseif($item->jenis_sakramen === 'Pemakaman' && $item->detailPemakaman)
                                <div style="font-size: 0.8rem; color: #64748b;">
                                    Almarhum: {{ $item->detailPemakaman->nama_almarhum }}
                                </div>
                            @endif
                        </td>
                        <td style="font-size: 0.88rem; color: #475569;">
                            {{ $item->jemaat?->sektor?->nama_wilayah ?? '-' }}
                        </td>
                        <td style="font-size: 0.88rem; color: #64748b;">
                            {{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y') }}
                        </td>
                        <td style="font-size: 0.88rem; color: #334155;">
                            {{ $item->tanggal_pelaksanaan ? \Carbon\Carbon::parse($item->tanggal_pelaksanaan)->format('d/m/Y') : '-' }}
                        </td>
                        <td style="text-align: center;">
                            <span class="badge {{ match($item->status) {
                                'Disetujui' => 'green',
                                'Menunggu Verifikasi' => 'yellow',
                                'Ditolak' => 'red',
                                default => 'gray'
                            } }}">
                                {{ $item->status }}
                            </span>
                        </td>
                        <td class="action-cell" style="text-align: center;">
                            <a href="{{ route('admin.pengajuan-sakramen.show', $item) }}" class="btn-sm btn-edit" title="Tinjau & Verifikasi">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px; color: #94a3b8;">
                            <i class="fas fa-clipboard-check" style="font-size: 2rem; display: block; margin-bottom: 8px; opacity: 0.4;"></i>
                            Tidak ada permohonan sakramen pada filter ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($pengajuanList->hasPages())
        <div class="pagination-wrapper" style="padding: 16px;">
            {{ $pengajuanList->links() }}
        </div>
    @endif
</div>
@endsection
