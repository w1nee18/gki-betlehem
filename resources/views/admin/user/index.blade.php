@extends('layouts.admin')
@section('title', 'Manajemen User')
@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <h2 class="page-greeting">Daftar User</h2>
        <button type="button" class="btn-admin-primary" id="btnTambahUser">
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
                        <th>No</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $i => $user)
                        <tr>
                            <td>{{ $users->firstItem() + $i }}</td>
                            <td>{{ $user->nama }}</td>
                            <td>{{ $user->username }}</td>
                            <td>{{ $user->email }}</td>
                            <td><span class="badge gray">{{ $user->role->nama_role }}</span></td>
                            <td class="action-cell">
                                <a href="{{ route('admin.user.edit', $user) }}" class="btn-sm btn-edit"><i
                                        class="fas fa-edit"></i></a>
                                <form action="{{ route('admin.user.destroy', $user) }}" method="POST" style="display:inline;"
                                    onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-sm btn-delete"><i class="fas fa-trash"></i></button>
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
    <div class="modal-overlay" id="modalTambahUser" role="dialog" aria-modal="true" aria-labelledby="modalUserTitle">
        <div class="modal-box" style="max-width:600px;">
            <div class="modal-header">
                <h3 id="modalUserTitle"><i class="fas fa-user-plus"></i> Tambah User Baru</h3>
                <button type="button" class="modal-close-btn" id="btnCloseUser" aria-label="Tutup">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form action="{{ route('admin.user.store') }}" method="POST">
                @csrf
                <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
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
                    <button type="button" class="btn-admin-secondary" id="btnCancelUser">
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
            const overlay   = document.getElementById('modalTambahUser');
            const btnOpen   = document.getElementById('btnTambahUser');
            const btnClose  = document.getElementById('btnCloseUser');
            const btnCancel = document.getElementById('btnCancelUser');

            function openModal()  { overlay.classList.add('active');    document.body.style.overflow = 'hidden'; }
            function closeModal() { overlay.classList.remove('active'); document.body.style.overflow = ''; }

            if(btnOpen) btnOpen.addEventListener('click', openModal);
            if(btnClose) btnClose.addEventListener('click', closeModal);
            if(btnCancel) btnCancel.addEventListener('click', closeModal);
            
            overlay.addEventListener('click', e => { if (e.target === overlay) closeModal(); });
            document.addEventListener('keydown', e => { if (e.key === 'Escape' && overlay.classList.contains('active')) closeModal(); });

            @if($errors->any()) openModal(); @endif
        })();
    </script>
@endsection