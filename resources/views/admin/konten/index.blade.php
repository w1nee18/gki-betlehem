@extends('layouts.admin')
@section('title', $jenis ? 'Konten: ' . $jenis : 'Konten Publikasi')
@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <div>
            <h2 class="page-greeting" style="margin-bottom:4px;">
                @if($jenis)
                    @if($jenis === 'Warta Jemaat') <i class="fas fa-scroll" style="color:#0ea5e9;"></i>
                    @elseif($jenis === 'Tata Ibadah') <i class="fas fa-book-open" style="color:#a855f7;"></i>
                    @elseif($jenis === 'Formulir Lainnya') <i class="fas fa-file-signature" style="color:#f97316;"></i>
                    @elseif($jenis === 'Berita') <i class="fas fa-rss" style="color:#22c55e;"></i>
                    @elseif($jenis === 'Event') <i class="fas fa-calendar-star" style="color:#f59e0b;"></i>
                    @endif
                    {{ $jenis }}
                @else
                    <i class="fas fa-newspaper" style="color:#1D3557;"></i> Konten Publikasi
                @endif
            </h2>

        </div>
        <a href="{{ route('admin.konten.create') }}" class="btn-admin-primary">
            <i class="fas fa-plus"></i> Tambah Konten
        </a>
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
                            <td>
                                <div style="font-weight:500;">{{ $item->judul_konten }}</div>
                                @if($item->dokumen)
                                    <small style="color:#64748b;"><i class="fas fa-paperclip"></i>
                                        {{ basename($item->dokumen) }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge
                                            @if($item->jenis_konten === 'Warta Jemaat') badge-blue
                                            @elseif($item->jenis_konten === 'Tata Ibadah') badge-purple
                                            @elseif($item->jenis_konten === 'Formulir Lainnya') badge-orange
                                            @elseif($item->jenis_konten === 'Berita') badge-green
                                            @elseif($item->jenis_konten === 'Event') badge-yellow-dark
                                            @else gray @endif">
                                    {{ $item->jenis_konten }}
                                </span>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_konten)->format('d M Y') }}</td>
                            <td>
                                <span class="badge {{ $item->status == 'publish' ? 'green' : 'yellow' }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td class="action-cell">
                                <a href="{{ route('admin.konten.edit', $item) }}" class="btn-sm btn-edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.konten.destroy', $item) }}" method="POST" style="display:inline;"
                                    onsubmit="return confirm('Yakin hapus konten ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-sm btn-delete"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                <div style="padding:30px 0;">
                                    <i class="fas fa-inbox"
                                        style="font-size:2rem;color:#cbd5e1;display:block;margin-bottom:8px;"></i>
                                    Belum ada konten {{ $jenis ? '"' . $jenis . '"' : '' }}.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrapper">{{ $konten->links() }}</div>
    </div>
@endsection