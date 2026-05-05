<?php $__env->startSection('title', 'Formulir - GKI Betlehem'); ?>

<?php $__env->startSection('content'); ?>
    <section class="hero hero-small">
        <div class="hero-content">
            <h1 class="hero-title">Formulir Gereja</h1>
            <p class="hero-subtitle">Unduh Formulir Pelayanan dan Administrasi</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="grid-cols-3">

                <?php $__empty_1 = true; $__currentLoopData = $formulir; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $form): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="donation-card" style="text-align: center;">
                        <div class="donation-icon-wrapper" style="margin: 0 auto 1.5rem; background: var(--bg-medium); color: var(--primary-color);">
                            <i class="fas fa-file-contract"></i>
                        </div>
                        <h3 class="donation-card-title"><?php echo e($form->judul_konten); ?></h3>
                        <p class="donation-card-text" style="min-height: 60px;">
                            <?php echo e($form->deskripsi ?: 'Silakan unduh formulir ini untuk keperluan administrasi dan pelayanan jemaat.'); ?>

                        </p>
                        <?php if($form->dokumen): ?>
                            <a href="<?php echo e(asset('storage/' . $form->dokumen)); ?>" target="_blank" class="btn btn-primary">
                                <i class="fas fa-download"></i> Unduh
                            </a>
                        <?php else: ?>
                            <button class="btn btn-secondary" disabled>File Belum Tersedia</button>
                        <?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div style="grid-column: 1 / -1; text-align: center; padding: 4rem 2rem; background: var(--bg-light); border-radius: 16px;">
                        <i class="fas fa-file-invoice" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 1rem; display: block;"></i>
                        <p style="color: var(--text-muted); font-size: 1.1rem;">Belum ada formulir yang dapat diunduh saat ini.</p>
                    </div>
                <?php endif; ?>

            </div>
            
            <div class="pagination-wrapper" style="margin-top: 3rem;">
                <?php echo e($formulir->links()); ?>

            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/pages/downloads/form.blade.php ENDPATH**/ ?>