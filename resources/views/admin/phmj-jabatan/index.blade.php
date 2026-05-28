@extends('layouts.admin')
@section('title', 'Jabatan PHMJ')
@section('content')
    {{-- ===== TITLE ROW ===== --}}
    <div style="margin-bottom: 20px;">
        <h2 class="page-greeting" style="margin-bottom: 4px;">Daftar Jabatan PHMJ</h2>
    </div>

    {{-- ===== ACTIONS ROW ===== --}}
    <div style="display:flex; justify-content:flex-end; align-items:center; margin-bottom:24px;">
        <button type="button" class="btn-admin-primary" id="btnTambahJabatan" style="height:36px; padding: 0 12px; font-size: 0.85rem; display:inline-flex; align-items:center; gap:6px;">
            <i class="fas fa-plus"></i> Tambah Jabatan
        </button>
    </div>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 60px; text-align: center;">No</th>
                        <th style="text-align: left;">Nama Jabatan</th>
                        <th style="text-align: left;">Deskripsi</th>
                        <th style="width: 100px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jabatan as $i => $item)
                        <tr>
                            <td style="text-align: center;">{{ $jabatan->firstItem() + $i }}</td>
                            <td style="text-align: left;">{{ $item->nama_jabatan }}</td>
                            <td class="allow-wrap" style="text-align: left;">{{ Str::limit($item->deskripsi, 60) }}</td>
                            <td class="action-cell" style="text-align: center;">
                                <button type="button" class="btn-sm btn-edit"
                                    onclick="openModal('modalEditJabatan{{ $item->id }}')">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('admin.phmj-jabatan.destroy', $item) }}" method="POST"
                                    style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn-sm btn-delete"
                                        onclick="confirmDelete(this.closest('form'))"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Belum ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrapper">{{ $jabatan->links() }}</div>
    </div>

    {{-- MODAL TAMBAH JABATAN --}}
    <x-modal id="modalTambahJabatan" title="Tambah Jabatan PHMJ" icon="fas fa-plus-circle">
        <form action="{{ route('admin.phmj-jabatan.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama Jabatan <span class="required">*</span></label>
                    <input type="text" name="nama_jabatan" class="form-control" value="{{ old('nama_jabatan') }}"
                        placeholder="Masukkan nama jabatan...">
                    @error('nama_jabatan') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4"
                        placeholder="Deskripsi jabatan (opsional)...">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi') <span class="form-error">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-admin-secondary" onclick="closeModal(this.closest('.modal-overlay'))">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button type="submit" class="btn-admin-primary">
                    <i class="fas fa-save"></i> Simpan
                </button>
            </div>
        </form>
    </x-modal>

    {{-- MODAL EDIT JABATAN --}}
    @foreach($jabatan as $item)
        <x-modal id="modalEditJabatan{{ $item->id }}" title="Edit Jabatan PHMJ" icon="fas fa-edit">
            <form action="{{ route('admin.phmj-jabatan.update', $item) }}" method="POST">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Jabatan <span class="required">*</span></label>
                        <input type="text" name="nama_jabatan" class="form-control"
                            value="{{ old('nama_jabatan', $item->nama_jabatan) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control"
                            rows="4">{{ old('deskripsi', $item->deskripsi) }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-admin-secondary" onclick="closeModal(this.closest('.modal-overlay'))">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn-admin-primary">
                        <i class="fas fa-save"></i> Perbarui
                    </button>
                </div>
            </form>
        </x-modal>
    @endforeach

    <script>
        document.getElementById('btnTambahJabatan').addEventListener('click', () => openModal('modalTambahJabatan'));
                    @if($errors->any()) openModal('modalTambahJabatan'); @endif
    </script>
@endsection