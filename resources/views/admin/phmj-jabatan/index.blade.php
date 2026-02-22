@extends('layouts.admin')
@section('title', 'Jabatan PHMJ')
@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <h2 class="page-greeting">Daftar Jabatan PHMJ</h2>
        <a href="{{ route('admin.phmj-jabatan.create') }}" class="btn-admin-primary"><i class="fas fa-plus"></i> Tambah</a>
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
                                    style="display:inline;" onsubmit="return confirm('Yakin hapus?')">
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
        <div class="pagination-wrapper">{{ $jabatan->links() }}</div>
    </div>
@endsection