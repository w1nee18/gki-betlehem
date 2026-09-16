@extends('layouts.admin')
@section('title', 'Permohonan Doa Jemaat')
@section('content')
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 class="page-greeting" style="margin-bottom: 4px;">Permohonan Doa Jemaat</h2>
        <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Pelayanan pastoral & pokok doa syafaat dari jemaat GKI Betlehem</p>
    </div>
    <div>
        <a href="{{ route('informations.doa') }}" target="_blank" class="btn-admin-secondary" style="padding: 9px 16px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; color: #334155; background: #fff;">
            <i class="fas fa-globe"></i> Lihat Pokok Doa Publik
        </a>
    </div>
</div>

{{-- Kartu Ringkasan Status --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #f59e0b; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Permohonan Baru</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #d97706;">
            {{ $totalBaru }} Pokok
        </div>
    </div>
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #3b82f6; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Sedang Didoakan</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #2563eb;">
            {{ $totalDidoakan }} Pokok
        </div>
    </div>
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #10b981; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Selesai Didoakan</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #059669;">
            {{ $totalSelesai }} Pokok
        </div>
    </div>
</div>

{{-- Bar Filter --}}
<div class="admin-card" style="margin-bottom: 20px; padding: 16px 20px;">
    <form method="GET" action="{{ route('admin.permohonan-doa.index') }}" style="display: flex; gap: 14px; align-items: center; flex-wrap: wrap;">
        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Status:</label>
            <select name="status" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem;" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="Baru" {{ $status == 'Baru' ? 'selected' : '' }}>Baru</option>
                <option value="Didoakan" {{ $status == 'Didoakan' ? 'selected' : '' }}>Sedang Didoakan</option>
                <option value="Selesai" {{ $status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>

        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Kategori:</label>
            <select name="kategori" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem;" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach($kategoriList as $k)
                    <option value="{{ $k }}" {{ $kategori == $k ? 'selected' : '' }}>{{ $k }}</option>
                @endforeach
            </select>
        </div>

        @if($status || $kategori)
            <a href="{{ route('admin.permohonan-doa.index') }}" style="color: #64748b; font-size: 0.85rem; text-decoration: none; padding: 6px 12px; background: #f1f5f9; border-radius: 6px;">
                <i class="fas fa-undo"></i> Reset
            </a>
        @endif
    </form>
</div>

{{-- Tabel Permohonan Doa --}}
<div class="admin-card">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">No</th>
                    <th style="width: 160px;">Pengaju</th>
                    <th style="width: 120px;">Kategori</th>
                    <th>Pokok Permohonan Doa</th>
                    <th style="width: 120px; text-align: center;">Tgl Masuk</th>
                    <th style="width: 140px; text-align: center;">Status</th>
                    <th style="width: 120px; text-align: center;">Publikasi</th>
                    <th style="width: 70px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($doaList as $i => $item)
                    <tr>
                        <td style="text-align: center;">{{ $doaList->firstItem() + $i }}</td>
                        <td>
                            @if($item->is_anonim)
                                <span class="badge gray" style="font-size: 0.8rem; margin-bottom: 2px;">
                                    <i class="fas fa-user-secret"></i> Anonim
                                </span>
                                @if($item->jemaat)
                                    <div style="font-size: 0.78rem; color: #94a3b8;" title="Nama asli hanya terlihat oleh Majelis/Sekretariat">
                                        ({{ $item->jemaat->nama }})
                                    </div>
                                @endif
                            @else
                                <div style="font-weight: 600; color: #1e293b; font-size: 0.9rem;">
                                    {{ $item->jemaat->nama ?? 'Jemaat' }}
                                </div>
                                <div style="font-size: 0.8rem; color: #64748b;">
                                    {{ $item->jemaat?->sektor?->nama_wilayah ?? '-' }}
                                </div>
                            @endif
                        </td>
                        <td>
                            <span class="badge blue" style="font-size: 0.82rem;">
                                {{ $item->kategori ?? 'Umum' }}
                            </span>
                        </td>
                        <td>
                            <div style="font-size: 0.88rem; color: #334155; line-height: 1.5;">
                                {{ $item->isi_permohonan }}
                            </div>
                        </td>
                        <td style="text-align: center; font-size: 0.85rem; color: #64748b;">
                            {{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y') }}
                        </td>
                        <td style="text-align: center;">
                            <form action="{{ route('admin.permohonan-doa.status', $item) }}" method="POST">
                                @csrf @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="form-control" style="height: 30px; font-size: 0.8rem; padding: 2px 6px; border-radius: 4px; font-weight: 600; color: {{ match($item->status) { 'Baru' => '#d97706', 'Didoakan' => '#2563eb', 'Selesai' => '#059669', default => '#475569' } }};">
                                    <option value="Baru" {{ $item->status == 'Baru' ? 'selected' : '' }}>Baru</option>
                                    <option value="Didoakan" {{ $item->status == 'Didoakan' ? 'selected' : '' }}>Didoakan</option>
                                    <option value="Selesai" {{ $item->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                </select>
                            </form>
                        </td>
                        <td style="text-align: center;">
                            <form action="{{ route('admin.permohonan-doa.toggle-publik', $item) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn-sm" style="background: {{ $item->is_publik ? '#10b981' : '#cbd5e1' }}; color: {{ $item->is_publik ? '#fff' : '#475569' }}; border: none; border-radius: 9999px; padding: 4px 10px; font-size: 0.78rem; cursor: pointer;" title="Klik untuk toggle publikasi ke website">
                                    <i class="fas {{ $item->is_publik ? 'fa-eye' : 'fa-eye-slash' }}"></i>
                                    {{ $item->is_publik ? 'Publik' : 'Privat' }}
                                </button>
                            </form>
                        </td>
                        <td class="action-cell" style="text-align: center;">
                            <form action="{{ route('admin.permohonan-doa.destroy', $item) }}" method="POST" style="display: inline;">
                                @csrf @method('DELETE')
                                <button type="button" class="btn-sm btn-delete" onclick="confirmDelete(this.closest('form'))">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px; color: #94a3b8;">
                            <i class="fas fa-praying-hands" style="font-size: 2.2rem; display: block; margin-bottom: 8px; opacity: 0.4;"></i>
                            Belum ada permohonan doa pada filter ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($doaList->hasPages())
        <div class="pagination-wrapper" style="padding: 16px;">
            {{ $doaList->links() }}
        </div>
    @endif
</div>
@endsection
