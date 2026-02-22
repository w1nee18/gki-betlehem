@extends('layouts.admin')
@section('title', 'Role Akses')
@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <h2 class="page-greeting">Daftar Role</h2>
        <a href="{{ route('admin.role.create') }}" class="btn-admin-primary"><i class="fas fa-plus"></i> Tambah Role</a>
    </div>
    <div class="admin-card">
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
                                <form action="{{ route('admin.role.destroy', $role) }}" method="POST" style="display:inline;"
                                    onsubmit="return confirm('Yakin hapus role ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-sm btn-delete"><i class="fas fa-trash"></i></button>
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
@endsection