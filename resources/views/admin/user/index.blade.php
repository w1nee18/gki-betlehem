@extends('layouts.admin')
@section('title', 'Manajemen User')
@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <h2 class="page-greeting">Daftar User</h2>
        <button type="button" class="btn-admin-primary" id="btnTambahUser" style="height:36px; padding: 0 12px; font-size: 0.85rem; display:inline-flex; align-items:center; gap:6px;">
            <i class="fas fa-plus"></i> Tambah User
        </button>
    </div>

    @if(session('error'))
        <div class="admin-alert" style="background:#fef2f2;border-color:#ef4444;color:#991b1b;">
            <p>{{ session('error') }}</p>
        </div>
    @endif

    <div class="admin-card">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 60px; text-align: center;">No</th>
                        <th style="text-align: left;">Nama</th>
                        <th style="text-align: left;">Username</th>
                        <th style="text-align: left;">Email</th>
                        <th style="width: 150px; text-align: center;">Role</th>
                        <th style="width: 100px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $i => $user)
                        <tr>
                            <td style="text-align: center;">{{ $users->firstItem() + $i }}</td>
                            <td style="text-align: left;">{{ $user->nama }}</td>
                            <td style="text-align: left;">{{ $user->username }}</td>
                            <td style="text-align: left;">{{ $user->email }}</td>
                            <td style="text-align: center;"><span class="badge gray">{{ $user->role->nama_role }}</span></td>
                            <td class="action-cell" style="text-align: center;">
                                <button type="button" class="btn-sm btn-edit" onclick="openModal('modalEditUser{{ $user->id }}')">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('admin.user.destroy', $user) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn-sm btn-delete" onclick="confirmDelete(this.closest('form'))"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada data user.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrapper">{{ $users->links() }}</div>
    </div>

    {{-- MODAL TAMBAH USER --}}
    <x-modal id="modalTambahUser" title="Tambah User Baru" icon="fas fa-user-plus" maxWidth="600px">
        <form action="{{ route('admin.user.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama Lengkap <span class="required">*</span></label>
                    <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
                    @error('nama') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Username <span class="required">*</span></label>
                    <input type="text" name="username" class="form-control" value="{{ old('username') }}" required>
                    @error('username') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Email <span class="required">*</span></label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    @error('email') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Password <span class="required">*</span></label>
                    <input type="password" name="password" class="form-control" required>
                    @error('password') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-row" style="display:flex; gap:16px;">
                    <div class="form-group" style="flex:1;">
                        <label>No HP</label>
                        <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp') }}">
                        @error('no_hp') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group" style="flex:1;">
                        <label>Jenis Kelamin <span class="required">*</span></label>
                        <select name="jenis_kelamin" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin') <span class="form-error">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="form-group">
                    <label>Alamat</label>
                    <input type="text" name="alamat" class="form-control" value="{{ old('alamat') }}">
                    @error('alamat') <span class="form-error">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label>Role <span class="required">*</span></label>
                    <select name="id_role" class="form-control" required>
                        <option value="">-- Pilih Role --</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ old('id_role') == $role->id ? 'selected' : '' }}>{{ $role->nama_role }}</option>
                        @endforeach
                    </select>
                    @error('id_role') <span class="form-error">{{ $message }}</span> @enderror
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

    {{-- MODAL EDIT USER --}}
    @foreach($users as $userItem)
    <x-modal id="modalEditUser{{ $userItem->id }}" title="Edit User" icon="fas fa-user-edit" maxWidth="600px">
        <form action="{{ route('admin.user.update', $userItem) }}" method="POST">
            @csrf @method('PUT')
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama Lengkap <span class="required">*</span></label>
                    <input type="text" name="nama" class="form-control" value="{{ old('nama', $userItem->nama) }}" required>
                </div>
                <div class="form-group">
                    <label>Username <span class="required">*</span></label>
                    <input type="text" name="username" class="form-control" value="{{ old('username', $userItem->username) }}" required>
                </div>
                <div class="form-group">
                    <label>Email <span class="required">*</span></label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $userItem->email) }}" required>
                </div>
                <div class="form-group">
                    <label>Password <small style="color:#64748b;">(Kosongkan jika tidak ingin mengubah password)</small></label>
                    <input type="password" name="password" class="form-control">
                </div>
                <div class="form-row" style="display:flex; gap:16px;">
                    <div class="form-group" style="flex:1;">
                        <label>No HP</label>
                        <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $userItem->no_hp) }}">
                    </div>
                    <div class="form-group" style="flex:1;">
                        <label>Jenis Kelamin <span class="required">*</span></label>
                        <select name="jenis_kelamin" class="form-control" required>
                            <option value="Laki-laki" {{ old('jenis_kelamin', $userItem->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('jenis_kelamin', $userItem->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Alamat</label>
                    <input type="text" name="alamat" class="form-control" value="{{ old('alamat', $userItem->alamat) }}">
                </div>
                <div class="form-group">
                    <label>Role <span class="required">*</span></label>
                    <select name="id_role" class="form-control" required>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ old('id_role', $userItem->id_role) == $role->id ? 'selected' : '' }}>{{ $role->nama_role }}</option>
                        @endforeach
                    </select>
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
        document.getElementById('btnTambahUser').addEventListener('click', () => openModal('modalTambahUser'));
        @if($errors->any()) openModal('modalTambahUser'); @endif
    </script>
@endsection