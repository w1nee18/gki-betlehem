@extends('layouts.admin')
@section('title', 'Jadwal Kebaktian')
@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <h2 class="page-greeting">Daftar Kebaktian</h2>
        <a href="{{ route('admin.kebaktian.create') }}" class="btn-admin-primary"><i class="fas fa-plus"></i> Tambah</a>
    </div>
    <div class="admin-card">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Kategorial</th>
                        <th>Tempat</th>
                        <th>Jemaat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kebaktian as $i => $item)
                        <tr>
                            <td>{{ $kebaktian->firstItem() + $i }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_kebaktian)->format('d M Y H:i') }}</td>
                            <td>{{ $item->kategorial->nama_kategorial ?? '-' }}</td>
                            <td>{{ $item->tempat_kebaktian }}</td>
                            <td>{{ $item->detail->total_jemaat ?? 0 }}</td>
                            <td class="action-cell">
                                <a href="{{ route('admin.kebaktian.edit', $item) }}" class="btn-sm btn-edit"><i
                                        class="fas fa-edit"></i></a>
                                <form action="{{ route('admin.kebaktian.destroy', $item) }}" method="POST"
                                    style="display:inline;" onsubmit="return confirm('Yakin hapus?')">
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
        <div class="pagination-wrapper">{{ $kebaktian->links() }}</div>
    </div>
@endsection