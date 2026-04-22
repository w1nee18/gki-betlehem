

<?php $__env->startSection('title', 'Beranda - GKI Betlehem'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1 class="hero-title">Selamat Datang di Website Resmi GKI Betlehem</h1>
            <p class="hero-subtitle">
                Menjadi Jemaat yang Bertumbuh dalam Iman, Berakar dalam Kasih, dan Berbuah dalam Pelayanan.
            </p>
            <div style="display: flex; gap: 1rem; justify-content: center;">
                <a href="<?php echo e(route('about.history')); ?>" class="btn btn-primary">Tentang Kami</a>
                <a href="<?php echo e(route('informations.schedule')); ?>" class="btn btn-primary"
                    style="background-color: transparent; border: 1px solid white;">Jadwal Ibadah</a>
            </div>
        </div>
    </section>

    <!-- Berita & Event Terkini Section -->
    <section class="section">
        <div class="container">
            <div style="text-align: center; margin-bottom: 3rem;">
                <h2 class="section-title" style="margin-top: 0.5rem; margin-bottom: 0;">Berita</h2>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2rem;">

                <?php $__empty_1 = true; $__currentLoopData = $latestNews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $news): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="event-card-hover"
                        style="background: var(--bg-white); border-radius: 16px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); transition: transform 0.3s ease, box-shadow 0.3s ease; display: flex; flex-direction: column;">
                        <div class="event-image-wrapper" style="position: relative; height: 220px; overflow: hidden;">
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
                                    style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;">
                            <?php else: ?>
                                <div style="width: 100%; height: 100%; background: #e2e8f0; display: flex; align-items: center; justify-content: center; transition: transform 0.5s ease;">
                                    <i class="fas fa-newspaper" style="font-size: 4rem; color: #94a3b8;"></i>
                                </div>
                            <?php endif; ?>
                            
                        </div>
                        <div style="padding: 1.5rem; flex-grow: 1; display: flex; flex-direction: column;">
                            <h3 style="font-size: 1.25rem; color: var(--text-dark); margin-bottom: 0.5rem; line-height: 1.4;">
                                <?php echo e($news->judul_konten); ?></h3>

                            <div style="color: var(--primary-color); font-size: 0.85rem; margin-bottom: 1rem; font-weight: 500;">
                                by <?php echo e($news->user->nama ?? 'Admin'); ?> | <?php echo e(\Carbon\Carbon::parse($news->tanggal_konten)->translatedFormat('M d, Y')); ?> | <?php echo e($news->jenis_konten); ?>

                            </div>
                                
                            <p
                                style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.6; margin-bottom: 1.5rem; flex-grow: 1;">
                                <?php echo e(Str::limit(strip_tags($news->deskripsi), 120)); ?>

                            </p>
                            
                            <?php if($news->dokumen && !$isImage): ?>
                                <a href="<?php echo e(asset('storage/' . $news->dokumen)); ?>" target="_blank" class="read-more-btn"
                                    style="color: var(--primary-color); font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; transition: gap 0.3s ease, color 0.3s ease; margin-bottom: 1rem;">
                                    Unduh Dokumen
                                    <i class="fas fa-download"></i>
                                </a>
                            <?php endif; ?>
                            
                            <a href="<?php echo e(route('informations.news.show', $news->id)); ?>" class="read-more-btn"
                                style="color: var(--primary-color); font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; transition: gap 0.3s ease, color 0.3s ease;">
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
                    <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; background: var(--bg-white); border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                        <i class="fas fa-inbox" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 1rem;"></i>
                        <p style="color: var(--text-muted); font-size: 1.1rem;">Belum ada berita terbaru saat ini.</p>
                    </div>
                <?php endif; ?>

            </div>

        </div>
    </section>

    <style>
        .event-card-hover:hover {
            transform: translateY(-8px) !important;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1) !important;
        }

        .event-card-hover:hover .event-image-wrapper img {
            transform: scale(1.08);
        }

        .event-card-hover .read-more-btn:hover {
            gap: 1rem !important;
            color: var(--primary-light) !important;
        }
    </style>

    <!-- Service Schedule Section -->
    <section class="section section-light">
        <div class="container">
            <h2 class="section-title">Jadwal Ibadah</h2>
            <div class="grid-cols-3">
                <div class="service-card">
                    <h3 class="service-title">Ibadah Umum 1</h3>
                    <p class="service-text">Minggu, 07:00 WIB</p>
                    <p class="service-text" style="margin-top: 0.5rem; font-size: 0.9rem;">Di Gereja & Live Stream</p>
                </div>
                <div class="service-card">
                    <h3 class="service-title">Ibadah Umum 2</h3>
                    <p class="service-text">Minggu, 09:30 WIB</p>
                    <p class="service-text" style="margin-top: 0.5rem; font-size: 0.9rem;">Di Gereja & Live Stream</p>
                </div>
                <div class="service-card">
                    <h3 class="service-title">Ibadah Umum 3</h3>
                    <p class="service-text">Minggu, 17:00 WIB</p>
                    <p class="service-text" style="margin-top: 0.5rem; font-size: 0.9rem;">Di Gereja</p>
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
            <h2 class="section-title">Warta & Kegiatan</h2>
            <div class="grid-cols-2">
                <div class="event-list">
                    <div class="event-item">
                        <div class="event-date">
                            <span class="date-day">12</span>
                            <span class="date-month">Jan</span>
                        </div>
                        <div class="event-details">
                            <span
                                style="font-size: 0.8rem; text-transform: uppercase; color: var(--primary-color); font-weight: bold; letter-spacing: 1px;">Kegiatan</span>
                            <h3 style="margin: 0.5rem 0;">Persekutuan Doa Pelayan</h3>
                            <p style="margin-bottom: 0;">Pukul 19:00 WIB di Ruang Konsistori.</p>
                        </div>
                    </div>
                    <div class="event-item">
                        <div class="event-date">
                            <span class="date-day">15</span>
                            <span class="date-month">Jan</span>
                        </div>
                        <div class="event-details">
                            <span
                                style="font-size: 0.8rem; text-transform: uppercase; color: var(--primary-color); font-weight: bold; letter-spacing: 1px;">Pemuda</span>
                            <h3 style="margin: 0.5rem 0;">Ibadah Komisi Pemuda</h3>
                            <p style="margin-bottom: 0;">Tema: "New Beginning". Pukul 18:00 WIB.</p>
                        </div>
                    </div>
                </div>
                <div class="card" style="background-color: var(--primary-color); color: white;">
                    <div class="card-body"
                        style="display: flex; flex-direction: column; justify-content: center; height: 100%; text-align: center;">
                        <h3 style="color: white; margin-bottom: 1rem;">Warta Jemaat Terbaru</h3>
                        <p style="color: rgba(255,255,255,0.9); margin-bottom: 2rem;">
                            Unduh warta jemaat minggu ini untuk mendapatkan informasi selengkapnya mengenai pelayanan dan
                            laporan keuangan.
                        </p>
                        <div>
                            <a href="<?php echo e(route('downloads.news')); ?>" class="btn"
                                style="background-color: white; color: var(--primary-color);">Download Warta</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Verse of the Day (Optional) -->
    <section class="section section-light" style="padding: 3rem 0; text-align: center;">
        <div class="container">
            <blockquote
                style="font-size: 1.25rem; font-style: italic; max-width: 800px; margin: 0 auto; color: var(--text-dark);">
                "Segala tulisan yang diilhamkan Allah memang bermanfaat untuk mengajar, untuk menyatakan kesalahan, untuk
                memperbaiki kelakuan dan untuk mendidik orang dalam kebenaran."
            </blockquote>
            <cite
                style="display: block; margin-top: 1rem; font-weight: bold; color: var(--primary-color); font-style: normal;">2
                Timotius 3:16</cite>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/pages/home/index.blade.php ENDPATH**/ ?>