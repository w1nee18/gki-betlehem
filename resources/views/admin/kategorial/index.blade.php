@extends('layouts.admin')
@section('title', 'Data Kategorial')
@section('content')
    {{-- ===== TITLE ROW ===== --}}
    <div style="margin-bottom: 20px;">
        <h2 class="page-greeting" style="margin-bottom: 4px;">Daftar Kategorial</h2>
    </div>

    {{-- ===== ACTIONS ROW ===== --}}
    <div style="display:flex; justify-content:flex-end; align-items:center; margin-bottom:24px;">
        <button type="button" class="btn-admin-primary" id="btnTambahKategorial" style="height:36px; padding: 0 12px; font-size: 0.85rem; display:inline-flex; align-items:center; gap:6px;">
            <i class="fas fa-plus"></i> Tambah Kategorial
        </button>
    </div>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 60px; text-align: center;">No</th>
                        <th style="width: 80px; text-align: center;">Foto</th>
                        <th style="text-align: left;">Nama Kategorial</th>
                        <th style="text-align: left;">Deskripsi</th>
                        <th style="width: 100px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kategorial as $i => $item)
                        <tr>
                            <td style="text-align: center;">{{ $kategorial->firstItem() + $i }}</td>
                            <td style="text-align: center;">
                                @if($item->foto)
                                    <img src="{{ asset('storage/' . $item->foto) }}"
                                         alt="{{ $item->nama_kategorial }}"
                                         style="width:52px; height:52px; object-fit:cover; border-radius:10px; border:1px solid #e5e7eb; box-shadow:0 1px 4px rgba(0,0,0,.08);">
                                @else
                                    <div style="width:52px; height:52px; background:linear-gradient(135deg,#ede8df,#cfc7b8); border-radius:10px; display:inline-flex; align-items:center; justify-content:center; color:#a09070; font-size:1.3rem;">
                                        <i class="fas fa-image"></i>
                                    </div>
                                @endif
                            </td>
                            <td style="text-align: left;">{{ $item->nama_kategorial }}</td>
                            <td class="allow-wrap" style="text-align: left;">{{ Str::limit($item->deskripsi, 50) }}</td>
                            <td class="action-cell" style="text-align: center;">
                                <button type="button" class="btn-sm btn-edit"
                                    onclick="openModal('modalEditKategorial{{ $item->id }}')">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('admin.kategorial.destroy', $item) }}" method="POST"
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
        <div class="pagination-wrapper">{{ $kategorial->links() }}</div>
    </div>

    {{-- MODAL TAMBAH KATEGORIAL --}}
    <x-modal id="modalTambahKategorial" title="Tambah Kategorial" icon="fas fa-plus-circle">
        <form action="{{ route('admin.kategorial.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama Kategorial <span class="required">*</span></label>
                    <input type="text" name="nama_kategorial" class="form-control" value="{{ old('nama_kategorial') }}"
                        placeholder="Masukkan nama kategorial...">
                    @error('nama_kategorial') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4"
                        placeholder="Deskripsi kategorial (opsional)...">{{ old('deskripsi') }}</textarea>
                </div>
                <div class="form-group">
                    <label>Foto</label>
                    <input type="file" name="foto" class="form-control" accept="image/*">
                    <small style="color:#64748b;">Format: JPG, PNG. Maks 2MB.</small>
                    @error('foto') <span class="form-error">{{ $message }}</span> @enderror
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

    {{-- MODAL EDIT KATEGORIAL --}}
    @foreach($kategorial as $item)
        <x-modal id="modalEditKategorial{{ $item->id }}" title="Edit Kategorial" icon="fas fa-edit">
            <form action="{{ route('admin.kategorial.update', $item) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Kategorial <span class="required">*</span></label>
                        <input type="text" name="nama_kategorial" class="form-control"
                            value="{{ old('nama_kategorial', $item->nama_kategorial) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control"
                            rows="4">{{ old('deskripsi', $item->deskripsi) }}</textarea>
                    </div>
                    <div class="form-group">
                        <label>Foto</label>
                        <input type="file" name="foto" class="form-control" accept="image/*">
                        @if($item->foto) <small style="display:block; margin-top:6px; color:#64748b;">File saat ini:
                        {{ basename($item->foto) }}</small> @endif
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
        document.getElementById('btnTambahKategorial').addEventListener('click', () => openModal('modalTambahKategorial'));
            @if($errors->any()) openModal('modalTambahKategorial'); @endif
    </script>
@endsection