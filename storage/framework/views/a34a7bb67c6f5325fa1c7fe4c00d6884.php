<?php $__env->startSection('title', 'Tata Ibadah - GKI Betlehem'); ?>

<?php $__env->startSection('content'); ?>
    <section class="hero hero-small">
        <div class="hero-content">
            <h1 class="hero-title">Tata Ibadah</h1>
            <p class="hero-subtitle">Unduh Liturgi dan Panduan Ibadah Mingguan</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="grid-cols-1">
                <ul class="worship-list" style="list-style: none; padding: 0;">
                    <?php $__empty_1 = true; $__currentLoopData = $tataIbadah; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <li class="worship-item" style="background: var(--bg-white); padding: 1.5rem 2rem; border-radius: 12px; margin-bottom: 1rem; box-shadow: var(--shadow-soft); display: flex; justify-content: space-between; align-items: center; transition: transform 0.2s ease;">
                            <div style="display: flex; align-items: center; gap: 1.5rem;">
                                <div style="width: 50px; height: 50px; background: var(--bg-medium); color: var(--primary-color); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                                    <i class="fas fa-book-open"></i>
                                </div>
                                <div>
                                    <h3 class="worship-item-title" style="margin-bottom: 0.25rem; font-size: 1.2rem; color: var(--text-dark);"><?php echo e($item->judul_konten); ?></h3>
                                    <p class="worship-item-subtitle" style="color: var(--text-muted); font-size: 0.9rem;">
                                        <?php echo e(\Carbon\Carbon::parse($item->tanggal_konten)->translatedFormat('l, d F Y')); ?>

                                    </p>
                                </div>
                            </div>
                            <?php if($item->dokumen): ?>
                                <a href="<?php echo e(asset('storage/' . $item->dokumen)); ?>" target="_blank" class="btn btn-primary">
                                    <i class="fas fa-download"></i> Unduh
                                </a>
                            <?php else: ?>
                                <button class="btn btn-secondary" disabled>Belum Ada File</button>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div style="text-align: center; padding: 4rem 2rem; background: var(--bg-light); border-radius: 16px;">
                            <i class="fas fa-book" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 1rem; display: block;"></i>
                            <p style="color: var(--text-muted); font-size: 1.1rem;">Belum ada tata ibadah yang tersedia untuk diunduh.</p>
                        </div>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="pagination-wrapper" style="margin-top: 3rem;">
                <?php echo e($tataIbadah->links()); ?>

            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/pages/downloads/worship.blade.php ENDPATH**/ ?>