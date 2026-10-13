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

    <!-- Warta & Agenda Pelayanan Section -->
    <section class="warta-agenda-section">
        <div class="container">
            <div class="warta-agenda-header">
                <div class="warta-agenda-badge">
                    <i class="fas fa-church"></i> Kabar &amp; Persekutuan
                </div>
                <h2 class="warta-agenda-title">Warta Jemaat &amp; Agenda Pelayanan</h2>
                <p class="warta-agenda-subtitle">
                    Tetap terhubung dengan warta persekutuan jemaat serta ikuti rangkaian agenda pelayanan dan pembinaan iman di GKI Betlehem RSUD DOK II Jayapura.
                </p>
            </div>

            <div class="warta-agenda-grid">
                <!-- Kolom Kiri: Agenda & Kegiatan Gereja -->
                <div class="agenda-column">
                    <div class="agenda-column-header">
                        <h3 class="agenda-column-title">
                            <i class="fas fa-calendar-check"></i> Kegiatan &amp; Agenda Gereja
                        </h3>
                    </div>

                    <div class="agenda-list">
                        @forelse($latestKegiatan as $kegiatan)
                            <div class="agenda-card">
                                <div class="agenda-date-capsule">
                                    <div class="agenda-date-month">
                                        {{ \Carbon\Carbon::parse($kegiatan->tanggal_mulai)->translatedFormat('M') }}
                                    </div>
                                    <div class="agenda-date-day">
                                        {{ \Carbon\Carbon::parse($kegiatan->tanggal_mulai)->format('d') }}
                                    </div>
                                </div>

                                <div class="agenda-content">
                                    <div class="agenda-meta-top">
                                        <span class="agenda-category-tag">Kegiatan Jemaat</span>
                                        <span class="agenda-status-badge {{ $kegiatan->status === 'Pendaftaran Dibuka' ? 'open' : ($kegiatan->status === 'Ditutup' ? 'closed' : 'done') }}">
                                            @if($kegiatan->status === 'Pendaftaran Dibuka')
                                                <i class="fas fa-circle" style="font-size: 6px;"></i>
                                            @endif
                                            {{ $kegiatan->status }}
                                        </span>
                                    </div>

                                    <h4 class="agenda-title">{{ $kegiatan->nama_kegiatan }}</h4>

                                    <div class="agenda-details-bar">
                                        @if($kegiatan->tempat)
                                            <span><i class="fas fa-map-marker-alt"></i> {{ $kegiatan->tempat }}</span>
                                        @endif
                                        @if($kegiatan->tanggal_selesai && $kegiatan->tanggal_selesai != $kegiatan->tanggal_mulai)
                                            <span><i class="fas fa-calendar-alt"></i> s/d {{ \Carbon\Carbon::parse($kegiatan->tanggal_selesai)->translatedFormat('d M Y') }}</span>
                                        @endif
                                        @if($kegiatan->kuota)
                                            <span><i class="fas fa-users"></i> Kuota: {{ $kegiatan->kuota }} peserta</span>
                                        @endif
                                    </div>

                                    @php $deskripsi = strip_tags($kegiatan->deskripsi ?? ''); @endphp
                                    @if($deskripsi)
                                        <p class="agenda-excerpt">{{ Str::limit($deskripsi, 110) }}</p>
                                    @endif

                                    <div class="agenda-actions">
                                        @if($kegiatan->poster)
                                            <a href="{{ asset('storage/' . $kegiatan->poster) }}" target="_blank" class="agenda-link-poster">
                                                <i class="fas fa-image"></i> Lihat Poster
                                            </a>
                                        @else
                                            <span></span>
                                        @endif

                                        @if($kegiatan->status === 'Pendaftaran Dibuka')
                                            @auth
                                                @if(auth()->user()->role && auth()->user()->role->nama_role === 'Jemaat')
                                                    <a href="{{ route('jemaat.kegiatan.index') }}" class="agenda-link-register">
                                                        Daftar Kegiatan &rarr;
                                                    </a>
                                                @endif
                                            @else
                                                <a href="{{ route('login') }}" class="agenda-link-register">
                                                    Masuk &amp; Daftar &rarr;
                                                </a>
                                            @endauth
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div style="padding: 3rem 2rem; text-align: center; background: #fff; border-radius: 16px; border: 1px dashed rgba(150, 104, 56, 0.2);">
                                <i class="fas fa-calendar-times" style="font-size: 2.2rem; color: #cbd5e1; margin-bottom: 0.75rem; display: block;"></i>
                                <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Belum ada agenda kegiatan gereja terbaru.</p>
                            </div>
                        @endforelse
                    </div>

                    @if($latestKegiatan->isNotEmpty())
                        <div style="margin-top: 1rem;">
                            <a href="{{ route('informations.kegiatan') }}" class="btn-browse-agenda">
                                <span>Jelajahi Semua Agenda Gereja</span> <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Kolom Kanan: Warta Jemaat Editorial Showcase -->
                <div class="warta-showcase-column">
                    <div class="warta-showcase-card">
                        <div class="warta-top-banner">
                            <span class="warta-tag">
                                <i class="fas fa-scroll"></i> Edisi Minggu Ini
                            </span>
                            @if($latestWarta)
                                <div class="warta-date-stamp">
                                    <i class="fas fa-clock"></i> {{ \Carbon\Carbon::parse($latestWarta->tanggal_konten)->translatedFormat('d M Y') }}
                                </div>
                            @endif
                        </div>

                        @if($latestWarta)
                            <div class="warta-document-mockup">
                                <div class="warta-doc-icon">
                                    <i class="fas fa-file-pdf"></i>
                                    <span>PDF</span>
                                </div>
                                <div class="warta-doc-info">
                                    <h4 class="warta-doc-title">{{ $latestWarta->judul_konten }}</h4>
                                    <p class="warta-doc-subtitle">
                                        Publikasi Resmi Sekretariat GKI Betlehem
                                    </p>
                                </div>
                            </div>

                            <div class="warta-editorial-blurb">
                                @if($latestWarta->deskripsi)
                                    {{ Str::limit(strip_tags($latestWarta->deskripsi), 140) }}
                                @else
                                    Warta jemaat memuat panduan tata ibadah mingguan, pengumuman pelayanan majelis jemaat, pokok doa syafaat, serta laporan keuangan dan persembahan sepekan.
                                @endif
                            </div>

                            <div class="warta-actions-row">
                                <a href="{{ asset('storage/' . $latestWarta->dokumen) }}" target="_blank" class="warta-btn-main">
                                    <i class="fas fa-download"></i> Unduh Warta Jemaat (PDF)
                                </a>
                                <a href="{{ route('downloads.news') }}" class="warta-btn-secondary">
                                    <i class="fas fa-archive"></i> Buka Arsip Warta Jemaat &rarr;
                                </a>
                            </div>
                        @else
                            <div style="padding: 3rem 1.5rem; text-align: center;">
                                <i class="fas fa-newspaper" style="font-size: 2.5rem; color: #cbd5e1; margin-bottom: 0.75rem; display: block;"></i>
                                <h4 style="font-size: 1.1rem; color: #334155; margin-bottom: 0.5rem;">Warta Belum Tersedia</h4>
                                <p style="color: #64748b; font-size: 0.88rem; margin: 0;">
                                    Warta jemaat mingguan terbaru belum dipublikasikan oleh sekretariat.
                                </p>
                            </div>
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