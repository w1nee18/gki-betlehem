@extends('layouts.admin')
@section('title', 'Data Kategorial')
@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <h2 class="page-greeting">Daftar Kategorial</h2>
        <button type="button" class="btn-admin-primary" id="btnTambahKategorial">
            <i class="fas fa-plus"></i> Tambah
        </button>
    </div>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategorial</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kategorial as $i => $item)
                        <tr>
                            <td>{{ $kategorial->firstItem() + $i }}</td>
                            <td>{{ $item->nama_kategorial }}</td>
                            <td>{{ Str::limit($item->deskripsi, 50) }}</td>
                            <td class="action-cell">
                                <a href="{{ route('admin.kategorial.edit', $item) }}" class="btn-sm btn-edit"><i
                                        class="fas fa-edit"></i></a>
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
    <div class="modal-overlay" id="modalTambahKategorial" role="dialog" aria-modal="true"
        aria-labelledby="modalKategorialTitle">
        <div class="modal-box">
            <div class="modal-header">
                <h3 id="modalKategorialTitle"><i class="fas fa-plus-circle"></i> Tambah Kategorial Baru</h3>
                <button type="button" class="modal-close-btn" id="btnCloseKategorial" aria-label="Tutup">
                    <i class="fas fa-times"></i>
                </button>
            </div>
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
                    <button type="button" class="btn-admin-secondary" id="btnCancelKategorial">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn-admin-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const overlay = document.getElementById('modalTambahKategorial');
            const btnOpen = document.getElementById('btnTambahKategorial');
            const btnClose = document.getElementById('btnCloseKategorial');
            const btnCancel = document.getElementById('btnCancelKategorial');

            function openModal() { overlay.classList.add('active'); document.body.style.overflow = 'hidden'; }
            function closeModal() { overlay.classList.remove('active'); document.body.style.overflow = ''; }

            btnOpen.addEventListener('click', openModal);
            btnClose.addEventListener('click', closeModal);
            btnCancel.addEventListener('click', closeModal);
            overlay.addEventListener('click', e => { if (e.target === overlay) closeModal(); });
            document.addEventListener('keydown', e => { if (e.key === 'Escape' && overlay.classList.contains('active')) closeModal(); });

                @if($errors->any()) openModal(); @endif
            })();
    </script>
@endsection