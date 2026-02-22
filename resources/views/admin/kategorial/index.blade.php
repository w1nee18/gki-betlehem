@extends('layouts.admin')
@section('title', 'Data Kategorial')
@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <h2 class="page-greeting">Daftar Kategorial</h2>
        <a href="{{ route('admin.kategorial.create') }}" class="btn-admin-primary"><i class="fas fa-plus"></i> Tambah</a>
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
        <div class="pagination-wrapper">{{ $kategorial->links() }}</div>
    </div>
@endsection