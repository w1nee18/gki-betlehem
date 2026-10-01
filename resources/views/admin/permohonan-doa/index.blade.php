@extends('layouts.admin')
@section('title', 'Permohonan Doa Jemaat')
@section('content')

{{-- Header Halaman --}}
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 class="page-greeting" style="margin-bottom: 4px;">Permohonan Doa Jemaat</h2>
        <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Daftar pokok doa syafaat yang masuk dari jemaat</p>
    </div>
    <div>
        <a href="{{ url('/#pokok-doa') }}" target="_blank" class="btn-admin-secondary" style="padding: 9px 16px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; color: #334155; background: #fff;">
            Lihat Kotak Doa di Beranda
        </a>
    </div>
</div>

{{-- Tabel Data --}}
<div class="admin-card">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">No</th>
                    <th style="width: 170px;">Tanggal Masuk</th>
                    <th>Pokok Permohonan Doa</th>
                    <th style="width: 80px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($doaList as $i => $item)
                    <tr>
                        <td style="text-align: center; color: #94a3b8;">
                            {{ $doaList->firstItem() + $i }}
                        </td>
                        <td style="font-size: 0.88rem; color: #475569; white-space: nowrap;">
                            <div style="font-weight: 500; color: #1e293b;">
                                {{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->translatedFormat('d F Y') }}
                            </div>
                            <div style="font-size: 0.8rem; color: #94a3b8;">
                                {{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('H:i') }} WIT
                            </div>
                        </td>
                        <td style="font-size: 0.9rem; color: #334155; line-height: 1.6;">
                            {{ $item->isi_permohonan }}
                        </td>
                        <td class="action-cell" style="text-align: center;">
                            <form action="{{ route('admin.permohonan-doa.destroy', $item) }}" method="POST" style="display: inline;">
                                @csrf @method('DELETE')
                                <button type="button" class="btn-sm btn-delete" onclick="confirmDelete(this.closest('form'))" title="Hapus Pokok Doa">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 48px 20px; color: #94a3b8;">
                            Belum ada permohonan doa yang masuk.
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
