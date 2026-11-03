@extends('layouts.admin')
@section('title', 'Kategori Keuangan')
@section('content')
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
    <div>
        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
            <a href="{{ route('admin.keuangan.index') }}" style="color: #8C643E; text-decoration: none; font-size: 0.88rem;">
                &larr; Kembali ke Transaksi Keuangan
            </a>
        </div>
        <h2 class="page-greeting" style="margin-bottom: 4px;">Kategori Keuangan</h2>
        <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Pengelolaan pos penerimaan dan pengeluaran kas gereja</p>
    </div>
    <div>
        <button type="button" class="btn-admin-primary" onclick="openModal('modalTambahKategori')">
            <i class="fas fa-plus"></i> Tambah Kategori
        </button>
    </div>
</div>

<div class="admin-card">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">No</th>
                    <th style="width: 120px; text-align: center;">Jenis Pos</th>
                    <th>Nama Kategori</th>
                    <th style="width: 170px; text-align: center;">Kategori Persembahan?</th>
                    <th>Deskripsi</th>
                    <th style="width: 120px; text-align: center;">Jml Transaksi</th>
                    <th style="width: 90px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategoriList as $i => $item)
                    <tr>
                        <td style="text-align: center;">{{ $kategoriList->firstItem() + $i }}</td>
                        <td style="text-align: center;">
                            <span class="badge {{ $item->jenis == 'Pemasukan' ? 'green' : 'red' }}">
                                {{ $item->jenis }}
                            </span>
                        </td>
                        <td style="font-weight: 600; font-size: 0.9rem; color: #1e293b;">
                            {{ $item->nama_kategori }}
                        </td>
                        <td style="text-align: center;">
                            @if($item->is_persembahan)
                                <span class="badge blue" title="Kategori ini dapat dikaitkan dengan persembahan kebaktian">
                                    Persembahan
                                </span>
                            @else
                                <span style="color: #94a3b8; font-size: 0.82rem;">-</span>
                            @endif
                        </td>
                        <td style="font-size: 0.86rem; color: #64748b;">
                            {{ $item->deskripsi ?? '-' }}
                        </td>
                        <td style="text-align: center; font-weight: 500; font-size: 0.9rem;">
                            {{ $item->keuangan_count }}
                        </td>
                        <td class="action-cell" style="text-align: center;">
                            <button type="button" class="btn-sm btn-edit" onclick="openModal('modalEditKategori{{ $item->id }}')" title="Ubah Kategori">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('admin.kategori-keuangan.destroy', $item) }}" method="POST" style="display: inline;">
                                @csrf @method('DELETE')
                                <button type="button" class="btn-sm btn-delete" onclick="confirmDelete(this.closest('form'))" title="Hapus Kategori">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px; color: #94a3b8;">
                            Belum ada kategori keuangan yang terdaftar.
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

{{-- MODAL TAMBAH KATEGORI (FR-16, FR-17) --}}
<x-modal id="modalTambahKategori" title="Tambah Kategori Keuangan" maxWidth="540px">
    <form action="{{ route('admin.kategori-keuangan.store') }}" method="POST">
        @csrf
        <div class="modal-body" style="padding: 24px;">
            <div class="form-group" style="margin-bottom: 16px;">
                <label style="display: block; font-size: 0.86rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                    Jenis Pos <span class="required" style="color: #ef4444;">*</span>
                </label>
                <select name="jenis" id="tambah_kat_jenis" class="form-control" required onchange="togglePersembahanCheck('tambah')">
                    <option value="Pemasukan">Pemasukan</option>
                    <option value="Pengeluaran">Pengeluaran</option>
                </select>
            </div>

            <div class="form-group" style="margin-bottom: 16px;">
                <label style="display: block; font-size: 0.86rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                    Nama Kategori <span class="required" style="color: #ef4444;">*</span>
                </label>
                <input type="text" name="nama_kategori" class="form-control" placeholder="Contoh: Persembahan Syukur" required>
            </div>

            <div class="form-group" id="tambah_persembahan_wrap" style="margin-bottom: 16px;">
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 0.86rem; color: #334155; font-weight: 500;">
                    <input type="checkbox" name="is_persembahan" value="1" style="width: 16px; height: 16px;">
                    Kategori Persembahan Kebaktian (dapat dikaitkan dengan jadwal kebaktian)
                </label>
            </div>

            <div class="form-group" style="margin-bottom: 8px;">
                <label style="display: block; font-size: 0.86rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                    Deskripsi Singkat
                </label>
                <textarea name="deskripsi" class="form-control" rows="2" placeholder="Keterangan kategori ini..."></textarea>
            </div>
        </div>
        <div class="modal-footer" style="padding: 16px 24px; border-top: 1px solid #f1f5f9; display: flex; justify-content: flex-end; gap: 10px;">
            <button type="button" class="btn-admin-secondary" onclick="closeModal('modalTambahKategori')">Batal</button>
            <button type="submit" class="btn-admin-primary">Simpan Kategori</button>
        </div>
    </form>
