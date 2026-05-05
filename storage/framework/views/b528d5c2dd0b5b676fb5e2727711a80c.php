<?php $__env->startSection('title', 'Warta Jemaat - GKI Betlehem'); ?>

<?php $__env->startSection('content'); ?>
    <section class="hero hero-small">
        <div class="hero-content">
            <h1 class="hero-title">Warta Jemaat</h1>
            <p class="hero-subtitle">Arsip Informasi Pelayanan dan Keuangan Mingguan</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="grid-cols-2">

                <?php $__empty_1 = true; $__currentLoopData = $warta; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="news-card" style="display: flex; flex-direction: column; justify-content: space-between;">
                        <div class="news-body">
                            <div class="news-meta" style="margin-bottom: 0.5rem; color: var(--primary-color); font-weight: 600;">
                                <i class="fas fa-calendar-alt"></i> <?php echo e(\Carbon\Carbon::parse($item->tanggal_konten)->translatedFormat('d F Y')); ?>

                            </div>
                            <h3 class="news-title" style="margin-bottom: 1rem;"><?php echo e($item->judul_konten); ?></h3>
                            <p class="news-excerpt" style="margin-bottom: 1.5rem;">
                                <?php echo e($item->deskripsi ?: 'Warta jemaat edisi ini berisi informasi jadwal pelayanan, warta keuangan, dan pengumuman jemaat lainnya.'); ?>

                            </p>
                        </div>
                        <div style="padding: 0 1.5rem 1.5rem;">
                            <?php if($item->dokumen): ?>
                                <a href="<?php echo e(asset('storage/' . $item->dokumen)); ?>" target="_blank" class="btn btn-primary" style="width: 100%; text-align: center;">
                                    <i class="fas fa-file-pdf"></i> Download Warta (PDF)
                                </a>
                            <?php else: ?>
                                <button class="btn btn-secondary" style="width: 100%;" disabled>File Belum Tersedia</button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div style="grid-column: 1 / -1; text-align: center; padding: 4rem 2rem; background: var(--bg-light); border-radius: 16px;">
                        <i class="fas fa-scroll" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 1rem; display: block;"></i>
                        <p style="color: var(--text-muted); font-size: 1.1rem;">Belum ada arsip warta jemaat saat ini.</p>
                    </div>
                <?php endif; ?>

            </div>

            <div class="pagination-wrapper" style="margin-top: 3rem;">
                <?php echo e($warta->links()); ?>

            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/pages/downloads/news.blade.php ENDPATH**/ ?>