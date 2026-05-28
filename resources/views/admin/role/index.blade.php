@extends('layouts.admin')
@section('title', 'Role Akses')
@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <h2 class="page-greeting">Daftar Role</h2>
        <button type="button" class="btn-admin-primary" id="btnTambahRole" style="height:36px; padding: 0 12px; font-size: 0.85rem; display:inline-flex; align-items:center; gap:6px;">
            <i class="fas fa-plus"></i> Tambah Role
        </button>
    </div>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 60px; text-align: center;">No</th>
                    <th style="text-align: left;">Nama Role</th>
                    <th style="width: 140px; text-align: center;">Jumlah User</th>
                    <th style="width: 100px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($roles as $i => $role)
                    <tr>
                        <td style="text-align: center;">{{ $roles->firstItem() + $i }}</td>
                        <td style="text-align: left; white-space: nowrap;">{{ $role->nama_role }}</td>
                        <td style="text-align: center; white-space: nowrap;">{{ $role->users_count }}</td>
                        <td class="action-cell" style="text-align: center;">
                            <button type="button" class="btn-sm btn-edit" onclick="openModal('modalEditRole{{ $role->id }}')">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('admin.role.destroy', $role) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="button" class="btn-sm btn-delete" onclick="confirmDelete(this.closest('form'))"><i
                                        class="fas fa-trash"></i></button>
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
    <x-modal id="modalTambahRole" title="Tambah Role Akses" icon="fas fa-shield-alt" maxWidth="480px">
        <form action="{{ route('admin.role.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama Role <span class="required">*</span></label>
                    <input type="text" name="nama_role" class="form-control" value="{{ old('nama_role') }}"
                        placeholder="cth: Admin, Sekretaris, Bendahara...">
                    @error('nama_role') <span class="form-error">{{ $message }}</span> @enderror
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

    {{-- MODAL EDIT ROLE --}}
    @foreach($roles as $role)
        <x-modal id="modalEditRole{{ $role->id }}" title="Edit Role Akses" icon="fas fa-shield-alt" maxWidth="480px">
            <form action="{{ route('admin.role.update', $role) }}" method="POST">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Role <span class="required">*</span></label>
                        <input type="text" name="nama_role" class="form-control"
                            value="{{ old('nama_role', $role->nama_role) }}" required>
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
        document.getElementById('btnTambahRole').addEventListener('click', () => openModal('modalTambahRole'));
                        @if($errors->any()) openModal('modalTambahRole'); @endif
    </script>
@endsection