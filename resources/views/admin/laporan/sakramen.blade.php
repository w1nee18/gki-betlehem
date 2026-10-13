@extends('layouts.admin')
@section('title', 'Laporan Pelayanan Sakramen')
@section('content')

{{-- Header --}}
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 class="page-greeting" style="margin-bottom: 4px;">Laporan Rekapitulasi Sakramen</h2>
        <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Rekap data pelaksanaan Baptisan Kudus, Peneguhan Sidi, Pernikahan, dan Pemakaman</p>
    </div>
    <a href="{{ route('admin.laporan.sakramen.pdf', request()->query()) }}" target="_blank"
        style="padding: 9px 18px; font-size: 0.88rem; display: inline-flex; align-items: center; gap: 8px; border-radius: 8px; background: #dc2626; color: #fff; text-decoration: none; font-weight: 600;">
        <i class="fas fa-file-pdf"></i> Unduh Laporan PDF
    </a>
</div>

{{-- Bar Filter --}}
<div class="admin-card" style="margin-bottom: 20px; padding: 16px 20px;">
    <form method="GET" action="{{ route('admin.laporan.sakramen') }}" style="display: flex; gap: 14px; align-items: center; flex-wrap: wrap;">
        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Jenis:</label>
            <select name="jenis_sakramen" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem;" onchange="this.form.submit()">
                <option value="">Semua Jenis Sakramen</option>
                <option value="Baptis"      {{ $jenisSakramen == 'Baptis'      ? 'selected' : '' }}>Baptisan Kudus</option>
                <option value="Sidi"        {{ $jenisSakramen == 'Sidi'        ? 'selected' : '' }}>Peneguhan Sidi</option>
                <option value="Pernikahan"  {{ $jenisSakramen == 'Pernikahan'  ? 'selected' : '' }}>Pernikahan</option>
                <option value="Pemakaman"   {{ $jenisSakramen == 'Pemakaman'   ? 'selected' : '' }}>Pemakaman</option>
            </select>
        </div>
        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Status:</label>
            <select name="status" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem;" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="Disetujui"           {{ $status == 'Disetujui'           ? 'selected' : '' }}>Disetujui</option>
                <option value="Menunggu Verifikasi" {{ $status == 'Menunggu Verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="Ditolak"             {{ $status == 'Ditolak'             ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>
        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Dari:</label>
            <input type="date" name="date_start" value="{{ $dateStart }}" class="form-control" style="height: 36px; font-size: 0.85rem;" onchange="this.form.submit()">
        </div>
        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Sampai:</label>
            <input type="date" name="date_end" value="{{ $dateEnd }}" class="form-control" style="height: 36px; font-size: 0.85rem;" onchange="this.form.submit()">
        </div>
        @if($jenisSakramen || $status || $dateStart || $dateEnd)
            <a href="{{ route('admin.laporan.sakramen') }}" style="color: #64748b; font-size: 0.85rem; text-decoration: none; padding: 6px 12px; background: #f1f5f9; border-radius: 6px;">
                <i class="fas fa-undo"></i> Reset
            </a>
        @endif
    </form>
</div>

{{-- ══════════════════════════════════════════════════ --}}
{{-- NILAI ANALITIK BAGIAN 1: Ringkasan Per Jenis       --}}
{{-- ══════════════════════════════════════════════════ --}}
<div style="margin-bottom: 8px;">
    <p style="font-size: 0.78rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.06em; margin: 0 0 10px 0;">Rekap Per Jenis Sakramen</p>
</div>
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px; margin-bottom: 20px;">
    <div style="background: #ffffff; padding: 18px 20px; border-radius: 12px; border-left: 4px solid #3b82f6; box-shadow: 0 2px 6px rgba(0,0,0,0.04); display: flex; justify-content: space-between; align-items: center;">
        <div>
            <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Baptisan Kudus</div>
            <div style="font-size: 1.5rem; font-weight: 800; color: #2563eb;">{{ $totalBaptis }}</div>
        </div>
        <div style="width: 44px; height: 44px; border-radius: 10px; background: #eff6ff; display: flex; align-items: center; justify-content: center;">
            <i class="fas fa-tint" style="color: #3b82f6; font-size: 1.1rem;"></i>
        </div>
    </div>
    <div style="background: #ffffff; padding: 18px 20px; border-radius: 12px; border-left: 4px solid #8b5cf6; box-shadow: 0 2px 6px rgba(0,0,0,0.04); display: flex; justify-content: space-between; align-items: center;">
        <div>
            <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Peneguhan Sidi</div>
            <div style="font-size: 1.5rem; font-weight: 800; color: #7c3aed;">{{ $totalSidi }}</div>
        </div>
        <div style="width: 44px; height: 44px; border-radius: 10px; background: #f5f3ff; display: flex; align-items: center; justify-content: center;">
            <i class="fas fa-hands-praying" style="color: #8b5cf6; font-size: 1.1rem;"></i>
        </div>
    </div>
    <div style="background: #ffffff; padding: 18px 20px; border-radius: 12px; border-left: 4px solid #ec4899; box-shadow: 0 2px 6px rgba(0,0,0,0.04); display: flex; justify-content: space-between; align-items: center;">
        <div>
            <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Pernikahan</div>
            <div style="font-size: 1.5rem; font-weight: 800; color: #db2777;">{{ $totalPernikahan }}</div>
        </div>
        <div style="width: 44px; height: 44px; border-radius: 10px; background: #fdf2f8; display: flex; align-items: center; justify-content: center;">
            <i class="fas fa-ring" style="color: #ec4899; font-size: 1.1rem;"></i>
        </div>
    </div>
    <div style="background: #ffffff; padding: 18px 20px; border-radius: 12px; border-left: 4px solid #6b7280; box-shadow: 0 2px 6px rgba(0,0,0,0.04); display: flex; justify-content: space-between; align-items: center;">
        <div>
            <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Pemakaman</div>
            <div style="font-size: 1.5rem; font-weight: 800; color: #4b5563;">{{ $totalPemakaman }}</div>
        </div>
        <div style="width: 44px; height: 44px; border-radius: 10px; background: #f9fafb; display: flex; align-items: center; justify-content: center;">
            <i class="fas fa-cross" style="color: #6b7280; font-size: 1.1rem;"></i>
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════════════════ --}}
{{-- NILAI ANALITIK BAGIAN 2: Ringkasan Per Status      --}}
{{-- ══════════════════════════════════════════════════ --}}
<div style="margin-bottom: 8px;">
    <p style="font-size: 0.78rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.06em; margin: 0 0 10px 0;">Rekap Berdasarkan Status Verifikasi</p>
