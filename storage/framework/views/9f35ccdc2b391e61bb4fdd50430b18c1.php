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
                <a href="<?php echo e(route('informations.schedule')); ?>" class="btn btn-secondary">Lihat Jadwal Lengkap</a>
            </div>
        </div>
    </section>

    <!-- Warta & Kegiatan Section -->
    <section class="section">
        <div class="container">
            <h2 class="section-title">Warta &amp; Kegiatan</h2>
            <div class="grid-cols-2">
                <div class="event-list">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $latestKegiatan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kegiatan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div class="event-item">
                            <div class="event-date">
                                <span
                                    class="date-day"><?php echo e(\Carbon\Carbon::parse($kegiatan->tanggal_konten)->format('d')); ?></span>
                                <span
                                    class="date-month"><?php echo e(\Carbon\Carbon::parse($kegiatan->tanggal_konten)->translatedFormat('M')); ?></span>
                            </div>
                            <div class="event-details">
                                <span class="event-category-label">Kegiatan</span>
                                <h3 class="event-title-sm"><?php echo e($kegiatan->judul_konten); ?></h3>
                                <?php $deskripsi = strip_tags($kegiatan->deskripsi); ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(strlen($deskripsi) > 100): ?>
                                    <div class="event-desc-wrapper">
                                        <p class="event-text-no-margin event-desc-short"><?php echo e(Str::limit($deskripsi, 100)); ?></p>
                                        <p class="event-text-no-margin event-desc-full" style="display:none;"><?php echo e($deskripsi); ?></p>
                                        <button class="event-toggle-btn" onclick="toggleDesc(this)">Selengkapnya ▾</button>
                                    </div>
                                <?php else: ?>
                                    <p class="event-text-no-margin"><?php echo e($deskripsi); ?></p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($kegiatan->dokumen): ?>
                                    <a href="<?php echo e(asset('storage/' . $kegiatan->dokumen)); ?>" target="_blank"
                                        class="event-attachment-link">📎 Lihat Detail / Lampiran</a>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <div
                            style="padding: 2rem; text-align: center; background: var(--bg-light); border-radius: 12px; height: 100%; display: flex; align-items: center; justify-content: center;">
                            <p style="color: var(--text-muted);">Belum ada kegiatan terbaru.</p>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="card warta-card">
                    <div class="card-body warta-card-body">
                        <h3 class="warta-card-title">Warta Jemaat Terbaru</h3>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($latestWarta): ?>
                            <p class="warta-card-text" style="margin-bottom: 1.5rem;">
                                <?php echo e($latestWarta->judul_konten); ?> <br>
                                <small>Dipublikasikan pada:
                                    <?php echo e(\Carbon\Carbon::parse($latestWarta->tanggal_konten)->translatedFormat('d M Y')); ?></small>
                            </p>
                            <div>
                                <a href="<?php echo e(asset('storage/' . $latestWarta->dokumen)); ?>" target="_blank"
                                    class="btn btn-warta">Download Warta</a>
                            </div>
                        <?php else: ?>
                            <p class="warta-card-text">
                                Belum ada warta jemaat terbaru untuk diunduh.
                            </p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $latestNews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $news): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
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

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isImage): ?>
                                <img src="<?php echo e(asset('storage/' . $news->dokumen)); ?>" alt="<?php echo e($news->judul_konten); ?>"
                                    class="news-image">
                            <?php else: ?>
                                <div class="news-image-placeholder">
                                    <i class="fas fa-newspaper"></i>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        </div>
                        <div class="news-body">
                            <h3 class="news-title"><?php echo e($news->judul_konten); ?></h3>

                            <div class="news-meta">
                                by <?php echo e($news->user->nama ?? 'Admin'); ?> |
                                <?php echo e(\Carbon\Carbon::parse($news->tanggal_konten)->translatedFormat('M d, Y')); ?> |
                                <?php echo e($news->jenis_konten); ?>

                            </div>

                            <p class="news-excerpt">
                                <?php echo e(Str::limit(strip_tags($news->deskripsi), 120)); ?>

                            </p>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($news->dokumen && !$isImage): ?>
                                <a href="<?php echo e(asset('storage/' . $news->dokumen)); ?>" target="_blank" class="news-download-link">
                                    Unduh Dokumen
                                    <i class="fas fa-download"></i>
                                </a>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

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
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <div class="news-empty">
                        <i class="fas fa-inbox"></i>
                        <p class="news-empty-text">Belum ada berita terbaru saat ini.</p>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            </div>

        </div>
    </section>

    <!-- Pokok Doa Section (Kotak Permohonan Doa di Bagian Bawah Beranda) -->
    <section class="section section-prayer" id="pokok-doa" style="background: #FAF7F2; padding: 60px 0 80px; border-top: 1px solid #ebdccb;">
        <div class="container" style="max-width: 820px; margin: 0 auto; padding: 0 20px;">
            <div style="text-align: center; margin-bottom: 32px;">
                <span style="display: inline-block; font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; color: #966838; background: #eedfcb; padding: 5px 14px; border-radius: 9999px; margin-bottom: 12px;">
                    Pelayanan Pastoral & Syafaat
                </span>
                <h2 style="font-family: var(--font-heading); font-size: 1.85rem; font-weight: 700; color: #1e293b; margin: 0 0 10px 0;">
                    Kotak Permohonan Doa
                </h2>
                <p style="color: #64748b; font-size: 0.95rem; line-height: 1.6; max-width: 620px; margin: 0 auto;">
                    <em>"Saling mendoakanlah kamu, supaya kamu sembuh. Doa orang yang benar, bila dengan yakin didoakan, sangat besar kuasanya."</em> <strong>(Yakobus 5:16b)</strong>
                </p>
                <p style="color: #64748b; font-size: 0.9rem; margin-top: 8px;">
                    Apakah Anda atau keluarga membutuhkan dukungan doa? Tuliskan pergumulan atau ucapan syukur Anda di bawah ini agar dapat ditopang dalam doa oleh Majelis & Tim Pelayan Doa Jemaat.
                </p>
            </div>

            
            <div style="background: #ffffff; border-radius: 16px; padding: 28px 32px; box-shadow: 0 10px 30px rgba(150, 104, 56, 0.08); border: 1px solid #ebdccb;">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success_doa')): ?>
                    <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 14px 18px; border-radius: 10px; margin-bottom: 20px; font-size: 0.92rem; display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-check-circle" style="color: #10b981; font-size: 1.2rem;"></i>
                        <div><?php echo e(session('success_doa')); ?></div>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
                    <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 0.88rem;">
                        <?php echo e($errors->first()); ?>

                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <form method="POST" action="<?php echo e(route('doa.kirim')); ?>" style="display: flex; flex-direction: column; gap: 16px;">
                    <?php echo csrf_field(); ?>
                    <div>
                        <textarea name="isi_permohonan" rows="5" required
                                  placeholder="Tuliskan pokok permohonan doa atau pergumulan Anda di sini..."
                                  style="width: 100%; border: 1px solid #cbd5e1; border-radius: 10px; padding: 16px; font-size: 0.95rem; font-family: inherit; resize: vertical; line-height: 1.6; color: #1e293b; background: #fafafa; transition: border-color 0.2s;"
                                  onfocus="this.style.borderColor='#966838'; this.style.background='#fff';"
                                  onblur="this.style.borderColor='#cbd5e1';"><?php echo e(old('isi_permohonan')); ?></textarea>
                    </div>

                    <div>
                        <button type="submit" class="btn btn-primary" style="width: 100%; height: 48px; font-size: 0.95rem; font-weight: 600; display: inline-flex; align-items: center; justify-content: center; gap: 8px; border-radius: 10px; background: #966838; color: #fff; border: none; cursor: pointer; transition: all 0.2s ease;">
                            <i class="fas fa-paper-plane"></i> Kirimkan Pokok Doa
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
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
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/pages/home/index.blade.php ENDPATH**/ ?>