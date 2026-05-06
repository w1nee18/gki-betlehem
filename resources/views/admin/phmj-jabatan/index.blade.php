@extends('layouts.admin')
@section('title', 'Jabatan PHMJ')
@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <h2 class="page-greeting">Daftar Jabatan PHMJ</h2>
        <button type="button" class="btn-admin-primary" id="btnTambahJabatan">
            <i class="fas fa-plus"></i> Tambah Jabatan
        </button>
    </div>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Jabatan</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jabatan as $i => $item)
                        <tr>
                            <td>{{ $jabatan->firstItem() + $i }}</td>
                            <td>{{ $item->nama_jabatan }}</td>
                            <td>{{ Str::limit($item->deskripsi, 60) }}</td>
                            <td class="action-cell">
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