</div>
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; margin-bottom: 24px;">
    <div style="background: #ffffff; padding: 16px 20px; border-radius: 12px; box-shadow: 0 2px 6px rgba(0,0,0,0.04); display: flex; align-items: center; gap: 16px;">
        <div style="width: 48px; height: 48px; border-radius: 12px; background: #f0fdf4; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <i class="fas fa-check-circle" style="color: #16a34a; font-size: 1.3rem;"></i>
        </div>
        <div>
            <div style="font-size: 0.82rem; color: #64748b;">Disetujui</div>
            <div style="font-size: 1.4rem; font-weight: 800; color: #15803d;">{{ $totalDisetujui }}</div>
            <div style="font-size: 0.75rem; color: #86efac;">
                {{ $totalSemua > 0 ? round(($totalDisetujui / $totalSemua) * 100) : 0 }}% dari total
            </div>
        </div>
    </div>
    <div style="background: #ffffff; padding: 16px 20px; border-radius: 12px; box-shadow: 0 2px 6px rgba(0,0,0,0.04); display: flex; align-items: center; gap: 16px;">
        <div style="width: 48px; height: 48px; border-radius: 12px; background: #fefce8; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <i class="fas fa-clock" style="color: #ca8a04; font-size: 1.3rem;"></i>
        </div>
        <div>
            <div style="font-size: 0.82rem; color: #64748b;">Menunggu Verifikasi</div>
            <div style="font-size: 1.4rem; font-weight: 800; color: #a16207;">{{ $totalMenunggu }}</div>
            <div style="font-size: 0.75rem; color: #fde047;">
                {{ $totalSemua > 0 ? round(($totalMenunggu / $totalSemua) * 100) : 0 }}% dari total
            </div>
        </div>
    </div>
    <div style="background: #ffffff; padding: 16px 20px; border-radius: 12px; box-shadow: 0 2px 6px rgba(0,0,0,0.04); display: flex; align-items: center; gap: 16px;">
        <div style="width: 48px; height: 48px; border-radius: 12px; background: #fef2f2; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <i class="fas fa-times-circle" style="color: #dc2626; font-size: 1.3rem;"></i>
        </div>
        <div>
            <div style="font-size: 0.82rem; color: #64748b;">Ditolak</div>
            <div style="font-size: 1.4rem; font-weight: 800; color: #b91c1c;">{{ $totalDitolak }}</div>
            <div style="font-size: 0.75rem; color: #fca5a5;">
                {{ $totalSemua > 0 ? round(($totalDitolak / $totalSemua) * 100) : 0 }}% dari total
            </div>
        </div>
    </div>
    <div style="background: #ffffff; padding: 16px 20px; border-radius: 12px; box-shadow: 0 2px 6px rgba(0,0,0,0.04); display: flex; align-items: center; gap: 16px; border: 2px solid #f1f5f9;">
        <div style="width: 48px; height: 48px; border-radius: 12px; background: #f8fafc; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <i class="fas fa-list-alt" style="color: #8C643E; font-size: 1.3rem;"></i>
        </div>
        <div>
            <div style="font-size: 0.82rem; color: #64748b;">Total Keseluruhan</div>
            <div style="font-size: 1.4rem; font-weight: 800; color: #8C643E;">{{ $totalSemua }}</div>
            <div style="font-size: 0.75rem; color: #94a3b8;">pengajuan sakramen</div>
        </div>
    </div>
