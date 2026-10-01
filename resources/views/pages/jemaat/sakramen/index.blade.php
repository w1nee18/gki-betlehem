@extends('layouts.admin')
@section('title', 'Pengajuan Sakramen')
@section('content')

<div style="margin-bottom: 28px; display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 class="page-greeting" style="margin-bottom: 4px;">Pelayanan Sakramen</h2>
        <p style="color: #64748b; font-size: 0.9rem; margin: 0;">
            Berkas digital dan riwayat pengajuan sakramen Anda
        </p>
    </div>
    <a href="{{ route('jemaat.sakramen.create') }}"
        style="padding: 10px 20px; background: #8C643E; color: #fff; border-radius: 8px; text-decoration: none; font-size: 0.88rem; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; white-space: nowrap;">
        Ajukan Sakramen Baru
    </a>
</div>

{{-- Kartu Berkas Digital Jemaat --}}
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 28px;">

    {{-- Baptisan Kudus --}}
    <div class="admin-card" style="padding: 20px; border-left: 4px solid {{ $jemaat->status_baptis ? '#10b981' : '#e2e8f0' }};">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 14px;">
            <div>
                <div style="font-size: 0.75rem; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 4px;">Baptisan Kudus</div>
                @if($jemaat->status_baptis)
                    <div style="font-weight: 700; color: #059669; font-size: 0.95rem;">Sudah Dibaptis</div>
                    @if($jemaat->tanggal_baptis)
                        <div style="font-size: 0.78rem; color: #94a3b8; margin-top: 2px;">{{ \Carbon\Carbon::parse($jemaat->tanggal_baptis)->translatedFormat('d F Y') }}</div>
                    @endif
                @else
                    <div style="font-weight: 600; color: #94a3b8; font-size: 0.88rem;">Belum Terdaftar</div>
                @endif
            </div>
        </div>

        {{-- Berkas Baptis --}}
        @if($jemaat->berkas_baptis)
            <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 10px 14px; margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center;">
                <span style="font-size: 0.82rem; color: #166534; font-weight: 500;">Berkas tersedia</span>
                <a href="{{ route('jemaat.sakramen.download-berkas', ['jenis' => 'baptis']) }}"
                    style="font-size: 0.8rem; color: #059669; text-decoration: none; font-weight: 600; border: 1px solid #6ee7b7; padding: 3px 10px; border-radius: 6px;">
                    Unduh
                </a>
            </div>
        @endif

        {{-- Upload / Ganti berkas --}}
        <form action="{{ route('jemaat.sakramen.upload-berkas') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="jenis" value="baptis">
            <div style="display: flex; gap: 8px; align-items: center;">
                <input type="file" name="berkas" accept=".jpg,.jpeg,.png,.pdf"
                    style="flex: 1; font-size: 0.8rem; color: #475569; border: 1px solid #e2e8f0; border-radius: 6px; padding: 5px 8px; background: #f8fafc;"
                    required>
                <button type="submit"
                    style="padding: 6px 14px; background: #8C643E; color: #fff; border: none; border-radius: 6px; font-size: 0.8rem; font-weight: 600; cursor: pointer; white-space: nowrap;">
                    Upload
                </button>
            </div>
            <div style="font-size: 0.75rem; color: #94a3b8; margin-top: 5px;">
                Format: JPG, PNG, PDF &bull; Maks. 5 MB
            </div>
            @error('berkas')
                <div style="color: #dc2626; font-size: 0.78rem; margin-top: 4px;">{{ $message }}</div>
            @enderror
        </form>
    </div>

    {{-- Peneguhan Sidi --}}
    <div class="admin-card" style="padding: 20px; border-left: 4px solid {{ $jemaat->status_sidi ? '#10b981' : '#e2e8f0' }};">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 14px;">
            <div>
                <div style="font-size: 0.75rem; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 4px;">Peneguhan Sidi</div>
                @if($jemaat->status_sidi)
                    <div style="font-weight: 700; color: #059669; font-size: 0.95rem;">Sudah Sidi</div>
                    @if($jemaat->tanggal_sidi)
                        <div style="font-size: 0.78rem; color: #94a3b8; margin-top: 2px;">{{ \Carbon\Carbon::parse($jemaat->tanggal_sidi)->translatedFormat('d F Y') }}</div>
                    @endif
                @else
                    <div style="font-weight: 600; color: #94a3b8; font-size: 0.88rem;">Belum Terdaftar</div>
                @endif
            </div>
        </div>

        {{-- Berkas Sidi --}}
        @if($jemaat->berkas_sidi)
            <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 10px 14px; margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center;">
                <span style="font-size: 0.82rem; color: #166534; font-weight: 500;">Berkas tersedia</span>
                <a href="{{ route('jemaat.sakramen.download-berkas', ['jenis' => 'sidi']) }}"
                    style="font-size: 0.8rem; color: #059669; text-decoration: none; font-weight: 600; border: 1px solid #6ee7b7; padding: 3px 10px; border-radius: 6px;">
                    Unduh
                </a>
            </div>
        @endif

        {{-- Upload / Ganti berkas --}}
        <form action="{{ route('jemaat.sakramen.upload-berkas') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="jenis" value="sidi">
            <div style="display: flex; gap: 8px; align-items: center;">
                <input type="file" name="berkas" accept=".jpg,.jpeg,.png,.pdf"
                    style="flex: 1; font-size: 0.8rem; color: #475569; border: 1px solid #e2e8f0; border-radius: 6px; padding: 5px 8px; background: #f8fafc;"
                    required>
                <button type="submit"
                    style="padding: 6px 14px; background: #8C643E; color: #fff; border: none; border-radius: 6px; font-size: 0.8rem; font-weight: 600; cursor: pointer; white-space: nowrap;">
                    Upload
                </button>
            </div>
            <div style="font-size: 0.75rem; color: #94a3b8; margin-top: 5px;">
                Format: JPG, PNG, PDF &bull; Maks. 5 MB
            </div>
            @error('berkas')
                <div style="color: #dc2626; font-size: 0.78rem; margin-top: 4px;">{{ $message }}</div>
            @enderror
        </form>
    </div>
