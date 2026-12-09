@extends('layouts.admin')
@section('title', 'Surat Keterangan & Atestasi')
@section('content')
<div style="margin-bottom: 22px; display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 class="page-greeting" style="margin-bottom: 4px;">Surat Keterangan &amp; Atestasi</h2>
        <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Ajukan permohonan surat keterangan jemaat atau atestasi pindah gereja secara daring</p>
    </div>
    <a href="{{ route('jemaat.surat-keterangan.create') }}"
        style="padding: 10px 20px; background: #8C643E; color: #fff; border-radius: 8px; text-decoration: none; font-size: 0.88rem; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; white-space: nowrap;">
        <i class="fas fa-plus"></i> Ajukan Surat Baru
    </a>
</div>

{{-- Panduan Singkat Alur --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px; margin-bottom: 22px;">
    <div style="background: #FAF7F2; border: 1px solid #E5DDD2; border-radius: 12px; padding: 12px 15px;">
        <div style="font-size: 0.74rem; font-weight: 800; color: #8C643E; text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 3px;">1. Pengajuan Jemaat</div>
        <div style="font-size: 0.82rem; color: #475569; line-height: 1.45;">Pilih jenis surat, isi gereja tujuan/asal (khusus atestasi) dan keperluan pengajuan.</div>
    </div>
    <div style="background: #FAF7F2; border: 1px solid #E5DDD2; border-radius: 12px; padding: 12px 15px;">
        <div style="font-size: 0.74rem; font-weight: 800; color: #8C643E; text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 3px;">2. Tinjauan Sekretaris</div>
        <div style="font-size: 0.82rem; color: #475569; line-height: 1.45;">Status <strong>Menunggu</strong> menandakan permohonan sedang diverifikasi dan diberi nomor surat resmi.</div>
    </div>
    <div style="background: #FAF7F2; border: 1px solid #E5DDD2; border-radius: 12px; padding: 12px 15px;">
        <div style="font-size: 0.74rem; font-weight: 800; color: #8C643E; text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 3px;">3. Penerbitan PDF</div>
        <div style="font-size: 0.82rem; color: #475569; line-height: 1.45;">Saat status berubah menjadi <strong>Disetujui</strong>, berkas PDF resmi langsung muncul untuk diunduh.</div>
    </div>
</div>

{{-- Tabel Riwayat --}}
<div class="admin-card">
    <div style="padding: 16px 20px; border-bottom: 1px solid #f1f5f9;">
        <h3 style="margin: 0; font-size: 0.95rem; font-weight: 600; color: #1e293b;">Riwayat Pengajuan Surat</h3>
    </div>
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 44px; text-align: center;">No</th>
                    <th style="width: 210px;">Jenis &amp; Nomor Surat</th>
                    <th style="width: 115px;">Tgl Pengajuan</th>
                    <th>Detail &amp; Catatan</th>
                    <th style="width: 125px; text-align: center;">Status</th>
                    <th style="width: 135px; text-align: center;">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($suratList as $i => $item)
                    <tr>
                        <td style="text-align: center; color: #94a3b8;">{{ $suratList->firstItem() + $i }}</td>
                        <td>
                            <div style="font-weight: 700; color: #8C643E; font-size: 0.9rem;">{{ $item->jenis_surat }}</div>
                            @if($item->nomor_surat)
                                <div style="font-size: 0.75rem; color: #475569; font-family: monospace; margin-top: 2px;">No: {{ $item->nomor_surat }}</div>
                            @endif
                        </td>
                        <td style="font-size: 0.85rem; color: #64748b;">{{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y') }}</td>
                        <td style="font-size: 0.87rem; color: #475569;">
                            @if($item->jenis_surat === 'Atestasi Keluar')
                                <div><strong>Tujuan:</strong> {{ $item->tujuan_gereja ?? '-' }}</div>
                            @elseif($item->jenis_surat === 'Atestasi Masuk')
                                <div><strong>Asal:</strong> {{ $item->asal_gereja ?? '-' }}</div>
                            @endif
                            @if($item->keterangan)
                                <div style="color: #475569;">{{ $item->keterangan }}</div>
                            @elseif(!in_array($item->jenis_surat, ['Atestasi Keluar', 'Atestasi Masuk']))
                                <span style="color: #94a3b8;">—</span>
                            @endif

                            @if($item->catatan_verifikasi)
                                <div style="margin-top: 6px; font-size: 0.8rem; color: {{ $item->status === 'Ditolak' ? '#991b1b' : '#475569' }}; background: {{ $item->status === 'Ditolak' ? '#fef2f2' : '#f8fafc' }}; padding: 5px 10px; border-radius: 6px; border-left: 3px solid {{ $item->status === 'Ditolak' ? '#ef4444' : '#8C643E' }};">
                                    <strong>Catatan Sekretaris:</strong> {{ $item->catatan_verifikasi }}
                                </div>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            @php
                                $statusStyle = match($item->status) {
                                    'Disetujui' => 'background:#dcfce7; color:#166534;',
                                    'Menunggu'  => 'background:#fef9c3; color:#854d0e;',
                                    'Ditolak'   => 'background:#fee2e2; color:#991b1b;',
                                    default     => 'background:#f1f5f9; color:#64748b;',
                                };
                            @endphp
                            <span style="{{ $statusStyle }} display:inline-block; padding: 4px 12px; border-radius: 999px; font-size: 0.78rem; font-weight: 600;">
                                {{ $item->status }}
                            </span>
                        </td>
                        <td style="text-align: center;">
                            @if($item->berkas_surat && $item->status === 'Disetujui')
                                <a href="{{ route('jemaat.surat-keterangan.download', $item) }}"
                                    style="display: inline-flex; align-items: center; gap: 5px; font-size: 0.8rem; color: #fff; background: #8C643E; text-decoration: none; font-weight: 600; padding: 5px 12px; border-radius: 6px;">
                                    <i class="fas fa-file-pdf"></i> Unduh PDF
                                </a>
                            @elseif($item->status === 'Ditolak')
                                <a href="{{ route('jemaat.surat-keterangan.create') }}"
                                    style="font-size: 0.78rem; color: #8C643E; text-decoration: none; font-weight: 600; border: 1px solid #d4a96a; padding: 4px 10px; border-radius: 6px;">
                                    Ajukan Ulang
                                </a>
                            @elseif($item->status === 'Menunggu')
                                <span style="font-size: 0.78rem; color: #94a3b8; font-style: italic;">Ditinjau Admin</span>
                            @else
                                <span style="color: #cbd5e1;">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 50px 20px; color: #94a3b8;">
                            <div style="font-size: 1rem; margin-bottom: 8px; color: #64748b;">Belum ada pengajuan surat keterangan</div>
                            <a href="{{ route('jemaat.surat-keterangan.create') }}" style="color: #8C643E; font-size: 0.88rem; text-decoration: none; font-weight: 600;">
                                Ajukan surat pertama Anda &rarr;
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($suratList->hasPages())
        <div class="pagination-wrapper" style="padding: 16px;">{{ $suratList->links() }}</div>
    @endif
</div>
@endsection