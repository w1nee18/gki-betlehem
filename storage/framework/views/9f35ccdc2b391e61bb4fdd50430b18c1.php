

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

    <!-- Welcome Message Section -->
    <section class="section">
        <div class="container">
            <div class="grid-cols-2" style="align-items: center;">
                <div>
                    <h2 class="section-title" style="text-align: left; margin-bottom: 1rem;">Salam Sejahtera</h2>
                    <p style="font-size: 1.1rem; line-height: 1.8; margin-bottom: 1.5rem;">
                        Kami menyambut Anda dengan sukacita di website resmi GKI Betlehem.
                        Website ini memuat berbagai informasi mengenai pelayanan, kegiatan, dan jadwal ibadah gereja kami.
                        Kiranya melalui media ini, kita dapat semakin tumbuh bersama dalam persekutuan yang indah.
                    </p>
                    <p>
                        "Sebab di mana dua atau tiga orang berkumpul dalam Nama-Ku, di situ Aku ada di tengah-tengah
                        mereka." (Matius 18:20)
                    </p>
                    <a href="<?php echo e(route('about.mission')); ?>" class="btn btn-secondary" style="margin-top: 1rem;">Visi & Misi
                        Kami</a>
                </div>
                <div>
                    <!-- Placeholder for Church Image -->
                    <img src="https://images.unsplash.com/photo-1438232992991-995b7058bbb3?q=80&w=2073&auto=format&fit=crop"
                        alt="GKI Betlehem Building"
                        style="border-radius: var(--radius-lg); box-shadow: var(--shadow-lg); width: 100%; height: 400px; object-fit: cover;">
                </div>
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