</div>

{{-- Tabel Riwayat Pengajuan --}}
<div class="admin-card">
    <div style="padding: 16px 20px; border-bottom: 1px solid #f1f5f9;">
        <h3 style="margin: 0; font-size: 0.95rem; font-weight: 600; color: #1e293b;">Riwayat Pengajuan</h3>
    </div>
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 44px; text-align: center;">No</th>
                    <th style="width: 150px;">Jenis Sakramen</th>
                    <th style="width: 110px;">Tgl Pengajuan</th>
                    <th>Keterangan</th>
                    <th style="width: 130px;">Pelaksanaan</th>
                    <th style="width: 150px; text-align: center;">Status</th>
                    <th style="width: 110px; text-align: center;">Sertifikat</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengajuanList as $i => $item)
                    <tr>
                        <td style="text-align: center; color: #94a3b8; font-size: 0.85rem;">{{ $pengajuanList->firstItem() + $i }}</td>
                        <td>
                            <span style="font-weight: 700; color: #8C643E; font-size: 0.9rem;">{{ $item->jenis_sakramen }}</span>
                        </td>
                        <td style="font-size: 0.85rem; color: #64748b;">
                            {{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y') }}
                        </td>
                        <td style="font-size: 0.87rem;">
                            @if($item->jenis_sakramen === 'Pernikahan' && $item->detailPernikahan)
                                <span style="color: #475569;">Pasangan: <strong>{{ $item->detailPernikahan->nama_pasangan }}</strong></span>
                            @elseif($item->jenis_sakramen === 'Pemakaman' && $item->detailPemakaman)
                                <span style="color: #475569;">Almarhum/ah: <strong>{{ $item->detailPemakaman->nama_almarhum }}</strong></span>
                            @else
                                <span style="color: #94a3b8; font-style: italic;">—</span>
                            @endif
                            @if($item->catatan_verifikasi)
                                <div style="margin-top: 5px; font-size: 0.8rem; color: #64748b; background: #f8fafc; padding: 4px 10px; border-radius: 4px; border-left: 2px solid #8C643E;">
                                    Catatan: {{ $item->catatan_verifikasi }}
                                </div>
                            @endif
                        </td>
                        <td style="font-size: 0.85rem;">
                            @if($item->tanggal_pelaksanaan)
                                <div style="font-weight: 500; color: #334155;">{{ \Carbon\Carbon::parse($item->tanggal_pelaksanaan)->format('d/m/Y') }}</div>
                                <div style="font-size: 0.78rem; color: #94a3b8;">{{ $item->tempat ?? 'Gedung Gereja' }}</div>
                            @else
                                <span style="color: #cbd5e1; font-style: italic; font-size: 0.82rem;">Menunggu</span>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            @php
                                $statusStyle = match($item->status) {
                                    'Disetujui'           => 'background:#dcfce7; color:#166534;',
                                    'Menunggu Verifikasi' => 'background:#fef9c3; color:#854d0e;',
                                    'Ditolak'             => 'background:#fee2e2; color:#991b1b;',
                                    default               => 'background:#f1f5f9; color:#64748b;',
                                };
                            @endphp
                            <span style="{{ $statusStyle }} display:inline-block; padding: 4px 12px; border-radius: 999px; font-size: 0.78rem; font-weight: 600; white-space: nowrap;">
                                {{ $item->status }}
                            </span>
                        </td>
                        <td style="text-align: center;">
                            @if($item->berkas_resmi && $item->status === 'Disetujui')
                                <a href="{{ route('jemaat.sakramen.download-sertifikat', $item) }}"
                                    style="font-size: 0.8rem; color: #8C643E; text-decoration: none; font-weight: 600; border: 1px solid #d4a96a; padding: 4px 12px; border-radius: 6px; white-space: nowrap; display: inline-block;">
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
                        <td colspan="7" style="text-align: center; padding: 50px 20px; color: #94a3b8;">
                            <div style="font-size: 1rem; margin-bottom: 8px; color: #cbd5e1;">Belum ada pengajuan sakramen</div>
                            <a href="{{ route('jemaat.sakramen.create') }}" style="color: #8C643E; font-size: 0.88rem; text-decoration: none; font-weight: 500;">
                                Ajukan sekarang &rarr;
                            </a>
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
