@extends('layouts.admin')
@section('title', 'Inventaris Gereja')
@section('content')
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 class="page-greeting" style="margin-bottom: 4px;">Inventaris & Sarana Gereja</h2>
        <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Pengelolaan aset barang, peralatan ibadah, dan sarana prasarana</p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="{{ route('admin.kategori-inventaris.index') }}" class="btn-admin-secondary" style="padding: 9px 16px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; color: #334155; background: #fff;">
            <i class="fas fa-boxes-stacked"></i> Kategori Inventaris
        </a>
        <button type="button" class="btn-admin-primary" onclick="openModal('modalTambahInventaris')" style="padding: 9px 18px; font-size: 0.88rem; display: inline-flex; align-items: center; gap: 8px; border-radius: 8px; background: #8C643E; color: #fff; border: none; cursor: pointer;">
            <i class="fas fa-plus"></i> Tambah Barang
        </button>
    </div>
</div>

{{-- Kartu Ringkasan Kondisi Aset --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #8C643E; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Total Jumlah Barang</div>
        <div style="font-size: 1.3rem; font-weight: 700; color: #1e293b;">
            {{ number_format($totalBarang, 0, ',', '.') }} Unit
        </div>
    </div>
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #10b981; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Kondisi Baik</div>
        <div style="font-size: 1.3rem; font-weight: 700; color: #059669;">
            {{ number_format($totalBaik, 0, ',', '.') }} Unit
        </div>
    </div>
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #f59e0b; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Rusak Ringan</div>
        <div style="font-size: 1.3rem; font-weight: 700; color: #d97706;">
            {{ number_format($totalRusakRingan, 0, ',', '.') }} Unit
        </div>
    </div>
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #ef4444; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Rusak Berat</div>
        <div style="font-size: 1.3rem; font-weight: 700; color: #dc2626;">
            {{ number_format($totalRusakBerat, 0, ',', '.') }} Unit
        </div>
    </div>
</div>

{{-- Filter Bar --}}
<div class="admin-card" style="margin-bottom: 20px; padding: 16px 20px;">
    <form method="GET" action="{{ route('admin.inventaris.index') }}" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
        <div style="flex: 1; min-width: 200px;">
            <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari nama barang, lokasi, keterangan..." style="height: 36px; font-size: 0.85rem;">
        </div>

        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Kategori:</label>
            <select name="id_kategori" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem;" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach($kategoriList as $k)
                    <option value="{{ $k->id }}" {{ $kategoriId == $k->id ? 'selected' : '' }}>
                        {{ $k->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Kondisi:</label>
            <select name="kondisi" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem;" onchange="this.form.submit()">
                <option value="">Semua Kondisi</option>
                <option value="Baik" {{ $kondisi == 'Baik' ? 'selected' : '' }}>Baik</option>
                <option value="Rusak Ringan" {{ $kondisi == 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                <option value="Rusak Berat" {{ $kondisi == 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
            </select>
        </div>

        <button type="submit" class="btn-admin-primary" style="height: 36px; padding: 0 16px; font-size: 0.85rem;">
            <i class="fas fa-search"></i> Cari
        </button>

        @if($kategoriId || $kondisi || $search)
            <a href="{{ route('admin.inventaris.index') }}" style="color: #64748b; font-size: 0.85rem; text-decoration: none; padding: 6px 12px; background: #f1f5f9; border-radius: 6px;">
                <i class="fas fa-undo"></i> Reset
            </a>
        @endif
    </form>
</div>

{{-- Tabel Data Barang --}}
<div class="admin-card">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">No</th>
                    <th style="width: 70px; text-align: center;">Foto</th>
                    <th>Nama Barang</th>
                    <th style="width: 150px;">Kategori</th>
                    <th style="width: 80px; text-align: center;">Jumlah</th>
                    <th style="width: 120px; text-align: center;">Kondisi</th>
                    <th style="width: 140px;">Lokasi</th>
                    <th style="width: 100px; text-align: center;">Tgl Perolehan</th>
                    <th style="width: 90px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($inventaris as $i => $item)
                    <tr>
                        <td style="text-align: center;">{{ $inventaris->firstItem() + $i }}</td>
                        <td style="text-align: center;">
                            @if($item->foto)
                                <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_barang }}" style="width: 44px; height: 44px; object-fit: cover; border-radius: 6px; border: 1px solid #e2e8f0;">
                            @else
                                <div style="width: 44px; height: 44px; border-radius: 6px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; color: #94a3b8; font-size: 1.2rem; margin: 0 auto;">
                                    <i class="fas fa-box"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div style="font-weight: 600; font-size: 0.92rem; color: #1e293b;">
                                {{ $item->nama_barang }}
                            </div>
                            @if($item->keterangan)
                                <div style="font-size: 0.8rem; color: #64748b; margin-top: 2px;">
                                    {{ Str::limit($item->keterangan, 45) }}
                                </div>
                            @endif
                        </td>
                        <td style="font-size: 0.88rem; color: #475569;">
                            {{ $item->kategoriInventaris->nama_kategori ?? '-' }}
                        </td>
                        <td style="text-align: center; font-weight: 600; font-size: 0.92rem;">
                            {{ $item->jumlah }}
                        </td>
                        <td style="text-align: center;">
                            <span class="badge {{ match($item->kondisi) {
                                'Baik' => 'green',
                                'Rusak Ringan' => 'yellow',
                                'Rusak Berat' => 'red',
                                default => 'gray'
                            } }}">
                                {{ $item->kondisi }}
                            </span>
                        </td>
                        <td style="font-size: 0.88rem; color: #475569;">
                            {{ $item->lokasi ?? '-' }}
                        </td>
                        <td style="text-align: center; font-size: 0.85rem; color: #64748b;">
                            {{ $item->tanggal_perolehan ? \Carbon\Carbon::parse($item->tanggal_perolehan)->format('d/m/Y') : '-' }}
                        </td>
                        <td class="action-cell" style="text-align: center;">
                            <button type="button" class="btn-sm btn-edit" onclick="openModal('modalEditInventaris{{ $item->id }}')">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('admin.inventaris.destroy', $item) }}" method="POST" style="display: inline;">
                                @csrf @method('DELETE')
                                <button type="button" class="btn-sm btn-delete" onclick="confirmDelete(this.closest('form'))">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align: center; padding: 40px; color: #94a3b8;">
                            <i class="fas fa-boxes-stacked" style="font-size: 2rem; display: block; margin-bottom: 8px; opacity: 0.4;"></i>
                            Belum ada data barang inventaris yang tercatat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($inventaris->hasPages())
        <div class="pagination-wrapper" style="padding: 16px;">
            {{ $inventaris->links() }}
        </div>
    @endif
</div>

{{-- MODAL TAMBAH INVENTARIS --}}
<x-modal id="modalTambahInventaris" title="Tambah Barang Inventaris" icon="fas fa-plus-circle" maxWidth="650px">
    <form action="{{ route('admin.inventaris.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
            <div class="form-row">
                <div class="form-group">
                    <label>Nama Barang <span class="required">*</span></label>
                    <input type="text" name="nama_barang" class="form-control" placeholder="Contoh: Sound System Yamaha" required value="{{ old('nama_barang') }}">
                </div>
                <div class="form-group">
                    <label>Kategori Inventaris <span class="required">*</span></label>
                    <select name="id_kategori_inventaris" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategoriList as $k)
                            <option value="{{ $k->id }}" {{ old('id_kategori_inventaris') == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Jumlah Unit <span class="required">*</span></label>
                    <input type="number" name="jumlah" class="form-control" min="1" value="{{ old('jumlah', 1) }}" required>
                </div>
                <div class="form-group">
                    <label>Kondisi Barang <span class="required">*</span></label>
                    <select name="kondisi" class="form-control" required>
                        <option value="Baik" {{ old('kondisi') == 'Baik' ? 'selected' : '' }}>Baik (Berfungsi Normal)</option>
                        <option value="Rusak Ringan" {{ old('kondisi') == 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan (Perlu Servis)</option>
                        <option value="Rusak Berat" {{ old('kondisi') == 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat (Tidak Berfungsi)</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Lokasi Penyimpanan / Penempatan</label>
                    <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Ruang Konsistori / Balkon" value="{{ old('lokasi') }}">
                </div>
                <div class="form-group">
                    <label>Tanggal Perolehan / Pembelian</label>
                    <input type="date" name="tanggal_perolehan" class="form-control" value="{{ old('tanggal_perolehan') }}">
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 14px;">
                <label>Foto Barang (Opsional, Maks. 2MB)</label>
                <input type="file" name="foto" class="form-control" accept="image/jpeg,image/png,image/jpg">
            </div>

            <div class="form-group" style="margin-bottom: 14px;">
                <label>Keterangan / Spesifikasi</label>
                <textarea name="keterangan" class="form-control" rows="2" placeholder="Nomor seri, merk, keterangan perolehan...">{{ old('keterangan') }}</textarea>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-cancel" onclick="closeModal('modalTambahInventaris')">Batal</button>
            <button type="submit" class="btn-submit">Simpan Barang</button>
        </div>
    </form>
</x-modal>

{{-- MODAL EDIT INVENTARIS --}}
@foreach($inventaris as $item)
    <x-modal id="modalEditInventaris{{ $item->id }}" title="Edit Barang: {{ $item->nama_barang }}" icon="fas fa-edit" maxWidth="650px">
        <form action="{{ route('admin.inventaris.update', $item) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label>Nama Barang <span class="required">*</span></label>
                        <input type="text" name="nama_barang" class="form-control" value="{{ old('nama_barang', $item->nama_barang) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Kategori Inventaris <span class="required">*</span></label>
                        <select name="id_kategori_inventaris" class="form-control" required>
                            @foreach($kategoriList as $k)
                                <option value="{{ $k->id }}" {{ old('id_kategori_inventaris', $item->id_kategori_inventaris) == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Jumlah Unit <span class="required">*</span></label>
                        <input type="number" name="jumlah" class="form-control" min="1" value="{{ old('jumlah', $item->jumlah) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Kondisi Barang <span class="required">*</span></label>
                        <select name="kondisi" class="form-control" required>
                            <option value="Baik" {{ old('kondisi', $item->kondisi) == 'Baik' ? 'selected' : '' }}>Baik</option>
                            <option value="Rusak Ringan" {{ old('kondisi', $item->kondisi) == 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                            <option value="Rusak Berat" {{ old('kondisi', $item->kondisi) == 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Lokasi Penyimpanan / Penempatan</label>
                        <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi', $item->lokasi) }}">
                    </div>
                    <div class="form-group">
                        <label>Tanggal Perolehan</label>
                        <input type="date" name="tanggal_perolehan" class="form-control" value="{{ old('tanggal_perolehan', $item->tanggal_perolehan ? \Carbon\Carbon::parse($item->tanggal_perolehan)->format('Y-m-d') : '') }}">
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 14px;">
                    <label>Ganti Foto Barang <small style="color: #64748b;">(Kosongkan jika tidak diubah)</small></label>
                    <input type="file" name="foto" class="form-control" accept="image/jpeg,image/png,image/jpg">
                    @if($item->foto)
                        <div style="margin-top: 6px;">
                            <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto saat ini" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                        </div>
                    @endif
                </div>

                <div class="form-group" style="margin-bottom: 14px;">
                    <label>Keterangan / Spesifikasi</label>
                    <textarea name="keterangan" class="form-control" rows="2">{{ old('keterangan', $item->keterangan) }}</textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('modalEditInventaris{{ $item->id }}')">Batal</button>
                <button type="submit" class="btn-submit">Simpan Perubahan</button>
            </div>
        </form>
    </x-modal>
@endforeach
@endsection
