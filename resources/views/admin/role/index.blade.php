@extends('layouts.admin')
@section('title', 'Role Akses')
@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <h2 class="page-greeting">Daftar Role</h2>
        <button type="button" class="btn-admin-primary" id="btnTambahRole">
            <i class="fas fa-plus"></i> Tambah Role
        </button>
    </div>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Role</th>
                        <th>Jumlah User</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($roles as $i => $role)
                        <tr>
                            <td>{{ $roles->firstItem() + $i }}</td>
                            <td>{{ $role->nama_role }}</td>
                            <td>{{ $role->users_count }}</td>
                            <td class="action-cell">
                                <a href="{{ route('admin.role.edit', $role) }}" class="btn-sm btn-edit"><i
                                        class="fas fa-edit"></i></a>
                                <form action="{{ route('admin.role.destroy', $role) }}" method="POST" style="display:inline;">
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
        <div class="pagination-wrapper">{{ $roles->links() }}</div>
    </div>

    {{-- MODAL TAMBAH ROLE --}}
    <div class="modal-overlay" id="modalTambahRole" role="dialog" aria-modal="true" aria-labelledby="modalRoleTitle">
        <div class="modal-box" style="max-width:480px;">
            <div class="modal-header">
                <h3 id="modalRoleTitle"><i class="fas fa-shield-alt"></i> Tambah Role Akses</h3>
                <button type="button" class="modal-close-btn" id="btnCloseRole" aria-label="Tutup">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form action="{{ route('admin.role.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Role <span class="required">*</span></label>
                        <input type="text" name="nama_role" class="form-control"
                            value="{{ old('nama_role') }}"
                            placeholder="cth: Admin, Sekretaris, Bendahara...">
                        @error('nama_role') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-admin-secondary" id="btnCancelRole">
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
            const overlay   = document.getElementById('modalTambahRole');
            const btnOpen   = document.getElementById('btnTambahRole');
            const btnClose  = document.getElementById('btnCloseRole');
            const btnCancel = document.getElementById('btnCancelRole');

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