@extends('layouts.admin')
@section('title', 'Laporan Keuangan Gereja')
@section('content')
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 class="page-greeting" style="margin-bottom: 4px;">Laporan Rekapitulasi Keuangan</h2>
        <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Rekap arus kas penerimaan, pengeluaran, dan saldo kas gereja</p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="{{ route('admin.laporan.keuangan.pdf', ['bulan' => $bulan, 'tahun' => $tahun]) }}" target="_blank" class="btn-admin-primary" style="padding: 9px 18px; font-size: 0.88rem; display: inline-flex; align-items: center; gap: 8px; border-radius: 8px; background: #dc2626; color: #fff; text-decoration: none; font-weight: 600;">
            <i class="fas fa-file-pdf"></i> Unduh Laporan PDF
        </a>
    </div>
</div>

{{-- Bar Filter Periode --}}
<div class="admin-card" style="margin-bottom: 20px; padding: 16px 20px;">
    <form method="GET" action="{{ route('admin.laporan.keuangan') }}" style="display: flex; gap: 14px; align-items: center; flex-wrap: wrap;">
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
    </form>
</div>

{{-- Kartu Ringkasan --}}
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
        <div style="font-size: 0.85rem; color: #64748b; font-weight: 500; margin-bottom: 6px;">Surplus / Defisit (Saldo)</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: {{ $saldo >= 0 ? '#8C643E' : '#dc2626' }};">
            Rp {{ number_format($saldo, 0, ',', '.') }}
        </div>
    </div>
</div>

{{-- Rincian per Kategori --}}
<div class="admin-card" style="margin-bottom: 24px;">
    <h3 style="font-size: 1.05rem; font-weight: 600; color: #1e293b; margin-bottom: 16px;">
        <i class="fas fa-chart-pie" style="color: #8C643E;"></i> Rincian Arus Kas Berdasarkan Pos Kategori
    </h3>
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 60px; text-align: center;">No</th>
                    <th style="width: 140px; text-align: center;">Jenis Pos</th>
                    <th>Nama Pos Kategori</th>
                    <th style="width: 180px; text-align: right;">Total Nominal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($breakdownKategori as $idx => $bk)
                    <tr>
                        <td style="text-align: center;">{{ $idx + 1 }}</td>
                        <td style="text-align: center;">
                            <span class="badge {{ $bk->jenis_transaksi == 'Pemasukan' ? 'green' : 'red' }}">
                                {{ $bk->jenis_transaksi }}
                            </span>
                        </td>
                        <td style="font-weight: 500; font-size: 0.9rem;">
                            {{ $bk->kategoriKeuangan->nama_kategori ?? '-' }}
                        </td>
                        <td style="text-align: right; font-weight: 600; font-size: 0.92rem; color: {{ $bk->jenis_transaksi == 'Pemasukan' ? '#059669' : '#dc2626' }};">
                            Rp {{ number_format($bk->total, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 24px; color: #94a3b8;">
                            Tidak ada transaksi pada periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Tabel Daftar Seluruh Transaksi Periode Ini --}}
<div class="admin-card">
    <h3 style="font-size: 1.05rem; font-weight: 600; color: #1e293b; margin-bottom: 16px;">
        <i class="fas fa-list-alt" style="color: #8C643E;"></i> Rincian Mutasi Transaksi
    </h3>
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">No</th>
                    <th style="width: 100px;">Tanggal</th>
                    <th style="width: 110px; text-align: center;">Jenis</th>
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
                        <td colspan="6" style="text-align: center; padding: 30px; color: #94a3b8;">
                            Belum ada catatan mutasi transaksi pada periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
