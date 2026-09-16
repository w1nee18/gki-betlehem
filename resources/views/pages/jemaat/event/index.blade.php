@extends('layouts.admin')
@section('title', 'Katalog Event Gereja')
@section('content')
<div style="margin-bottom: 24px;">
    <h2 class="page-greeting" style="margin-bottom: 4px;">Kegiatan & Event Jemaat</h2>
    <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Daftar dan ikuti kegiatan rohani, persekutuan, dan perayaan gerejawi</p>
</div>

@if(session('warning'))
    <div style="margin-bottom: 20px; background-color: #fffbeb; border: 1px solid #fef3c7; color: #92400e; padding: 12px 16px; border-radius: 8px; font-size: 0.9rem;">
        <i class="fas fa-exclamation-circle"></i> {{ session('warning') }}
    </div>
@endif

<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 24px;">
    @forelse($events as $ev)
        @php
            $isRegistered = in_array($ev->id, $registeredEventIds);
            $isFull = $ev->kuota !== null && $ev->pendaftaran_event_count >= $ev->kuota;
        @endphp

        <div class="admin-card" style="padding: 0; overflow: hidden; display: flex; flex-direction: column; border: 1px solid #e2e8f0; transition: transform 0.2s, box-shadow 0.2s;">
            @if($ev->foto)
                <img src="{{ asset('storage/' . $ev->foto) }}" alt="{{ $ev->nama_event }}" style="width: 100%; height: 180px; object-fit: cover;">
            @else
                <div style="width: 100%; height: 140px; background: linear-gradient(135deg, #8C643E 0%, #a4784e 100%); display: flex; align-items: center; justify-content: center; color: rgba(255,255,255,0.8); font-size: 2.5rem;">
                    <i class="fas fa-calendar-alt"></i>
                </div>
            @endif

            <div style="padding: 20px; flex: 1; display: flex; flex-direction: column;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    @if($isRegistered)
                        <span class="badge green" style="font-size: 0.8rem; padding: 4px 10px;">
                            <i class="fas fa-check-circle"></i> Anda Sudah Terdaftar
                        </span>
                    @elseif($isFull)
                        <span class="badge red" style="font-size: 0.8rem; padding: 4px 10px;">
                            <i class="fas fa-ban"></i> Kuota Penuh
                        </span>
                    @else
                        <span class="badge blue" style="font-size: 0.8rem; padding: 4px 10px;">
                            <i class="fas fa-door-open"></i> Pendaftaran Dibuka
                        </span>
                    @endif

                    <span style="font-size: 0.82rem; color: #64748b;">
                        <i class="fas fa-users"></i> {{ $ev->pendaftaran_event_count }} {{ $ev->kuota ? "/ {$ev->kuota}" : '' }} Peserta
                    </span>
                </div>

                <h3 style="font-size: 1.15rem; font-weight: 700; color: #1e293b; margin: 0 0 8px 0;">
                    {{ $ev->nama_event }}
                </h3>

                <p style="font-size: 0.88rem; color: #64748b; margin: 0 0 16px 0; line-height: 1.5; flex: 1;">
                    {{ $ev->deskripsi }}
                </p>

                <div style="font-size: 0.85rem; color: #475569; background: #f8fafc; padding: 12px; border-radius: 8px; margin-bottom: 18px;">
                    <div style="margin-bottom: 6px;">
                        <i class="fas fa-clock" style="width: 16px; color: #8C643E;"></i>
                        <strong>Mulai:</strong> {{ \Carbon\Carbon::parse($ev->tanggal_mulai)->translatedFormat('d F Y, H:i') }} WIT
                    </div>
                    @if($ev->tanggal_selesai)
                        <div style="margin-bottom: 6px;">
                            <i class="fas fa-hourglass-end" style="width: 16px; color: #8C643E;"></i>
                            <strong>Selesai:</strong> {{ \Carbon\Carbon::parse($ev->tanggal_selesai)->translatedFormat('d F Y, H:i') }} WIT
                        </div>
                    @endif
                    @if($ev->tempat)
                        <div>
                            <i class="fas fa-map-marker-alt" style="width: 16px; color: #8C643E;"></i>
                            <strong>Lokasi:</strong> {{ $ev->tempat }}
                        </div>
                    @endif
                </div>

                <div>
                    @if($isRegistered)
                        <form action="{{ route('jemaat.event.batal', $ev) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan keikutsertaan dalam kegiatan ini?');">
                            @csrf
                            <button type="submit" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; color: #dc2626; font-size: 0.88rem; font-weight: 600; cursor: pointer;">
                                <i class="fas fa-user-times"></i> Batalkan Pendaftaran
                            </button>
                        </form>
                    @elseif($isFull)
                        <button type="button" disabled style="width: 100%; padding: 10px; border-radius: 8px; border: none; background: #e2e8f0; color: #94a3b8; font-size: 0.88rem; font-weight: 600; cursor: not-allowed;">
                            Kuota Telah Terpenuhi
                        </button>
                    @else
                        <form action="{{ route('jemaat.event.daftar', $ev) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-submit" style="width: 100%; padding: 11px; border-radius: 8px; font-weight: 600; font-size: 0.9rem;">
                                <i class="fas fa-user-plus"></i> Daftar Sekarang
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div style="grid-column: 1 / -1;" class="admin-card">
            <div style="text-align: center; padding: 40px; color: #94a3b8;">
                <i class="fas fa-calendar-check" style="font-size: 2.2rem; display: block; margin-bottom: 10px; opacity: 0.4;"></i>
                Saat ini belum ada kegiatan gereja yang membuka pendaftaran.
            </div>
        </div>
    @endforelse
</div>

@if($events->hasPages())
    <div class="pagination-wrapper" style="margin-top: 24px;">
        {{ $events->links() }}
    </div>
@endif
@endsection
