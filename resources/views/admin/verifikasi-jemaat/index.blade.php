@extends('layouts.admin')
@section('title', 'Verifikasi Akun Jemaat')
@section('content')
<div style="margin-bottom: 24px;">
    <h2 class="page-greeting" style="margin-bottom: 4px;">Verifikasi Pendaftaran Akun Jemaat</h2>
    <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Tinjau kecocokan data pendaftaran mandiri dengan data keanggotaan warga jemaat</p>
</div>

{{-- Ringkasan --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #f59e0b; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Menunggu Verifikasi</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #d97706;">{{ $totalMenunggu }}</div>
    </div>
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #10b981; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Akun Terverifikasi (Aktif)</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #059669;">{{ $totalAktif }}</div>
    </div>
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #ef4444; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Pendaftaran Ditolak</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #dc2626;">{{ $totalDitolak }}</div>
    </div>
</div>

{{-- Filter --}}
<div class="admin-card" style="margin-bottom: 20px; padding: 16px 20px;">
    <form method="GET" action="{{ route('admin.verifikasi-jemaat.index') }}" style="display: flex; gap: 14px; align-items: center; flex-wrap: wrap;">
        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Status Akun:</label>
            <select name="status" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem;" onchange="this.form.submit()">
                <option value="Menunggu Verifikasi" {{ $status == 'Menunggu Verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="Aktif" {{ $status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="Ditolak" {{ $status == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                <option value="" {{ $status == '' ? 'selected' : '' }}>Semua Status</option>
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
                    <th>Nama Jemaat</th>
                    <th style="width: 140px;">NIK</th>
                    <th style="width: 130px;">Sektor</th>
                    <th style="width: 130px;">Tgl Daftar</th>
                    <th style="width: 140px; text-align: center;">Status Akun</th>
                    <th style="width: 160px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jemaatList as $i => $item)
                    @php
                        $stAkun = $item->status_akun ?: $item->status_keanggotaan;
                    @endphp
                    <tr>
                        <td style="text-align: center;">{{ $jemaatList->firstItem() + $i }}</td>
                        <td>
                            <div style="font-weight: 600; font-size: 0.92rem; color: #1e293b;">{{ $item->nama }}</div>
                            <div style="font-size: 0.8rem; color: #94a3b8;">
                                <i class="fas fa-envelope"></i> {{ $item->user->email ?? $item->email ?? '-' }}
                                @if($item->user?->no_hp || $item->no_tlp)
                                    &bull; <i class="fas fa-phone"></i> {{ $item->user?->no_hp ?? $item->no_tlp }}
                                @endif
                            </div>
                        </td>
                        <td style="font-size: 0.85rem; font-family: monospace; color: #475569; font-weight: 600;">{{ $item->nik ?? '-' }}</td>
                        <td style="font-size: 0.85rem; color: #475569;">{{ $item->sektor?->nama_wilayah ?? 'Jemaat Induk' }}</td>
                        <td style="font-size: 0.85rem; color: #64748b;">
                            {{ $item->user ? $item->user->created_at->format('d/m/Y H:i') : ($item->tanggal_bergabung ? \Carbon\Carbon::parse($item->tanggal_bergabung)->format('d/m/Y') : '-') }}
                        </td>
                        <td style="text-align: center;">
                            <span class="badge {{ match($stAkun) {
                                'Aktif' => 'green',
                                'Menunggu Verifikasi' => 'yellow',
                                'Ditolak' => 'red',
                                default => 'gray'
                            } }}">{{ $stAkun }}</span>
                        </td>
                        <td style="text-align: center;">
                            <div style="display: inline-flex; gap: 6px; align-items: center; justify-content: center;">
                                <a href="{{ route('admin.verifikasi-jemaat.show', $item) }}" class="btn-sm btn-info" title="Periksa Detail Pendaftaran" style="padding: 5px 10px; font-size: 0.8rem; text-decoration: none;">
                                    <i class="fas fa-eye"></i> Detail
                                </a>

                                @if($stAkun === 'Menunggu Verifikasi')
                                    <form action="{{ route('admin.verifikasi-jemaat.verifikasi', $item) }}" method="POST" style="display: inline;">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status_akun" value="Aktif">
                                        <button type="submit" class="btn-sm btn-edit" title="Setujui Akun" onclick="return confirm('Setujui pendaftaran akun untuk {{ $item->nama }}?')" style="padding: 5px 9px;">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px; color: #94a3b8;">
                            <i class="fas fa-user-check" style="font-size: 2rem; display: block; margin-bottom: 8px; opacity: 0.4;"></i>
                            Tidak ada data pendaftaran akun pada status ini.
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
