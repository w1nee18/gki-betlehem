@extends('layouts.app')

@section('title', 'Warta Jemaat - GKI Betlehem')

@section('content')
    <section class="hero hero-small">
        <div class="hero-content">
            <h1 class="hero-title">Warta Jemaat</h1>
            <p class="hero-subtitle">Arsip Informasi Pelayanan dan Keuangan Mingguan</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="grid-cols-2">

                @forelse($warta as $item)
                    <div class="news-card" style="display: flex; flex-direction: column; justify-content: space-between;">
                        <div class="news-body">
                            <div class="news-meta" style="margin-bottom: 0.5rem; color: var(--primary-color); font-weight: 600;">
                                <i class="fas fa-calendar-alt"></i> {{ \Carbon\Carbon::parse($item->tanggal_konten)->translatedFormat('d F Y') }}
                            </div>
                            <h3 class="news-title" style="margin-bottom: 1rem;">{{ $item->judul_konten }}</h3>
                            <p class="news-excerpt" style="margin-bottom: 1.5rem;">
                                {{ $item->deskripsi ?: 'Warta jemaat edisi ini berisi informasi jadwal pelayanan, warta keuangan, dan pengumuman jemaat lainnya.' }}
                            </p>
                        </div>
                        <div style="padding: 0 1.5rem 1.5rem;">
                            @if($item->dokumen)
                                <a href="{{ asset('storage/' . $item->dokumen) }}" target="_blank" class="btn btn-primary" style="width: 100%; text-align: center;">
                                    <i class="fas fa-file-pdf"></i> Download Warta (PDF)
                                </a>
                            @else
                                <button class="btn btn-secondary" style="width: 100%;" disabled>File Belum Tersedia</button>
                            @endif
                        </div>
                    </div>
                @empty
                    <div style="grid-column: 1 / -1; text-align: center; padding: 4rem 2rem; background: var(--bg-light); border-radius: 16px;">
                        <i class="fas fa-scroll" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 1rem; display: block;"></i>
                        <p style="color: var(--text-muted); font-size: 1.1rem;">Belum ada arsip warta jemaat saat ini.</p>
                    </div>
                @endforelse

            </div>

            <div class="pagination-wrapper" style="margin-top: 3rem;">
                {{ $warta->links() }}
            </div>
        </div>
    </section>
@endsection