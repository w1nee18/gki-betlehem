@extends('layouts.admin')
@section('title', 'Jabatan PHMJ')
@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <h2 class="page-greeting">Daftar Jabatan PHMJ</h2>
        <button type="button" class="btn-admin-primary" id="btnTambahJabatan">
            <i class="fas fa-plus"></i> Tambah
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
                                <a href="{{ route('admin.phmj-jabatan.edit', $item) }}" class="btn-sm btn-edit"><i
                                        class="fas fa-edit"></i></a>
                                <form action="{{ route('admin.phmj-jabatan.destroy', $item) }}" method="POST"
                                    style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn-sm btn-delete" onclick="confirmDelete(this.closest('form'))"><i class="fas fa-trash"></i></button>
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
    <div class="modal-overlay" id="modalTambahJabatan" role="dialog" aria-modal="true" aria-labelledby="modalJabatanTitle">
        <div class="modal-box">
            <div class="modal-header">
                <h3 id="modalJabatanTitle"><i class="fas fa-plus-circle"></i> Tambah Jabatan PHMJ</h3>
                <button type="button" class="modal-close-btn" id="btnCloseJabatan" aria-label="Tutup">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form action="{{ route('admin.phmj-jabatan.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Jabatan <span class="required">*</span></label>
                        <input type="text" name="nama_jabatan" class="form-control"
                            value="{{ old('nama_jabatan') }}" placeholder="Masukkan nama jabatan...">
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
                    <button type="button" class="btn-admin-secondary" id="btnCancelJabatan">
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
            const overlay   = document.getElementById('modalTambahJabatan');
            const btnOpen   = document.getElementById('btnTambahJabatan');
            const btnClose  = document.getElementById('btnCloseJabatan');
            const btnCancel = document.getElementById('btnCancelJabatan');

            function openModal()  { overlay.classList.add('active');    document.body.style.overflow = 'hidden'; }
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