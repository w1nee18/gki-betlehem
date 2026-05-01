@extends('layouts.app')

@section('title', 'Berita - GKI Betlehem')

@section('content')
    <section class="hero hero-small">
        <div class="hero-content">
            <h1 class="hero-title">Berita</h1>
            <p class="hero-subtitle">Kabar Terbaru Seputar Pelayanan dan Kegiatan Gereja</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="news-grid">

                @forelse($newsList as $news)
                    <div class="news-card">
                        <div class="news-image-wrapper">
                            @php
                                $isImage = false;
                                if ($news->dokumen) {
                                    $ext = strtolower(pathinfo($news->dokumen, PATHINFO_EXTENSION));
                                    if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                                        $isImage = true;
                                    }
                                }
                            @endphp

                            @if($isImage)
                                <img src="{{ asset('storage/' . $news->dokumen) }}"
                                    alt="{{ $news->judul_konten }}"
                                    class="news-image">
                            @else
                                <div class="news-image-placeholder">
                                    <i class="fas fa-newspaper"></i>
                                </div>
                            @endif
                        </div>
                        <div class="news-body">
                            <h3 class="news-title">{{ $news->judul_konten }}</h3>

                            <div class="news-meta">
                                by {{ $news->user->nama ?? 'Admin' }} | {{ \Carbon\Carbon::parse($news->tanggal_konten)->translatedFormat('M d, Y') }} | {{ $news->jenis_konten }}
                            </div>

                            <p class="news-excerpt">
                                {{ Str::limit(strip_tags($news->deskripsi), 120) }}
                            </p>

                            @if($news->dokumen && !$isImage)
                                <a href="{{ asset('storage/' . $news->dokumen) }}" target="_blank" class="news-download-link">
                                    Unduh Dokumen
                                    <i class="fas fa-download"></i>
                                </a>
                            @endif

                            <a href="{{ route('informations.news.show', $news->id) }}" class="news-read-more">
                                Selengkapnya
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                    <polyline points="12 5 19 12 12 19"></polyline>
                                </svg>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="news-empty">
                        <i class="fas fa-inbox"></i>
                        <h3 class="news-empty-title">Belum Ada Berita</h3>
                        <p class="news-empty-text">Belum ada berita atau informasi yang dipublikasikan saat ini.</p>
                    </div>
                @endforelse

            </div>

            <!-- Pagination -->
            @if($newsList->hasPages())
                <div class="news-pagination">
                    {{ $newsList->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
