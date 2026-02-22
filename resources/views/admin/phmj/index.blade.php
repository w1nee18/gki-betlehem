@extends('layouts.admin')
@section('title', 'Data PHMJ')
@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <h2 class="page-greeting">Daftar PHMJ</h2>
        <div style="display:flex;gap:10px;">
            <a href="{{ route('admin.phmj-jabatan.index') }}" class="btn-admin-secondary"><i class="fas fa-briefcase"></i>
                Kelola Jabatan</a>
            <a href="{{ route('admin.phmj.create') }}" class="btn-admin-primary"><i class="fas fa-plus"></i> Tambah PHMJ</a>
        </div>
    </div>
    <div class="admin-card">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Periode</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($phmj as $i => $item)
                        <tr>
                            <td>{{ $phmj->firstItem() + $i }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->jabatan->nama_jabatan ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->periode_mulai)->format('Y') }} -
                                {{ $item->periode_selesai ? \Carbon\Carbon::parse($item->periode_selesai)->format('Y') : 'Sekarang' }}
                            </td>
                            <td><span class="badge {{ $item->status == 'Aktif' ? 'green' : 'yellow' }}">{{ $item->status }}</span>
                            </td>
                            <td class="action-cell">
                                <a href="{{ route('admin.phmj.edit', $item) }}" class="btn-sm btn-edit"><i
                                        class="fas fa-edit"></i></a>
                                <form action="{{ route('admin.phmj.destroy', $item) }}" method="POST" style="display:inline;"
                                    onsubmit="return confirm('Yakin hapus?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-sm btn-delete"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrapper">{{ $phmj->links() }}</div>
    </div>
@endsection