@extends('layouts.admin')
@section('title', 'Konten Publikasi')
@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <h2 class="page-greeting">Daftar Konten</h2>
        <a href="{{ route('admin.konten.create') }}" class="btn-admin-primary"><i class="fas fa-plus"></i> Tambah Konten</a>
    </div>
    <div class="admin-card">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Jenis</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($konten as $i => $item)
                        <tr>
                            <td>{{ $konten->firstItem() + $i }}</td>
                            <td>{{ $item->judul_konten }}</td>
                            <td><span class="badge gray">{{ $item->jenis_konten }}</span></td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_konten)->format('d M Y') }}</td>
                            <td><span
                                    class="badge {{ $item->status == 'publish' ? 'green' : 'yellow' }}">{{ ucfirst($item->status) }}</span>
                            </td>
                            <td class="action-cell">
                                <a href="{{ route('admin.konten.edit', $item) }}" class="btn-sm btn-edit"><i
                                        class="fas fa-edit"></i></a>
                                <form action="{{ route('admin.konten.destroy', $item) }}" method="POST" style="display:inline;"
                                    onsubmit="return confirm('Yakin hapus konten ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-sm btn-delete"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada data konten.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrapper">{{ $konten->links() }}</div>
    </div>
@endsection