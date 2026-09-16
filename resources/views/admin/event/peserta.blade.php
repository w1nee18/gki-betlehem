@extends('layouts.admin')
@section('title', 'Daftar Peserta Event')
@section('content')
<div style="margin-bottom: 24px;">
    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
        <a href="{{ route('admin.event.index') }}" style="color: #8C643E; text-decoration: none; font-size: 0.9rem;">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Event
        </a>
    </div>
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
        <div>
            <h2 class="page-greeting" style="margin-bottom: 4px;">
                Daftar Peserta: {{ $event->nama_event }}
            </h2>
            <p style="color: #64748b; font-size: 0.9rem; margin: 0;">
                Waktu: {{ \Carbon\Carbon::parse($event->tanggal_mulai)->translatedFormat('d F Y, H:i') }} WIT | Lokasi: {{ $event->tempat ?? 'GKI Betlehem' }}
            </p>
        </div>
        <div>
            <span class="badge {{ match($event->status) {
                'Publish' => 'green',
                'Draft' => 'yellow',
                'Selesai' => 'gray',
                default => 'blue'
            } }}" style="font-size: 0.9rem; padding: 6px 14px;">
                Status: {{ $event->status }}
            </span>
        </div>
    </div>
</div>

{{-- Kartu Ringkasan Kehadiran --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #8C643E; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Total Terdaftar</div>
        <div style="font-size: 1.3rem; font-weight: 700; color: #1e293b;">
            {{ $peserta->total() }} {{ $event->kuota ? "/ {$event->kuota}" : '' }} Orang
        </div>
    </div>
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #10b981; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Hadir</div>
        <div style="font-size: 1.3rem; font-weight: 700; color: #059669;">
            {{ $totalHadir }} Orang
        </div>
    </div>
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #ef4444; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Tidak Hadir</div>
        <div style="font-size: 1.3rem; font-weight: 700; color: #dc2626;">
            {{ $totalTidakHadir }} Orang
        </div>
    </div>
</div>

{{-- Tabel Data Peserta & Absensi --}}
<div class="admin-card">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">No</th>
                    <th>Nama Jemaat</th>
                    <th style="width: 140px;">Sektor</th>
                    <th style="width: 130px;">No. Telepon</th>
                    <th style="width: 130px; text-align: center;">Tgl Mendaftar</th>
                    <th style="width: 130px; text-align: center;">Status Kehadiran</th>
                    <th style="width: 180px; text-align: center;">Update Kehadiran</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peserta as $i => $item)
                    <tr>
                        <td style="text-align: center;">{{ $peserta->firstItem() + $i }}</td>
                        <td>
                            <div style="font-weight: 600; color: #1e293b; font-size: 0.92rem;">
                                {{ $item->jemaat->nama ?? '-' }}
                            </div>
                            <div style="font-size: 0.8rem; color: #64748b; font-family: monospace;">
                                NIK: {{ $item->jemaat->nik ?? '-' }}
                            </div>
                        </td>
                        <td style="color: #475569; font-size: 0.88rem;">
                            {{ $item->jemaat?->sektor?->nama_wilayah ?? '-' }}
                        </td>
                        <td style="color: #475569; font-size: 0.88rem;">
                            {{ $item->jemaat->no_tlp ?? '-' }}
                        </td>
                        <td style="text-align: center; color: #64748b; font-size: 0.85rem;">
                            {{ \Carbon\Carbon::parse($item->tanggal_daftar)->translatedFormat('d/m/Y H:i') }}
                        </td>
                        <td style="text-align: center;">
                            <span class="badge {{ match($item->status_kehadiran) {
                                'Hadir' => 'green',
                                'Tidak Hadir' => 'red',
                                default => 'yellow'
                            } }}">
                                {{ $item->status_kehadiran }}
                            </span>
                        </td>
                        <td style="text-align: center;">
                            <div style="display: inline-flex; gap: 4px;">
                                <form action="{{ route('admin.event.kehadiran', [$event, $item]) }}" method="POST" style="margin: 0;">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status_kehadiran" value="Hadir">
                                    <button type="submit" class="btn-sm" style="background: #10b981; color: #fff; border: none; border-radius: 4px; padding: 4px 8px; font-size: 0.78rem; cursor: pointer;" title="Tandai Hadir">
                                        <i class="fas fa-check"></i> Hadir
                                    </button>
                                </form>
                                <form action="{{ route('admin.event.kehadiran', [$event, $item]) }}" method="POST" style="margin: 0;">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status_kehadiran" value="Tidak Hadir">
                                    <button type="submit" class="btn-sm" style="background: #ef4444; color: #fff; border: none; border-radius: 4px; padding: 4px 8px; font-size: 0.78rem; cursor: pointer;" title="Tandai Tidak Hadir">
                                        <i class="fas fa-times"></i> Absen
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px; color: #94a3b8;">
                            <i class="fas fa-user-friends" style="font-size: 2rem; display: block; margin-bottom: 8px; opacity: 0.4;"></i>
                            Belum ada jemaat yang mendaftar pada kegiatan ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($peserta->hasPages())
        <div class="pagination-wrapper" style="padding: 16px;">
            {{ $peserta->links() }}
        </div>
    @endif
</div>
@endsection
