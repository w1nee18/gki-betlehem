<?php $__env->startSection('title', 'Beranda - GKI Betlehem'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1 class="hero-title">Selamat Datang di Website Resmi GKI Betlehem</h1>
            <p class="hero-subtitle">
                Menjadi Jemaat yang Bertumbuh dalam Iman, Berakar dalam Kasih, dan Berbuah dalam Pelayanan.
            </p>
            <div class="hero-btn-group">
                <a href="<?php echo e(route('about.history')); ?>" class="btn btn-primary">Tentang Kami</a>
                <a href="<?php echo e(route('informations.schedule')); ?>" class="btn btn-hero-outline">Jadwal Ibadah</a>
            </div>
        </div>
    </section>

    <!-- Berita & Event Terkini Section -->
    <section class="section">
        <div class="container">
            <div class="section-header-centered">
                <h2 class="section-title">Berita</h2>
            </div>

            <div class="news-grid">

                <?php $__empty_1 = true; $__currentLoopData = $latestNews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $news): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="news-card">
                        <div class="news-image-wrapper">
                            <?php
                                $isImage = false;
                                if ($news->dokumen) {
                                    $ext = strtolower(pathinfo($news->dokumen, PATHINFO_EXTENSION));
                                    if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                                        $isImage = true;
                                    }
                                }
                            ?>

                            <?php if($isImage): ?>
                                <img src="<?php echo e(asset('storage/' . $news->dokumen)); ?>"
                                    alt="<?php echo e($news->judul_konten); ?>"
                                    class="news-image">
                            <?php else: ?>
                                <div class="news-image-placeholder">
                                    <i class="fas fa-newspaper"></i>
                                </div>
                            <?php endif; ?>

                        </div>
                        <div class="news-body">
                            <h3 class="news-title"><?php echo e($news->judul_konten); ?></h3>

                            <div class="news-meta">
                                by <?php echo e($news->user->nama ?? 'Admin'); ?> | <?php echo e(\Carbon\Carbon::parse($news->tanggal_konten)->translatedFormat('M d, Y')); ?> | <?php echo e($news->jenis_konten); ?>

                            </div>

                            <p class="news-excerpt">
                                <?php echo e(Str::limit(strip_tags($news->deskripsi), 120)); ?>

                            </p>

                            <?php if($news->dokumen && !$isImage): ?>
                                <a href="<?php echo e(asset('storage/' . $news->dokumen)); ?>" target="_blank" class="news-download-link">
                                    Unduh Dokumen
                                    <i class="fas fa-download"></i>
                                </a>
                            <?php endif; ?>

                            <a href="<?php echo e(route('informations.news.show', $news->id)); ?>" class="news-read-more">
                                Selengkapnya
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                    <polyline points="12 5 19 12 12 19"></polyline>
                                </svg>
                            </a>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="news-empty">
                        <i class="fas fa-inbox"></i>
                        <p class="news-empty-text">Belum ada berita terbaru saat ini.</p>
                    </div>
                <?php endif; ?>

            </div>

        </div>
    </section>

    <!-- Service Schedule Section -->
    <section class="section section-light">
        <div class="container">
            <h2 class="section-title">Jadwal Ibadah</h2>
            <div class="grid-cols-3">
                <div class="service-card">
                    <h3 class="service-title">Ibadah Umum 1</h3>
                    <p class="service-text">Minggu, 07:00 WIB</p>
                    <p class="service-text-sm">Di Gereja &amp; Live Stream</p>
                </div>
                <div class="service-card">
                    <h3 class="service-title">Ibadah Umum 2</h3>
                    <p class="service-text">Minggu, 09:30 WIB</p>
                    <p class="service-text-sm">Di Gereja &amp; Live Stream</p>
                </div>
                <div class="service-card">
                    <h3 class="service-title">Ibadah Umum 3</h3>
                    <p class="service-text">Minggu, 17:00 WIB</p>
                    <p class="service-text-sm">Di Gereja</p>
                </div>
            </div>
            <div style="text-align: center; margin-top: 2rem;">
                <a href="<?php echo e(route('informations.schedule')); ?>" class="btn btn-secondary">Lihat Jadwal Lengkap</a>
            </div>
        </div>
    </section>

    <!-- News & Events Section -->
    <section class="section">
        <div class="container">
            <h2 class="section-title">Warta &amp; Kegiatan</h2>
            <div class="grid-cols-2">
                <div class="event-list">
                    <div class="event-item">
                        <div class="event-date">
                            <span class="date-day">12</span>
                            <span class="date-month">Jan</span>
                        </div>
                        <div class="event-details">
                            <span class="event-category-label">Kegiatan</span>
                            <h3 class="event-title-sm">Persekutuan Doa Pelayan</h3>
                            <p class="event-text-no-margin">Pukul 19:00 WIB di Ruang Konsistori.</p>
                        </div>
                    </div>
                    <div class="event-item">
                        <div class="event-date">
                            <span class="date-day">15</span>
                            <span class="date-month">Jan</span>
                        </div>
                        <div class="event-details">
                            <span class="event-category-label">Pemuda</span>
                            <h3 class="event-title-sm">Ibadah Komisi Pemuda</h3>
                            <p class="event-text-no-margin">Tema: "New Beginning". Pukul 18:00 WIB.</p>
                        </div>
                    </div>
                </div>
                <div class="card warta-card">
                    <div class="card-body warta-card-body">
                        <h3 class="warta-card-title">Warta Jemaat Terbaru</h3>
                        <p class="warta-card-text">
                            Unduh warta jemaat minggu ini untuk mendapatkan informasi selengkapnya mengenai pelayanan dan
                            laporan keuangan.
                        </p>
                        <div>
                            <a href="<?php echo e(route('downloads.news')); ?>" class="btn btn-warta">Download Warta</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Verse of the Day -->
    <section class="section section-light section-verse">
        <div class="container">
            <blockquote class="verse-blockquote">
                "Segala tulisan yang diilhamkan Allah memang bermanfaat untuk mengajar, untuk menyatakan kesalahan, untuk
                memperbaiki kelakuan dan untuk mendidik orang dalam kebenaran."
            </blockquote>
            <cite class="verse-cite">2 Timotius 3:16</cite>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/pages/home/index.blade.php ENDPATH**/ ?>