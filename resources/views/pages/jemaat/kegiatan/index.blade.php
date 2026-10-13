@extends('layouts.admin')
@section('title', 'Kegiatan Gereja')
@section('content')
<div style="margin-bottom: 28px;">
    <h2 class="page-greeting" style="margin-bottom: 4px;">Kegiatan Gereja</h2>
    <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Daftar kegiatan yang tersedia untuk diikuti</p>
</div>

@if($kegiatanList->isEmpty())
    <div class="admin-card" style="padding: 50px 20px; text-align: center;">
        <i class="fas fa-calendar-alt" style="font-size: 2.5rem; color: #cbd5e1; margin-bottom: 12px; display: block;"></i>
        <div style="color: #94a3b8; font-size: 0.95rem;">Belum ada kegiatan yang tersedia saat ini.</div>
    </div>
@else
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); gap: 20px;">
        @foreach($kegiatanList as $item)
            <div class="admin-card" style="padding: 0; overflow: hidden;">
                @if($item->poster)
                    <div style="height: 160px; background: url('{{ asset('storage/' . $item->poster) }}') center/cover no-repeat; border-bottom: 1px solid #f1f5f9;"></div>
                @else
                    <div style="height: 80px; background: linear-gradient(135deg, #8C643E 0%, #b8956a 100%); display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-calendar-check" style="color: rgba(255,255,255,0.3); font-size: 2rem;"></i>
                    </div>
                @endif

                <div style="padding: 20px;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
                        <h3 style="margin: 0; font-size: 1rem; font-weight: 700; color: #1e293b; line-height: 1.3;">{{ $item->nama_kegiatan }}</h3>
                    </div>

                    @if($item->deskripsi)
                        <p style="font-size: 0.85rem; color: #64748b; margin: 0 0 14px 0; line-height: 1.5;">{{ Str::limit($item->deskripsi, 100) }}</p>
                    @endif

                    <div style="display: flex; flex-direction: column; gap: 6px; font-size: 0.82rem; color: #475569; margin-bottom: 16px;">
                        <div><i class="fas fa-calendar" style="width: 16px; color: #8C643E;"></i> {{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('d F Y') }}
                            @if($item->tanggal_selesai) — {{ \Carbon\Carbon::parse($item->tanggal_selesai)->translatedFormat('d F Y') }} @endif
                        </div>
                        @if($item->tempat)
                            <div><i class="fas fa-map-marker-alt" style="width: 16px; color: #8C643E;"></i> {{ $item->tempat }}</div>
                        @endif
                        <div><i class="fas fa-users" style="width: 16px; color: #8C643E;"></i>
                            <span style="font-weight: 600;">{{ $item->pendaftaran_count }}</span> / {{ $item->kuota ?? '∞' }} peserta
                        </div>
                    </div>

                    @if(in_array($item->id, $sudahDaftar))
                        <div style="display: flex; gap: 8px; align-items: center;">
                            <span style="flex: 1; text-align: center; padding: 9px; background: #dcfce7; color: #166534; border-radius: 8px; font-size: 0.85rem; font-weight: 600;">
                                <i class="fas fa-check-circle"></i> Sudah Terdaftar
                            </span>
                            <form action="{{ route('jemaat.kegiatan.batal', $item) }}" method="POST" onsubmit="return confirm('Batalkan pendaftaran?')">
                                @csrf @method('DELETE')
                                <button type="submit" style="padding: 9px 14px; background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; border-radius: 8px; font-size: 0.82rem; font-weight: 600; cursor: pointer;">
                                    Batal
                                </button>
                            </form>
                        </div>
                    @elseif($item->kuota && $item->pendaftaran_count >= $item->kuota)
                        <div style="text-align: center; padding: 9px; background: #fee2e2; color: #991b1b; border-radius: 8px; font-size: 0.85rem; font-weight: 600;">
                            Kuota Penuh
                        </div>
                    @else
                        <form action="{{ route('jemaat.kegiatan.daftar', $item) }}" method="POST">
                            @csrf
                            <button type="submit" style="width: 100%; padding: 10px; background: #8C643E; color: #fff; border: none; border-radius: 8px; font-size: 0.88rem; font-weight: 600; cursor: pointer;">
                                Daftar Kegiatan
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    @if($kegiatanList->hasPages())
        <div class="pagination-wrapper" style="padding: 16px; margin-top: 20px;">{{ $kegiatanList->links() }}</div>
    @endif
@endif
@endsection