</x-modal>

{{-- MODAL EDIT KATEGORI --}}
@foreach($kategoriList as $item)
    <x-modal id="modalEditKategori{{ $item->id }}" title="Edit Kategori: {{ $item->nama_kategori }}" maxWidth="540px">
        <form action="{{ route('admin.kategori-keuangan.update', $item) }}" method="POST">
            @csrf @method('PUT')
            <div class="modal-body" style="padding: 24px;">
                <div class="form-group" style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 0.86rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                        Jenis Pos <span class="required" style="color: #ef4444;">*</span>
                    </label>
                    <select name="jenis" id="edit_kat_jenis_{{ $item->id }}" class="form-control" required onchange="togglePersembahanCheckEdit('{{ $item->id }}')">
                        <option value="Pemasukan" {{ $item->jenis == 'Pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                        <option value="Pengeluaran" {{ $item->jenis == 'Pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 0.86rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                        Nama Kategori <span class="required" style="color: #ef4444;">*</span>
                    </label>
                    <input type="text" name="nama_kategori" class="form-control" value="{{ $item->nama_kategori }}" required>
                </div>

                <div class="form-group" id="edit_persembahan_wrap_{{ $item->id }}" style="margin-bottom: 16px; {{ $item->jenis == 'Pengeluaran' ? 'display: none;' : '' }}">
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 0.86rem; color: #334155; font-weight: 500;">
                        <input type="checkbox" name="is_persembahan" value="1" {{ $item->is_persembahan ? 'checked' : '' }} style="width: 16px; height: 16px;">
                        Kategori Persembahan Kebaktian (dapat dikaitkan dengan jadwal kebaktian)
                    </label>
                </div>

                <div class="form-group" style="margin-bottom: 8px;">
                    <label style="display: block; font-size: 0.86rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                        Deskripsi Singkat
                    </label>
                    <textarea name="deskripsi" class="form-control" rows="2">{{ $item->deskripsi }}</textarea>
                </div>
            </div>
            <div class="modal-footer" style="padding: 16px 24px; border-top: 1px solid #f1f5f9; display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" class="btn-admin-secondary" onclick="closeModal('modalEditKategori{{ $item->id }}')">Batal</button>
                <button type="submit" class="btn-admin-primary">Simpan Perubahan</button>
            </div>
        </form>
    </x-modal>
@endforeach

@push('scripts')
<script>
    function togglePersembahanCheck(prefix) {
        const jenis = document.getElementById(prefix + '_kat_jenis').value;
        const wrap = document.getElementById(prefix + '_persembahan_wrap');
        if (wrap) {
            wrap.style.display = (jenis === 'Pemasukan') ? 'block' : 'none';
        }
    }

    function togglePersembahanCheckEdit(id) {
        const jenis = document.getElementById('edit_kat_jenis_' + id).value;
        const wrap = document.getElementById('edit_persembahan_wrap_' + id);
        if (wrap) {
            wrap.style.display = (jenis === 'Pemasukan') ? 'block' : 'none';
        }
    }
</script>
@endpush
@endsection
