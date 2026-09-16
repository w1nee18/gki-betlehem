@extends('layouts.admin')
@section('title', 'Laporan Pelayanan Sakramen')
@section('content')
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 class="page-greeting" style="margin-bottom: 4px;">Laporan Rekapitulasi Sakramen</h2>
        <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Rekap data pelaksanaan Baptisan Kudus, Peneguhan Sidi, Pernikahan, dan Pemakaman</p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="{{ route('admin.laporan.sakramen.pdf', request()->query()) }}" target="_blank" class="btn-admin-primary" style="padding: 9px 18px; font-size: 0.88rem; display: inline-flex; align-items: center; gap: 8px; border-radius: 8px; background: #dc2626; color: #fff; text-decoration: none; font-weight: 600;">
            <i class="fas fa-file-pdf"></i> Unduh Laporan PDF
        </a>
    </div>
</div>

{{-- Bar Filter --}}
<div class="admin-card" style="margin-bottom: 20px; padding: 16px 20px;">
    <form method="GET" action="{{ route('admin.laporan.sakramen') }}" style="display: flex; gap: 14px; align-items: center; flex-wrap: wrap;">
        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Jenis:</label>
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
                <option value="Disetujui" {{ $status == 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
                <option value="Menunggu Verifikasi" {{ $status == 'Menunggu Verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="Ditolak" {{ $status == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>

        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Dari:</label>
            <input type="date" name="date_start" value="{{ $dateStart }}" class="form-control" style="height: 36px; font-size: 0.85rem;" onchange="this.form.submit()">
        </div>

        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Sampai:</label>
            <input type="date" name="date_end" value="{{ $dateEnd }}" class="form-control" style="height: 36px; font-size: 0.85rem;" onchange="this.form.submit()">
        </div>

        @if($jenisSakramen || $status || $dateStart || $dateEnd)
            <a href="{{ route('admin.laporan.sakramen') }}" style="color: #64748b; font-size: 0.85rem; text-decoration: none; padding: 6px 12px; background: #f1f5f9; border-radius: 6px;">
                <i class="fas fa-undo"></i> Reset
            </a>
        @endif
    </form>
</div>

{{-- Tabel Rekapitulasi --}}
<div class="admin-card">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">No</th>
                    <th style="width: 140px;">Jenis Sakramen</th>
                    <th>Nama Pemohon</th>
                    <th style="width: 130px;">Sektor</th>
                    <th style="width: 100px; text-align: center;">Tgl Diajukan</th>
                    <th style="width: 110px; text-align: center;">Tgl Terlaksana</th>
                    <th>Tempat Pelaksanaan</th>
                    <th style="width: 130px; text-align: center;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sakramen as $i => $item)
                    <tr>
                        <td style="text-align: center;">{{ $i + 1 }}</td>
                        <td style="font-weight: 600; color: #8C643E;">{{ $item->jenis_sakramen }}</td>
                        <td>
                            <div style="font-weight: 600; color: #1e293b;">{{ $item->jemaat->nama ?? '-' }}</div>
                            @if($item->jenis_sakramen === 'Pernikahan' && $item->detailPernikahan)
                                <div style="font-size: 0.8rem; color: #64748b;">Pasangan: {{ $item->detailPernikahan->nama_pasangan }}</div>
                            @elseif($item->jenis_sakramen === 'Pemakaman' && $item->detailPemakaman)
                                <div style="font-size: 0.8rem; color: #64748b;">Almarhum: {{ $item->detailPemakaman->nama_almarhum }}</div>
                            @endif
                        </td>
                        <td style="color: #475569;">{{ $item->jemaat?->sektor?->nama_wilayah ?? '-' }}</td>
                        <td style="text-align: center; color: #64748b;">{{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y') }}</td>
                        <td style="text-align: center; font-weight: 500;">
                            {{ $item->tanggal_pelaksanaan ? \Carbon\Carbon::parse($item->tanggal_pelaksanaan)->format('d/m/Y') : '-' }}
                        </td>
                        <td style="color: #475569;">{{ $item->tempat ?? 'Gedung Gereja' }}</td>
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
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px; color: #94a3b8;">
                            Belum ada rekapitulasi data sakramen pada filter ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
