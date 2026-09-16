@extends('layouts.admin')
@section('title', 'Manajemen Keuangan')
@section('content')
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 class="page-greeting" style="margin-bottom: 4px;">Manajemen Keuangan Gereja</h2>
        <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Pencatatan kas pemasukan dan pengeluaran jemaat</p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="{{ route('admin.kategori-keuangan.index') }}" class="btn-admin-secondary" style="padding: 9px 16px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; color: #334155; background: #fff;">
            <i class="fas fa-tags"></i> Kategori Keuangan
        </a>
        <button type="button" class="btn-admin-primary" onclick="openModal('modalTambahTransaksi')" style="padding: 9px 18px; font-size: 0.88rem; display: inline-flex; align-items: center; gap: 8px; border-radius: 8px; background: #8C643E; color: #fff; border: none; cursor: pointer;">
            <i class="fas fa-plus"></i> Catat Transaksi
        </button>
    </div>
</div>

{{-- Kartu Ringkasan Saldo --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div style="background: #ffffff; padding: 20px; border-radius: 12px; border-left: 4px solid #10b981; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.85rem; color: #64748b; font-weight: 500; margin-bottom: 6px;">Total Pemasukan (Periode Ini)</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #059669;">
            Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
        </div>
    </div>
    <div style="background: #ffffff; padding: 20px; border-radius: 12px; border-left: 4px solid #ef4444; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.85rem; color: #64748b; font-weight: 500; margin-bottom: 6px;">Total Pengeluaran (Periode Ini)</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #dc2626;">
            Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
        </div>
    </div>
    <div style="background: #ffffff; padding: 20px; border-radius: 12px; border-left: 4px solid #8C643E; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.85rem; color: #64748b; font-weight: 500; margin-bottom: 6px;">Saldo Bersih Kas</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: {{ $saldo >= 0 ? '#8C643E' : '#dc2626' }};">
            Rp {{ number_format($saldo, 0, ',', '.') }}
        </div>
    </div>
</div>

{{-- Bar Filter --}}
<div class="admin-card" style="margin-bottom: 20px; padding: 16px 20px;">
    <form method="GET" action="{{ route('admin.keuangan.index') }}" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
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
                <option value="">Semua Jenis</option>
                <option value="Pemasukan" {{ $jenis == 'Pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                <option value="Pengeluaran" {{ $jenis == 'Pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
            </select>
        </div>

        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Kategori:</label>
            <select name="id_kategori" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem; max-width: 200px;" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach($kategoriList as $k)
                    <option value="{{ $k->id }}" {{ $kategoriId == $k->id ? 'selected' : '' }}>
                        [{{ $k->jenis }}] {{ $k->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        @if($bulan || $tahun || $jenis || $kategoriId)
            <a href="{{ route('admin.keuangan.index') }}" style="color: #64748b; font-size: 0.85rem; text-decoration: none; padding: 6px 12px; background: #f1f5f9; border-radius: 6px;">
                <i class="fas fa-undo"></i> Reset Filter
            </a>
        @endif
    </form>
</div>

{{-- Tabel Data Transaksi --}}
<div class="admin-card">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">No</th>
                    <th style="width: 100px;">Tanggal</th>
                    <th style="width: 110px; text-align: center;">Jenis</th>
                    <th style="width: 180px;">Kategori</th>
                    <th>Keterangan</th>
                    <th style="width: 140px; text-align: right;">Jumlah</th>
                    <th style="width: 90px; text-align: center;">Bukti</th>
                    <th style="width: 90px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksi as $i => $item)
                    <tr>
                        <td style="text-align: center;">{{ $transaksi->firstItem() + $i }}</td>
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
                        <td style="text-align: center;">
                            @if($item->bukti_transaksi)
                                <a href="{{ asset('storage/' . $item->bukti_transaksi) }}" target="_blank" style="color: #8C643E; font-size: 0.9rem;" title="Lihat Bukti">
                                    <i class="fas fa-file-invoice"></i>
                                </a>
                            @else
                                <span style="color: #cbd5e1;">-</span>
                            @endif
                        </td>
                        <td class="action-cell" style="text-align: center;">
                            <button type="button" class="btn-sm btn-edit" onclick="openModal('modalEditTransaksi{{ $item->id }}')">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('admin.keuangan.destroy', $item) }}" method="POST" style="display: inline;">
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
                            <i class="fas fa-receipt" style="font-size: 2rem; display: block; margin-bottom: 8px; opacity: 0.4;"></i>
                            Tidak ada transaksi keuangan pada periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($transaksi->hasPages())
        <div class="pagination-wrapper" style="padding: 16px;">
            {{ $transaksi->links() }}
        </div>
    @endif
</div>

{{-- MODAL TAMBAH TRANSAKSI --}}
<x-modal id="modalTambahTransaksi" title="Catat Transaksi Keuangan" icon="fas fa-plus-circle" maxWidth="650px">
    <form action="{{ route('admin.keuangan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
            <div class="form-row">
                <div class="form-group">
                    <label>Jenis Transaksi <span class="required">*</span></label>
                    <select name="jenis_transaksi" id="tambah_jenis_transaksi" class="form-control" required onchange="filterKategori('tambah')">
                        <option value="Pemasukan" {{ old('jenis_transaksi') == 'Pemasukan' ? 'selected' : '' }}>Pemasukan (Kas Masuk)</option>
                        <option value="Pengeluaran" {{ old('jenis_transaksi') == 'Pengeluaran' ? 'selected' : '' }}>Pengeluaran (Kas Keluar)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Tanggal Transaksi <span class="required">*</span></label>
                    <input type="date" name="tanggal_transaksi" class="form-control" value="{{ old('tanggal_transaksi', date('Y-m-d')) }}" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Kategori Keuangan <span class="required">*</span></label>
                    <select name="id_kategori_keuangan" id="tambah_id_kategori" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategoriList as $k)
                            <option value="{{ $k->id }}" data-jenis="{{ $k->jenis }}" {{ old('id_kategori_keuangan') == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Nominal Jumlah (Rp) <span class="required">*</span></label>
                    <input type="number" name="jumlah" class="form-control" placeholder="Contoh: 500000" min="1" step="any" value="{{ old('jumlah') }}" required>
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 14px;">
                <label>Keterangan / Rincian</label>
                <textarea name="keterangan" class="form-control" rows="2" placeholder="Catatan transaksi atau nama donatur/pembelian...">{{ old('keterangan') }}</textarea>
            </div>

            <div class="form-group" style="margin-bottom: 14px;">
                <label>Bukti Transaksi (Kuitansi/Nota/Struk) <small style="color: #64748b;">(Opsional, Maks. 3MB)</small></label>
                <input type="file" name="bukti_transaksi" class="form-control" accept="image/jpeg,image/png,application/pdf">
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-cancel" onclick="closeModal('modalTambahTransaksi')">Batal</button>
            <button type="submit" class="btn-submit">Simpan Transaksi</button>
        </div>
    </form>
</x-modal>

{{-- MODAL EDIT TRANSAKSI --}}
@foreach($transaksi as $item)
    <x-modal id="modalEditTransaksi{{ $item->id }}" title="Edit Transaksi Keuangan" icon="fas fa-edit" maxWidth="650px">
        <form action="{{ route('admin.keuangan.update', $item) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label>Jenis Transaksi <span class="required">*</span></label>
                        <select name="jenis_transaksi" id="edit_jenis_{{ $item->id }}" class="form-control" required onchange="filterKategoriEdit('{{ $item->id }}')">
                            <option value="Pemasukan" {{ old('jenis_transaksi', $item->jenis_transaksi) == 'Pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                            <option value="Pengeluaran" {{ old('jenis_transaksi', $item->jenis_transaksi) == 'Pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Transaksi <span class="required">*</span></label>
                        <input type="date" name="tanggal_transaksi" class="form-control" value="{{ old('tanggal_transaksi', \Carbon\Carbon::parse($item->tanggal_transaksi)->format('Y-m-d')) }}" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Kategori Keuangan <span class="required">*</span></label>
                        <select name="id_kategori_keuangan" id="edit_kategori_{{ $item->id }}" class="form-control" required>
                            @foreach($kategoriList as $k)
                                <option value="{{ $k->id }}" data-jenis="{{ $k->jenis }}" {{ old('id_kategori_keuangan', $item->id_kategori_keuangan) == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Nominal Jumlah (Rp) <span class="required">*</span></label>
                        <input type="number" name="jumlah" class="form-control" min="1" step="any" value="{{ old('jumlah', $item->jumlah) }}" required>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 14px;">
                    <label>Keterangan / Rincian</label>
                    <textarea name="keterangan" class="form-control" rows="2">{{ old('keterangan', $item->keterangan) }}</textarea>
                </div>

                <div class="form-group" style="margin-bottom: 14px;">
                    <label>Ganti Bukti Transaksi <small style="color: #64748b;">(Kosongkan jika tidak diubah)</small></label>
                    <input type="file" name="bukti_transaksi" class="form-control" accept="image/jpeg,image/png,application/pdf">
                    @if($item->bukti_transaksi)
                        <div style="margin-top: 6px; font-size: 0.82rem; color: #64748b;">
                            File saat ini: <a href="{{ asset('storage/' . $item->bukti_transaksi) }}" target="_blank">Lihat Bukti</a>
                        </div>
                    @endif
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('modalEditTransaksi{{ $item->id }}')">Batal</button>
                <button type="submit" class="btn-submit">Simpan Perubahan</button>
            </div>
        </form>
    </x-modal>
@endforeach

@push('scripts')
<script>
    function filterKategori(prefix) {
        const jenis = document.getElementById(prefix + '_jenis_transaksi').value;
        const kategoriSelect = document.getElementById(prefix + '_id_kategori');
        const options = kategoriSelect.querySelectorAll('option');

        options.forEach(opt => {
            if (!opt.value) return;
            if (opt.getAttribute('data-jenis') === jenis) {
                opt.style.display = '';
            } else {
                opt.style.display = 'none';
            }
        });

        // Reset if selected option doesn't match
        const selected = kategoriSelect.selectedOptions[0];
        if (selected && selected.value && selected.getAttribute('data-jenis') !== jenis) {
            kategoriSelect.value = '';
        }
    }

    function filterKategoriEdit(id) {
        const jenis = document.getElementById('edit_jenis_' + id).value;
        const select = document.getElementById('edit_kategori_' + id);
        select.querySelectorAll('option').forEach(opt => {
            if (opt.getAttribute('data-jenis') === jenis) {
                opt.style.display = '';
            } else {
                opt.style.display = 'none';
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        filterKategori('tambah');
    });
</script>
@endpush
@endsection
