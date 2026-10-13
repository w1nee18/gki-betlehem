@extends('layouts.admin')
@section('title', 'Kegiatan Gereja')
@section('content')
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 class="page-greeting" style="margin-bottom: 4px;">Kegiatan Gereja</h2>
        <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Kelola kegiatan gereja dan pendaftaran peserta</p>
    </div>
    <a href="{{ route('admin.kegiatan.create') }}"
        style="padding: 10px 20px; background: #8C643E; color: #fff; border-radius: 8px; text-decoration: none; font-size: 0.88rem; font-weight: 600; display: inline-flex; align-items: center; gap: 8px;">
        <i class="fas fa-plus"></i> Tambah Kegiatan
    </a>
</div>

{{-- Ringkasan --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #8C643E; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Total Kegiatan</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #8C643E;">{{ $totalKegiatan }}</div>
    </div>
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #10b981; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Pendaftaran Dibuka</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #059669;">{{ $totalDibuka }}</div>
    </div>
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #6366f1; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Selesai</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #4f46e5;">{{ $totalSelesai }}</div>
    </div>
</div>

{{-- Filter --}}
<div class="admin-card" style="margin-bottom: 20px; padding: 16px 20px;">
    <form method="GET" action="{{ route('admin.kegiatan.index') }}" style="display: flex; gap: 14px; align-items: center; flex-wrap: wrap;">
        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Status:</label>
            <select name="status" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem;" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="Pendaftaran Dibuka" {{ $status == 'Pendaftaran Dibuka' ? 'selected' : '' }}>Pendaftaran Dibuka</option>
                <option value="Ditutup" {{ $status == 'Ditutup' ? 'selected' : '' }}>Ditutup</option>
                <option value="Selesai" {{ $status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>
        @if($status)
            <a href="{{ route('admin.kegiatan.index') }}" style="color: #64748b; font-size: 0.85rem; text-decoration: none; padding: 6px 12px; background: #f1f5f9; border-radius: 6px;">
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
                    <th>Nama Kegiatan</th>
                    <th style="width: 120px;">Tanggal</th>
                    <th style="width: 140px;">Tempat</th>
                    <th style="width: 110px; text-align: center;">Peserta</th>
                    <th style="width: 140px; text-align: center;">Status</th>
                    <th style="width: 120px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kegiatanList as $i => $item)
                    <tr>
                        <td style="text-align: center;">{{ $kegiatanList->firstItem() + $i }}</td>
                        <td>
                            <div style="font-weight: 600; color: #1e293b; font-size: 0.92rem;">{{ $item->nama_kegiatan }}</div>
                            @if($item->deskripsi)
                                <div style="font-size: 0.8rem; color: #94a3b8; margin-top: 2px;">{{ Str::limit($item->deskripsi, 60) }}</div>
                            @endif
                        </td>
                        <td style="font-size: 0.85rem; color: #475569;">
                            {{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d/m/Y') }}
                        </td>
                        <td style="font-size: 0.85rem; color: #475569;">{{ $item->tempat ?? '-' }}</td>
                        <td style="text-align: center;">
                            <span style="font-weight: 700; color: #8C643E;">{{ $item->pendaftaran_count }}</span>
                            <span style="color: #94a3b8; font-size: 0.82rem;">/ {{ $item->kuota ?? '∞' }}</span>
                        </td>
                        <td style="text-align: center;">
                            <span class="badge {{ match($item->status) {
                                'Pendaftaran Dibuka' => 'green',
                                'Ditutup' => 'yellow',
                                'Selesai' => 'gray',
                                default => 'gray'
                            } }}">{{ $item->status }}</span>
                        </td>
                        <td class="action-cell" style="text-align: center;">
                            <a href="{{ route('admin.kegiatan.show', $item) }}" class="btn-sm btn-edit" title="Detail & Peserta"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('admin.kegiatan.edit', $item) }}" class="btn-sm btn-edit" title="Edit"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('admin.kegiatan.destroy', $item) }}" method="POST" style="display: inline;"
                                onsubmit="return confirm('Yakin ingin menghapus kegiatan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-sm btn-hapus" title="Hapus"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px; color: #94a3b8;">
                            <i class="fas fa-calendar-alt" style="font-size: 2rem; display: block; margin-bottom: 8px; opacity: 0.4;"></i>
                            Belum ada kegiatan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($kegiatanList->hasPages())
        <div class="pagination-wrapper" style="padding: 16px;">{{ $kegiatanList->links() }}</div>
    @endif
</div>
@endsection
