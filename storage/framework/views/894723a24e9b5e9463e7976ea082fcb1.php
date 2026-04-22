<?php $__env->startSection('title', 'Berita - GKI Betlehem'); ?>

<?php $__env->startSection('content'); ?>
    <section class="hero hero-small">
        <div class="hero-content">
            <h1 class="hero-title">Berita</h1>
            <p class="hero-subtitle">Kabar Terbaru Seputar Pelayanan dan Kegiatan Gereja</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2rem;">

                <?php $__empty_1 = true; $__currentLoopData = $newsList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $news): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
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
                    <div style="grid-column: 1 / -1; text-align: center; padding: 4rem 2rem; background: var(--bg-white); border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                        <i class="fas fa-inbox" style="font-size: 4rem; color: #cbd5e1; margin-bottom: 1.5rem;"></i>
                        <h3 style="color: var(--text-dark); margin-bottom: 0.5rem;">Belum Ada Berita</h3>
                        <p style="color: var(--text-muted); font-size: 1.1rem;">Belum ada berita atau informasi yang dipublikasikan saat ini.</p>
                    </div>
                <?php endif; ?>

            </div>

            <!-- Pagination -->
            <?php if($newsList->hasPages()): ?>
                <div style="margin-top: 3rem; display: flex; justify-content: center;">
                    <?php echo e($newsList->links()); ?>

                </div>
            <?php endif; ?>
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
        
        /* Pagination custom styles if needed, usually Laravel provides default classes or we can override slightly */
        .pagination { display: flex; padding-left: 0; list-style: none; border-radius: 0.25rem; }
        .page-link { position: relative; display: block; padding: 0.5rem 0.75rem; margin-left: -1px; line-height: 1.25; color: var(--primary-color); background-color: #fff; border: 1px solid #dee2e6; }
        .page-item.active .page-link { z-index: 3; color: #fff; background-color: var(--primary-color); border-color: var(--primary-color); }
        .page-item.disabled .page-link { color: #6c757d; pointer-events: none; cursor: auto; background-color: #fff; border-color: #dee2e6; }
    </style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/pages/informations/news.blade.php ENDPATH**/ ?>