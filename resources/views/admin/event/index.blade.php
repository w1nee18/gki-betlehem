@extends('layouts.admin')
@section('title', 'Manajemen Event Gereja')
@section('content')
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 class="page-greeting" style="margin-bottom: 4px;">Kegiatan & Event Gereja</h2>
        <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Pengelolaan kegiatan non-rutin jemaat (Retreat, Natal, Paskah, Bazar, dll)</p>
    </div>
    <div>
        <a href="{{ route('admin.event.create') }}" class="btn-admin-primary" style="padding: 9px 18px; font-size: 0.88rem; display: inline-flex; align-items: center; gap: 8px; border-radius: 8px; background: #8C643E; color: #fff; text-decoration: none; font-weight: 600;">
            <i class="fas fa-plus"></i> Buat Event Baru
        </a>
    </div>
</div>

{{-- Bar Filter --}}
<div class="admin-card" style="margin-bottom: 20px; padding: 16px 20px;">
    <form method="GET" action="{{ route('admin.event.index') }}" style="display: flex; gap: 14px; align-items: center; flex-wrap: wrap;">
        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Status Event:</label>
            <select name="status" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem;" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="Draft" {{ $status == 'Draft' ? 'selected' : '' }}>Draft (Konsep)</option>
                <option value="Publish" {{ $status == 'Publish' ? 'selected' : '' }}>Publish (Pendaftaran Dibuka)</option>
                <option value="Selesai" {{ $status == 'Selesai' ? 'selected' : '' }}>Selesai (Kegiatan Selesai)</option>
            </select>
        </div>

        @if($status)
            <a href="{{ route('admin.event.index') }}" style="color: #64748b; font-size: 0.85rem; text-decoration: none; padding: 6px 12px; background: #f1f5f9; border-radius: 6px;">
                <i class="fas fa-undo"></i> Reset
            </a>
        @endif
    </form>
</div>

{{-- Grid Event --}}
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 20px;">
    @forelse($events as $ev)
        <div class="admin-card" style="padding: 0; overflow: hidden; display: flex; flex-direction: column;">
            @if($ev->foto)
                <img src="{{ asset('storage/' . $ev->foto) }}" alt="{{ $ev->nama_event }}" style="width: 100%; height: 160px; object-fit: cover;">
            @else
                <div style="width: 100%; height: 120px; background: linear-gradient(135deg, #8C643E 0%, #a4784e 100%); display: flex; align-items: center; justify-content: center; color: rgba(255,255,255,0.8); font-size: 2.5rem;">
                    <i class="fas fa-calendar-star"></i>
                </div>
            @endif

            <div style="padding: 20px; flex: 1; display: flex; flex-direction: column;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px;">
                    <span class="badge {{ match($ev->status) {
                        'Publish' => 'green',
                        'Draft' => 'yellow',
                        'Selesai' => 'gray',
                        default => 'blue'
                    } }}">
                        {{ $ev->status }}
                    </span>
                    <span style="font-size: 0.82rem; color: #64748b; font-weight: 500;">
                        <i class="fas fa-users"></i> {{ $ev->pendaftaran_event_count }} {{ $ev->kuota ? "/ {$ev->kuota}" : '' }} Peserta
                    </span>
                </div>

                <h3 style="font-size: 1.1rem; font-weight: 700; color: #1e293b; margin: 0 0 8px 0;">
                    {{ $ev->nama_event }}
                </h3>

                <p style="font-size: 0.86rem; color: #64748b; margin: 0 0 16px 0; line-height: 1.5; flex: 1;">
                    {{ Str::limit($ev->deskripsi, 100) }}
                </p>

                <div style="font-size: 0.84rem; color: #475569; border-top: 1px solid #f1f5f9; padding-top: 12px; margin-bottom: 16px;">
                    <div style="margin-bottom: 4px;">
                        <i class="fas fa-clock" style="width: 16px; color: #8C643E;"></i>
                        {{ \Carbon\Carbon::parse($ev->tanggal_mulai)->translatedFormat('d M Y, H:i') }} WIT
                    </div>
                    @if($ev->tempat)
                        <div>
                            <i class="fas fa-map-marker-alt" style="width: 16px; color: #8C643E;"></i>
                            {{ $ev->tempat }}
                        </div>
                    @endif
                </div>

                <div style="display: flex; gap: 8px; justify-content: space-between; align-items: center; pt-2;">
                    <a href="{{ route('admin.event.peserta', $ev) }}" style="padding: 7px 12px; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.82rem; font-weight: 600; color: #1e293b; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fas fa-user-check"></i> Peserta ({{ $ev->pendaftaran_event_count }})
                    </a>

                    <div style="display: flex; gap: 6px;">
                        <a href="{{ route('admin.event.edit', $ev) }}" class="btn-sm btn-edit" title="Edit Event">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.event.destroy', $ev) }}" method="POST" style="display: inline;">
                            @csrf @method('DELETE')
                            <button type="button" class="btn-sm btn-delete" onclick="confirmDelete(this.closest('form'))" title="Hapus Event">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div style="grid-column: 1 / -1;" class="admin-card">
            <div style="text-align: center; padding: 40px; color: #94a3b8;">
                <i class="fas fa-calendar-times" style="font-size: 2.2rem; display: block; margin-bottom: 8px; opacity: 0.4;"></i>
                Belum ada kegiatan/event yang terdaftar.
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
