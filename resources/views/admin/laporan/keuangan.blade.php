@extends('layouts.admin')
@section('title', 'Laporan Keuangan Gereja')
@section('content')

{{-- Header --}}
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 class="page-greeting" style="margin-bottom: 4px;">Laporan Keuangan Gereja</h2>
        <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Rincian transaksi keuangan gereja per periode</p>
    </div>
    <a href="{{ route('admin.laporan.keuangan.pdf', ['bulan' => $bulan, 'tahun' => $tahun, 'jenis' => $jenis, 'id_kategori' => $kategoriId]) }}"
        target="_blank"
        style="padding: 9px 18px; font-size: 0.88rem; display: inline-flex; align-items: center; gap: 8px; border-radius: 8px; background: #dc2626; color: #fff; text-decoration: none; font-weight: 600;">
        Cetak PDF
    </a>
</div>

{{-- Bar Filter --}}
<div class="admin-card" style="margin-bottom: 20px; padding: 16px 20px;">
    <form method="GET" action="{{ route('admin.laporan.keuangan') }}"
        style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">

        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Bulan:</label>
            <select name="bulan" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem;" onchange="this.form.submit()">
                @foreach(range(1, 12) as $m)
                    <option value="{{ sprintf('%02d', $m) }}" {{ $bulan == sprintf('%02d', $m) ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create(2026, $m, 1)->translatedFormat('F') }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Tahun:</label>
            <select name="tahun" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem;" onchange="this.form.submit()">
                @foreach($tahunList as $y)
                    <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>
        </div>

        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Jenis:</label>
            <select name="jenis" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem;" onchange="this.form.submit()">
                <option value="">Semua</option>
                <option value="Pemasukan"   {{ $jenis == 'Pemasukan'   ? 'selected' : '' }}>Pemasukan</option>
                <option value="Pengeluaran" {{ $jenis == 'Pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
            </select>
        </div>

        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Kategori:</label>
            <select name="id_kategori" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem; max-width: 200px;" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach($kategoriList as $k)
                    <option value="{{ $k->id }}" {{ $kategoriId == $k->id ? 'selected' : '' }}>
                        {{ $k->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        @if($jenis || $kategoriId)
            <a href="{{ route('admin.laporan.keuangan', ['bulan' => $bulan, 'tahun' => $tahun]) }}"
                style="color: #64748b; font-size: 0.85rem; text-decoration: none; padding: 6px 12px; background: #f1f5f9; border-radius: 6px;">
                Reset Filter
            </a>
        @endif
    </form>
</div>

{{-- Kartu Ringkasan (selalu semua jenis, tidak ikut filter) --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div style="background: #ffffff; padding: 20px; border-radius: 12px; border-left: 4px solid #10b981; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.85rem; color: #64748b; font-weight: 500; margin-bottom: 6px;">Total Pemasukan</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #059669;">
            Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
        </div>
    </div>
    <div style="background: #ffffff; padding: 20px; border-radius: 12px; border-left: 4px solid #ef4444; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.85rem; color: #64748b; font-weight: 500; margin-bottom: 6px;">Total Pengeluaran</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #dc2626;">
            Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
        </div>
    </div>
    <div style="background: #ffffff; padding: 20px; border-radius: 12px; border-left: 4px solid #8C643E; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.85rem; color: #64748b; font-weight: 500; margin-bottom: 6px;">Surplus / Defisit</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: {{ $saldo >= 0 ? '#8C643E' : '#dc2626' }};">
            Rp {{ number_format($saldo, 0, ',', '.') }}
        </div>
    </div>
</div>

{{-- Tabel Transaksi --}}
<div class="admin-card">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">No</th>
                    <th style="width: 100px;">Tanggal</th>
                    <th style="width: 120px; text-align: center;">Jenis</th>
                    <th style="width: 200px;">Kategori</th>
                    <th>Keterangan</th>
                    <th style="width: 160px; text-align: right;">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksi as $i => $item)
                    <tr>
                        <td style="text-align: center;">{{ $i + 1 }}</td>
                        <td style="font-size: 0.88rem; color: #334155;">
                            {{ \Carbon\Carbon::parse($item->tanggal_transaksi)->format('d/m/Y') }}
                        </td>
                        <td style="text-align: center;">
                            <span class="badge {{ $item->jenis_transaksi == 'Pemasukan' ? 'green' : 'red' }}">
                                {{ $item->jenis_transaksi }}
                            </span>
                        </td>
                        <td style="font-weight: 500; font-size: 0.9rem;">
                            {{ $item->kategoriKeuangan->nama_kategori ?? '-' }}
                        </td>
                        <td style="font-size: 0.88rem; color: #475569;">
                            {{ $item->keterangan ?? '-' }}
                        </td>
                        <td style="text-align: right; font-weight: 600; font-size: 0.92rem; color: {{ $item->jenis_transaksi == 'Pemasukan' ? '#059669' : '#dc2626' }};">
                            {{ $item->jenis_transaksi == 'Pemasukan' ? '+' : '-' }} Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px; color: #94a3b8;">
                            Tidak ada transaksi pada periode dan filter yang dipilih.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
