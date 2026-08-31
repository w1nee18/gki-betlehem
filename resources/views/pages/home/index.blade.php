@extends('layouts.app')

@section('title', 'Beranda - GKI Betlehem')

@section('content')
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1 class="hero-title">Selamat Datang di Website Resmi GKI Betlehem</h1>
            <p class="hero-subtitle">
                Menjadi Jemaat yang Bertumbuh dalam Iman, Berakar dalam Kasih, dan Berbuah dalam Pelayanan.
            </p>
            <div class="hero-btn-group">
                <a href="{{ route('about.history') }}" class="btn btn-primary">Tentang Kami</a>
                <a href="{{ route('informations.schedule') }}" class="btn btn-hero-outline">Jadwal Ibadah</a>
            </div>
        </div>
    </section>

    <!-- Verse of the Day -->
    <section class="section section-verse">
        <div class="container">
            <blockquote class="verse-blockquote">
                "Karena begitu besar kasih Allah akan dunia ini, sehingga Ia telah mengaruniakan Anak-Nya yang tunggal,
                supaya setiap orang yang percaya kepada-Nya tidak binasa, melainkan beroleh hidup yang kekal."
            </blockquote>
            <cite class="verse-cite">Yohanes 3:16</cite>
        </div>
    </section>

    <!-- Service Schedule Section -->
    <section class="section section-light">
        <div class="container">
            <h2 class="section-title">Jadwal Ibadah</h2>
            <div class="schedule-grid-3">
                <div class="schedule-card">
                    <h3 class="schedule-card-title">Ibadah Sekolah Minggu</h3>
                    <div class="schedule-card-time">07:00 WIT</div>
                    <div class="schedule-card-location">Ruang Utama Lantai 2</div>
                </div>
                <div class="schedule-card">
                    <h3 class="schedule-card-title">Ibadah Minggu Gabungan</h3>
                    <div class="schedule-card-time">09:00 WIT</div>
                    <div class="schedule-card-location">Ruang Utama Gereja</div>
                </div>
                <div class="schedule-card">
                    <h3 class="schedule-card-title">Ibadah Minggu Gabungan</h3>
                    <div class="schedule-card-time">16:00 WIT</div>
                    <div class="schedule-card-location">Ruang Utama Gereja</div>
                </div>
            </div>
            <div style="text-align: center; margin-top: 2rem;">
                <a href="{{ route('informations.schedule') }}" class="btn btn-secondary">Lihat Jadwal Lengkap</a>
            </div>
        </div>
    </section>

    <!-- Warta & Kegiatan Section -->
    <section class="section">
        <div class="container">
            <h2 class="section-title">Warta &amp; Kegiatan</h2>
            <div class="grid-cols-2">
                <div class="event-list">
                    @forelse($latestKegiatan as $kegiatan)
                        <div class="event-item">
                            <div class="event-date">
                                <span
                                    class="date-day">{{ \Carbon\Carbon::parse($kegiatan->tanggal_konten)->format('d') }}</span>
                                <span
                                    class="date-month">{{ \Carbon\Carbon::parse($kegiatan->tanggal_konten)->translatedFormat('M') }}</span>
                            </div>
                            <div class="event-details">
                                <span class="event-category-label">Kegiatan</span>
                                <h3 class="event-title-sm">{{ $kegiatan->judul_konten }}</h3>
                                @php $deskripsi = strip_tags($kegiatan->deskripsi); @endphp
                                @if(strlen($deskripsi) > 100)
                                    <div class="event-desc-wrapper">
                                        <p class="event-text-no-margin event-desc-short">{{ Str::limit($deskripsi, 100) }}</p>
                                        <p class="event-text-no-margin event-desc-full" style="display:none;">{{ $deskripsi }}</p>
                                        <button class="event-toggle-btn" onclick="toggleDesc(this)">Selengkapnya ▾</button>
                                    </div>
                                @else
                                    <p class="event-text-no-margin">{{ $deskripsi }}</p>
                                @endif
                                @if($kegiatan->dokumen)
                                    <a href="{{ asset('storage/' . $kegiatan->dokumen) }}" target="_blank"
                                        class="event-attachment-link">📎 Lihat Detail / Lampiran</a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div
                            style="padding: 2rem; text-align: center; background: var(--bg-light); border-radius: 12px; height: 100%; display: flex; align-items: center; justify-content: center;">
                            <p style="color: var(--text-muted);">Belum ada kegiatan terbaru.</p>
                        </div>
                    @endforelse
                </div>

                <div class="card warta-card">
                    <div class="card-body warta-card-body">
                        <h3 class="warta-card-title">Warta Jemaat Terbaru</h3>
                        @if($latestWarta)
                            <p class="warta-card-text" style="margin-bottom: 1.5rem;">
                                {{ $latestWarta->judul_konten }} <br>
                                <small>Dipublikasikan pada:
                                    {{ \Carbon\Carbon::parse($latestWarta->tanggal_konten)->translatedFormat('d M Y') }}</small>
                            </p>
                            <div>
                                <a href="{{ asset('storage/' . $latestWarta->dokumen) }}" target="_blank"
                                    class="btn btn-warta">Download Warta</a>
                            </div>
                        @else
                            <p class="warta-card-text">
                                Belum ada warta jemaat terbaru untuk diunduh.
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Berita Terkini Section -->
    <section class="section section-light">
        <div class="container">
            <h2 class="section-title">Berita Terbaru</h2>

            <div class="news-grid">

                @forelse($latestNews as $news)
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
                                <img src="{{ asset('storage/' . $news->dokumen) }}" alt="{{ $news->judul_konten }}"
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
                                by {{ $news->user->nama ?? 'Admin' }} |
                                {{ \Carbon\Carbon::parse($news->tanggal_konten)->translatedFormat('M d, Y') }} |
                                {{ $news->jenis_konten }}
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
                        <p class="news-empty-text">Belum ada berita terbaru saat ini.</p>
                    </div>
                @endforelse

            </div>

        </div>
    </section>
@endsection

@push('scripts')
<script>
function toggleDesc(btn) {
    const wrapper = btn.closest('.event-desc-wrapper');
    const short   = wrapper.querySelector('.event-desc-short');
    const full    = wrapper.querySelector('.event-desc-full');
    const isShown = full.style.display !== 'none';

    if (isShown) {
        full.style.display  = 'none';
        short.style.display = '';
        btn.textContent     = 'Selengkapnya ▾';
    } else {
        short.style.display = 'none';
        full.style.display  = '';
        btn.textContent     = 'Sembunyikan ▴';
    }
}
</script>
@endpush