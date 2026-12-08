<?php $__env->startSection('title', $news->judul_konten . ' - GKI Betlehem'); ?>

<?php $__env->startSection('content'); ?>
    <section class="section news-detail-section">
        <div class="container news-detail-container">

            <h1 class="news-detail-title"><?php echo e($news->judul_konten); ?></h1>

            <div class="news-detail-date">
                <?php echo e(\Carbon\Carbon::parse($news->tanggal_konten)->format('d/m/Y')); ?>

            </div>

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
                <div class="news-detail-image-wrapper">
                    <img src="<?php echo e(asset('storage/' . $news->dokumen)); ?>" alt="<?php echo e($news->judul_konten); ?>" class="news-detail-image">
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <div class="news-detail-body content-body">
                <?php echo $news->deskripsi; ?>

            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($news->dokumen && !$isImage): ?>
                <div class="news-detail-attachment">
                    <h4 class="news-detail-attachment-title">Dokumen Lampiran</h4>
                    <a href="<?php echo e(asset('storage/' . $news->dokumen)); ?>" target="_blank" class="btn-download-attachment">
                        <i class="fas fa-download"></i> Unduh Dokumen
                    </a>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <div class="news-detail-footer">
                <a href="<?php echo e(route('informations.news')); ?>" class="news-detail-back-btn">
                    <i class="fas fa-arrow-left"></i> KEMBALI
                </a>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/pages/informations/news/show.blade.php ENDPATH**/ ?>