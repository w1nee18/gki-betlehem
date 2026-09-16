@extends('layouts.admin')
@section('title', 'Pengajuan Sakramen Gereja')
@section('content')
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 class="page-greeting" style="margin-bottom: 4px;">Pelayanan Sakramen & Liturgi</h2>
        <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Pengajuan digital Baptisan Kudus, Peneguhan Sidi, Pernikahan Kudus, dan Ibadah Pemakaman</p>
    </div>
    <div>
        <a href="{{ route('jemaat.sakramen.create') }}" class="btn-admin-primary" style="padding: 10px 20px; font-size: 0.9rem; display: inline-flex; align-items: center; gap: 8px; border-radius: 8px; background: #8C643E; color: #fff; text-decoration: none; font-weight: 600;">
            <i class="fas fa-plus"></i> Ajukan Sakramen Baru
        </a>
    </div>
</div>

<div class="admin-card">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">No</th>
                    <th style="width: 140px;">Jenis Sakramen</th>
                    <th style="width: 120px;">Tgl Pengajuan</th>
                    <th>Detail Pengajuan</th>
                    <th style="width: 140px;">Rencana Pelaksanaan</th>
                    <th style="width: 130px; text-align: center;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengajuanList as $i => $item)
                    <tr>
                        <td style="text-align: center;">{{ $pengajuanList->firstItem() + $i }}</td>
                        <td>
                            <span style="font-weight: 700; color: #8C643E; font-size: 0.92rem;">
                                {{ $item->jenis_sakramen }}
                            </span>
                        </td>
                        <td style="font-size: 0.88rem; color: #475569;">
                            {{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y') }}
                        </td>
                        <td>
                            @if($item->jenis_sakramen === 'Pernikahan' && $item->detailPernikahan)
                                <div style="font-size: 0.88rem;">
                                    <strong>Pasangan:</strong> {{ $item->detailPernikahan->nama_pasangan }}
                                </div>
                            @elseif($item->jenis_sakramen === 'Pemakaman' && $item->detailPemakaman)
                                <div style="font-size: 0.88rem;">
                                    <strong>Almarhum/ah:</strong> {{ $item->detailPemakaman->nama_almarhum }}
                                    <span style="color: #64748b; font-size: 0.82rem;">(Wafat: {{ \Carbon\Carbon::parse($item->detailPemakaman->tanggal_wafat)->format('d/m/Y') }})</span>
                                </div>
                            @else
                                <div style="font-size: 0.88rem; color: #475569;">
                                    Pemohon: {{ $jemaat->nama }}
                                </div>
                            @endif

                            @if($item->catatan_verifikasi)
                                <div style="margin-top: 4px; font-size: 0.82rem; color: #64748b; background: #f8fafc; padding: 4px 8px; border-radius: 4px; border-left: 2px solid #8C643E;">
                                    <strong>Catatan:</strong> {{ $item->catatan_verifikasi }}
                                </div>
                            @endif
                        </td>
                        <td style="font-size: 0.88rem;">
                            @if($item->tanggal_pelaksanaan)
                                <div>{{ \Carbon\Carbon::parse($item->tanggal_pelaksanaan)->format('d/m/Y') }}</div>
                                <div style="font-size: 0.8rem; color: #64748b;">{{ $item->tempat ?? 'Gedung Gereja' }}</div>
                            @else
                                <span style="color: #94a3b8; font-style: italic;">Menunggu konfirmasi</span>
                            @endif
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
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px; color: #94a3b8;">
                            <i class="fas fa-scroll" style="font-size: 2.2rem; display: block; margin-bottom: 10px; opacity: 0.4;"></i>
                            Anda belum pernah mengajukan permohonan sakramen gereja.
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