</div>

{{-- Progress bar visual per jenis --}}
@if($totalSemua > 0)
<div class="admin-card" style="padding: 20px; margin-bottom: 24px;">
    <div style="font-size: 0.82rem; font-weight: 700; color: #475569; margin-bottom: 16px; text-transform: uppercase; letter-spacing: 0.05em;">Distribusi Jenis Sakramen</div>
    @foreach([['Baptisan Kudus', $totalBaptis, '#3b82f6'], ['Peneguhan Sidi', $totalSidi, '#8b5cf6'], ['Pernikahan', $totalPernikahan, '#ec4899'], ['Pemakaman', $totalPemakaman, '#6b7280']] as [$label, $count, $color])
        @php $pct = $totalSemua > 0 ? round(($count / $totalSemua) * 100) : 0; @endphp
        <div style="margin-bottom: 12px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px;">
                <span style="font-size: 0.85rem; color: #334155; font-weight: 500;">{{ $label }}</span>
                <span style="font-size: 0.85rem; font-weight: 700; color: {{ $color }};">{{ $count }} ({{ $pct }}%)</span>
            </div>
            <div style="height: 8px; background: #f1f5f9; border-radius: 999px; overflow: hidden;">
                <div style="height: 100%; width: {{ $pct }}%; background: {{ $color }}; border-radius: 999px; transition: width 0.5s ease;"></div>
            </div>
        </div>
    @endforeach
</div>
@endif

{{-- Tabel Detail --}}
<div class="admin-card">
    <div style="padding: 14px 20px; border-bottom: 1px solid #f1f5f9;">
        <span style="font-size: 0.88rem; font-weight: 600; color: #1e293b;">
            Detail Data ({{ $sakramen->count() }} record)
        </span>
    </div>
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">No</th>
                    <th style="width: 140px;">Jenis Sakramen</th>
                    <th>Nama Pemohon</th>
                    <th style="width: 130px;">Sektor</th>
                    <th style="width: 100px; text-align: center;">Tgl Diajukan</th>
                    <th style="width: 110px; text-align: center;">Tgl Terlaksana</th>
                    <th>Tempat Pelaksanaan</th>
                    <th style="width: 130px; text-align: center;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sakramen as $i => $item)
                    <tr>
                        <td style="text-align: center;">{{ $i + 1 }}</td>
                        <td style="font-weight: 600; color: #8C643E;">{{ $item->jenis_sakramen }}</td>
                        <td>
                            <div style="font-weight: 600; color: #1e293b;">{{ $item->jemaat->nama ?? '-' }}</div>
                            @if($item->jenis_sakramen === 'Pernikahan' && $item->detailPernikahan)
                                <div style="font-size: 0.8rem; color: #64748b;">Pasangan: {{ $item->detailPernikahan->nama_pasangan }}</div>
                            @elseif($item->jenis_sakramen === 'Pemakaman' && $item->detailPemakaman)
                                <div style="font-size: 0.8rem; color: #64748b;">Almarhum: {{ $item->detailPemakaman->nama_almarhum }}</div>
                            @endif
                        </td>
                        <td style="color: #475569;">{{ $item->jemaat?->sektor?->nama_wilayah ?? '-' }}</td>
                        <td style="text-align: center; color: #64748b;">{{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y') }}</td>
                        <td style="text-align: center; font-weight: 500;">
                            {{ $item->tanggal_pelaksanaan ? \Carbon\Carbon::parse($item->tanggal_pelaksanaan)->format('d/m/Y') : '-' }}
                        </td>
                        <td style="color: #475569;">{{ $item->tempat ?? 'Gedung Gereja' }}</td>
                        <td style="text-align: center;">
                            <span class="badge {{ match($item->status) {
                                'Disetujui'           => 'green',
                                'Menunggu Verifikasi' => 'yellow',
                                'Ditolak'             => 'red',
                                default               => 'gray'
                            } }}">
                                {{ $item->status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px; color: #94a3b8;">
                            Belum ada rekapitulasi data sakramen pada filter ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
