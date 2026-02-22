@extends('layouts.admin')
@section('title', 'Manajemen User')
@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <h2 class="page-greeting">Daftar User</h2>
        <a href="{{ route('admin.user.create') }}" class="btn-admin-primary"><i class="fas fa-plus"></i> Tambah User</a>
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
@endsection