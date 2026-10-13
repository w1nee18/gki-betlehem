@extends('layouts.admin')
@section('title', 'Surat Keterangan')
@section('content')
<div style="margin-bottom: 28px; display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 class="page-greeting" style="margin-bottom: 4px;">Surat Keterangan & Atestasi</h2>
        <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Ajukan surat keterangan atau atestasi pindah gereja</p>
    </div>
    <a href="{{ route('jemaat.surat-keterangan.create') }}"
        style="padding: 10px 20px; background: #8C643E; color: #fff; border-radius: 8px; text-decoration: none; font-size: 0.88rem; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; white-space: nowrap;">
        Ajukan Surat Baru
    </a>
</div>

{{-- Tabel Riwayat --}}
<div class="admin-card">
    <div style="padding: 16px 20px; border-bottom: 1px solid #f1f5f9;">
        <h3 style="margin: 0; font-size: 0.95rem; font-weight: 600; color: #1e293b;">Riwayat Pengajuan</h3>
    </div>
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 44px; text-align: center;">No</th>
                    <th style="width: 160px;">Jenis Surat</th>
                    <th style="width: 110px;">Tgl Pengajuan</th>
                    <th>Keterangan</th>
                    <th style="width: 130px; text-align: center;">Status</th>
                    <th style="width: 110px; text-align: center;">Berkas</th>
                </tr>
            </thead>
            <tbody>
                @forelse($suratList as $i => $item)
                    <tr>
                        <td style="text-align: center; color: #94a3b8;">{{ $suratList->firstItem() + $i }}</td>
                        <td><span style="font-weight: 700; color: #8C643E; font-size: 0.9rem;">{{ $item->jenis_surat }}</span></td>
                        <td style="font-size: 0.85rem; color: #64748b;">{{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y') }}</td>
                        <td style="font-size: 0.87rem; color: #475569;">
                            @if($item->jenis_surat === 'Atestasi Keluar')
                                Tujuan: {{ $item->tujuan_gereja ?? '-' }}
                            @elseif($item->jenis_surat === 'Atestasi Masuk')
                                Asal: {{ $item->asal_gereja ?? '-' }}
                            @else
                                {{ $item->keterangan ?? '—' }}
                            @endif
                            @if($item->catatan_verifikasi)
                                <div style="margin-top: 5px; font-size: 0.8rem; color: #64748b; background: #f8fafc; padding: 4px 10px; border-radius: 4px; border-left: 2px solid #8C643E;">
                                    Catatan: {{ $item->catatan_verifikasi }}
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
                                    style="font-size: 0.8rem; color: #8C643E; text-decoration: none; font-weight: 600; border: 1px solid #d4a96a; padding: 4px 12px; border-radius: 6px;">
                                    Unduh PDF
                                </a>
                            @elseif($item->status === 'Disetujui')
                                <span style="font-size: 0.78rem; color: #94a3b8; font-style: italic;">Dalam proses</span>
                            @else
                                <span style="color: #e2e8f0;">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 50px 20px; color: #94a3b8;">
                            <div style="font-size: 1rem; margin-bottom: 8px; color: #cbd5e1;">Belum ada pengajuan surat keterangan</div>
                            <a href="{{ route('jemaat.surat-keterangan.create') }}" style="color: #8C643E; font-size: 0.88rem; text-decoration: none; font-weight: 500;">
                                Ajukan sekarang &rarr;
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
