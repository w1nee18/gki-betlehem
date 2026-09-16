@extends('layouts.admin')
@section('title', 'Kategori Inventaris')
@section('content')
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
    <div>
        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
            <a href="{{ route('admin.inventaris.index') }}" style="color: #8C643E; text-decoration: none; font-size: 0.9rem;">
                <i class="fas fa-arrow-left"></i> Kembali ke Inventaris
            </a>
        </div>
        <h2 class="page-greeting" style="margin-bottom: 4px;">Kategori Inventaris</h2>
        <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Pengelompokan barang dan sarana gereja</p>
    </div>
    <div>
        <button type="button" class="btn-admin-primary" onclick="openModal('modalTambahKategoriInventaris')" style="padding: 9px 18px; font-size: 0.88rem; display: inline-flex; align-items: center; gap: 8px; border-radius: 8px; background: #8C643E; color: #fff; border: none; cursor: pointer;">
            <i class="fas fa-plus"></i> Tambah Kategori
        </button>
    </div>
</div>

<div class="admin-card">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 60px; text-align: center;">No</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th style="width: 140px; text-align: center;">Jumlah Item Barang</th>
                    <th style="width: 100px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategoriList as $i => $item)
                    <tr>
                        <td style="text-align: center;">{{ $kategoriList->firstItem() + $i }}</td>
                        <td style="font-weight: 600; font-size: 0.92rem; color: #1e293b;">
                            {{ $item->nama_kategori }}
                        </td>
                        <td style="font-size: 0.88rem; color: #64748b;">
                            {{ $item->deskripsi ?? '-' }}
                        </td>
                        <td style="text-align: center; font-weight: 600; font-size: 0.9rem;">
                            {{ $item->inventaris_count }}
                        </td>
                        <td class="action-cell" style="text-align: center;">
                            <button type="button" class="btn-sm btn-edit" onclick="openModal('modalEditKategoriInventaris{{ $item->id }}')">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('admin.kategori-inventaris.destroy', $item) }}" method="POST" style="display: inline;">
                                @csrf @method('DELETE')
                                <button type="button" class="btn-sm btn-delete" onclick="confirmDelete(this.closest('form'))">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 40px; color: #94a3b8;">
                            Belum ada kategori inventaris.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($kategoriList->hasPages())
        <div class="pagination-wrapper" style="padding: 16px;">
            {{ $kategoriList->links() }}
        </div>
    @endif
</div>

{{-- MODAL TAMBAH KATEGORI INVENTARIS --}}
<x-modal id="modalTambahKategoriInventaris" title="Tambah Kategori Inventaris" icon="fas fa-plus-circle" maxWidth="550px">
    <form action="{{ route('admin.kategori-inventaris.store') }}" method="POST">
        @csrf
        <div class="modal-body">
            <div class="form-group" style="margin-bottom: 14px;">
                <label>Nama Kategori <span class="required">*</span></label>
                <input type="text" name="nama_kategori" class="form-control" placeholder="Contoh: Alat Musik & Sound System" required>
            </div>
            <div class="form-group" style="margin-bottom: 14px;">
                <label>Deskripsi Singkat</label>
                <textarea name="deskripsi" class="form-control" rows="2" placeholder="Keterangan kategori barang ini..."></textarea>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-cancel" onclick="closeModal('modalTambahKategoriInventaris')">Batal</button>
            <button type="submit" class="btn-submit">Simpan</button>
        </div>
    </form>
</x-modal>

{{-- MODAL EDIT KATEGORI INVENTARIS --}}
@foreach($kategoriList as $item)
    <x-modal id="modalEditKategoriInventaris{{ $item->id }}" title="Edit Kategori: {{ $item->nama_kategori }}" icon="fas fa-edit" maxWidth="550px">
        <form action="{{ route('admin.kategori-inventaris.update', $item) }}" method="POST">
            @csrf @method('PUT')
            <div class="modal-body">
                <div class="form-group" style="margin-bottom: 14px;">
                    <label>Nama Kategori <span class="required">*</span></label>
                    <input type="text" name="nama_kategori" class="form-control" value="{{ $item->nama_kategori }}" required>
                </div>
                <div class="form-group" style="margin-bottom: 14px;">
                    <label>Deskripsi Singkat</label>
                    <textarea name="deskripsi" class="form-control" rows="2">{{ $item->deskripsi }}</textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('modalEditKategoriInventaris{{ $item->id }}')">Batal</button>
                <button type="submit" class="btn-submit">Simpan Perubahan</button>
            </div>
        </form>
    </x-modal>
@endforeach
@endsection
