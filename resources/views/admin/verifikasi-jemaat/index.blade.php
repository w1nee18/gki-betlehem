@extends('layouts.admin')
@section('title', 'Verifikasi Keanggotaan Jemaat')
@section('content')
<div style="margin-bottom: 24px;">
    <h2 class="page-greeting" style="margin-bottom: 4px;">Verifikasi Keanggotaan Jemaat</h2>
    <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Tinjau dan verifikasi pendaftaran keanggotaan jemaat baru</p>
</div>

{{-- Ringkasan --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #f59e0b; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Menunggu Verifikasi</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #d97706;">{{ $totalMenunggu }}</div>
    </div>
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #10b981; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Aktif</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #059669;">{{ $totalAktif }}</div>
    </div>
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #ef4444; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Ditolak</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #dc2626;">{{ $totalDitolak }}</div>
    </div>
</div>

{{-- Filter --}}
<div class="admin-card" style="margin-bottom: 20px; padding: 16px 20px;">
    <form method="GET" action="{{ route('admin.verifikasi-jemaat.index') }}" style="display: flex; gap: 14px; align-items: center; flex-wrap: wrap;">
        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Status:</label>
            <select name="status" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem;" onchange="this.form.submit()">
                <option value="Menunggu Verifikasi" {{ $status == 'Menunggu Verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="Aktif" {{ $status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="Ditolak" {{ $status == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                <option value="" {{ $status == '' ? 'selected' : '' }}>Semua</option>
            </select>
        </div>
    </form>
</div>

{{-- Tabel --}}
<div class="admin-card">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">No</th>
                    <th>Nama</th>
                    <th style="width: 130px;">NIK</th>
                    <th style="width: 130px;">Sektor</th>
                    <th style="width: 120px;">Tgl Daftar</th>
                    <th style="width: 140px; text-align: center;">Status</th>
                    <th style="width: 120px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jemaatList as $i => $item)
                    <tr>
                        <td style="text-align: center;">{{ $jemaatList->firstItem() + $i }}</td>
                        <td>
                            <div style="font-weight: 600; font-size: 0.92rem; color: #1e293b;">{{ $item->nama }}</div>
                            <div style="font-size: 0.8rem; color: #94a3b8;">{{ $item->user->email ?? '-' }}</div>
                        </td>
                        <td style="font-size: 0.85rem; font-family: monospace; color: #475569;">{{ $item->nik ?? '-' }}</td>
                        <td style="font-size: 0.85rem; color: #475569;">{{ $item->sektor?->nama_wilayah ?? '-' }}</td>
                        <td style="font-size: 0.85rem; color: #64748b;">{{ $item->tanggal_bergabung ? \Carbon\Carbon::parse($item->tanggal_bergabung)->format('d/m/Y') : '-' }}</td>
                        <td style="text-align: center;">
                            <span class="badge {{ match($item->status_keanggotaan) {
                                'Aktif' => 'green',
                                'Menunggu Verifikasi' => 'yellow',
                                'Ditolak' => 'red',
                                default => 'gray'
                            } }}">{{ $item->status_keanggotaan }}</span>
                        </td>
                        <td style="text-align: center;">
                            @if($item->status_keanggotaan === 'Menunggu Verifikasi')
                                <form action="{{ route('admin.verifikasi-jemaat.verifikasi', $item) }}" method="POST" style="display: inline;">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status_keanggotaan" value="Aktif">
                                    <button type="submit" class="btn-sm btn-edit" title="Setujui" onclick="return confirm('Setujui keanggotaan {{ $item->nama }}?')">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.verifikasi-jemaat.verifikasi', $item) }}" method="POST" style="display: inline;">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status_keanggotaan" value="Ditolak">
                                    <button type="submit" class="btn-sm btn-hapus" title="Tolak" onclick="return confirm('Tolak keanggotaan {{ $item->nama }}?')">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                            @else
                                <span style="color: #94a3b8; font-size: 0.82rem;">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px; color: #94a3b8;">
                            <i class="fas fa-user-check" style="font-size: 2rem; display: block; margin-bottom: 8px; opacity: 0.4;"></i>
                            Tidak ada data jemaat pada filter ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($jemaatList->hasPages())
        <div class="pagination-wrapper" style="padding: 16px;">{{ $jemaatList->links() }}</div>
    @endif
</div>
@endsection
