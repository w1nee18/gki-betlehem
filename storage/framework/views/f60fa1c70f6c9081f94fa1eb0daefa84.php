<?php $__env->startSection('title', 'Kegiatan & Agenda Gereja - GKI Betlehem'); ?>

<?php $__env->startSection('content'); ?>
    <section class="hero hero-small">
        <div class="hero-content">
            <h1 class="hero-title">Kegiatan &amp; Agenda Gereja</h1>
            <p class="hero-subtitle">Ikuti Berbagai Kegiatan Persekutuan, Pelayanan, dan Pembinaan Iman di GKI Betlehem</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <!-- Filter & Search Toolbar -->
            <div style="background: #fff; padding: 1.25rem 1.5rem; border-radius: 14px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border: 1px solid rgba(0,0,0,0.06); margin-bottom: 2.5rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap; align-items: center;">
                    <span style="font-size: 0.85rem; font-weight: 600; color: #64748b; margin-right: 4px;">Status:</span>
                    <a href="<?php echo e(route('informations.kegiatan')); ?>" 
                       style="padding: 6px 14px; border-radius: 9999px; font-size: 0.82rem; font-weight: 600; text-decoration: none; transition: all 0.2s; <?php echo e(empty($status) ? 'background: #966838; color: #fff;' : 'background: #f1f5f9; color: #475569;'); ?>">
                        Semua
                    </a>
                    <a href="<?php echo e(route('informations.kegiatan', ['status' => 'Pendaftaran Dibuka', 'q' => $search])); ?>" 
                       style="padding: 6px 14px; border-radius: 9999px; font-size: 0.82rem; font-weight: 600; text-decoration: none; transition: all 0.2s; <?php echo e($status === 'Pendaftaran Dibuka' ? 'background: #059669; color: #fff;' : 'background: #f1f5f9; color: #475569;'); ?>">
                        Pendaftaran Dibuka
                    </a>
                    <a href="<?php echo e(route('informations.kegiatan', ['status' => 'Ditutup', 'q' => $search])); ?>" 
                       style="padding: 6px 14px; border-radius: 9999px; font-size: 0.82rem; font-weight: 600; text-decoration: none; transition: all 0.2s; <?php echo e($status === 'Ditutup' ? 'background: #dc2626; color: #fff;' : 'background: #f1f5f9; color: #475569;'); ?>">
                        Ditutup
                    </a>
                    <a href="<?php echo e(route('informations.kegiatan', ['status' => 'Selesai', 'q' => $search])); ?>" 
                       style="padding: 6px 14px; border-radius: 9999px; font-size: 0.82rem; font-weight: 600; text-decoration: none; transition: all 0.2s; <?php echo e($status === 'Selesai' ? 'background: #475569; color: #fff;' : 'background: #f1f5f9; color: #475569;'); ?>">
                        Selesai
                    </a>
                </div>

                <form action="<?php echo e(route('informations.kegiatan')); ?>" method="GET" style="display: flex; gap: 8px; flex: 1; max-width: 340px;">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($status): ?>
                        <input type="hidden" name="status" value="<?php echo e($status); ?>">
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <input type="text" name="q" value="<?php echo e($search ?? ''); ?>" placeholder="Cari kegiatan atau lokasi..." 
                           style="flex: 1; padding: 8px 14px; border-radius: 8px; border: 1px solid #cbd5e1; font-size: 0.85rem; outline: none;">
                    <button type="submit" class="btn btn-primary" style="padding: 8px 16px; font-size: 0.85rem;">Cari</button>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($search): ?>
                        <a href="<?php echo e(route('informations.kegiatan', ['status' => $status])); ?>" class="btn btn-secondary" style="padding: 8px 12px; font-size: 0.85rem; display: flex; align-items: center;">✕</a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </form>
            </div>

            <!-- Kegiatan Cards Grid -->
            <div class="news-grid">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $kegiatanList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kegiatan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div class="news-card" style="display: flex; flex-direction: column;">
                        <!-- Thumbnail / Poster -->
                        <div class="news-image-wrapper" style="position: relative; height: 210px; background: linear-gradient(135deg, #f8f5f0 0%, #e2d9cc 100%); display: flex; align-items: center; justify-content: center; overflow: hidden;">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($kegiatan->poster): ?>
                                <img src="<?php echo e(asset('storage/' . $kegiatan->poster)); ?>" alt="<?php echo e($kegiatan->nama_kegiatan); ?>" class="news-image">
                            <?php else: ?>
                                <div style="text-align: center; color: #966838; padding: 1.5rem;">
                                    <i class="fas fa-calendar-star" style="font-size: 3rem; margin-bottom: 0.5rem; display: block; opacity: 0.85;"></i>
                                    <span style="font-size: 0.85rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Agenda GKI Betlehem</span>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <!-- Status Badge Floating -->
                            <div style="position: absolute; top: 12px; right: 12px;">
                                <span style="font-size: 0.75rem; font-weight: 700; padding: 4px 10px; border-radius: 9999px; box-shadow: 0 2px 6px rgba(0,0,0,0.15); <?php echo e($kegiatan->status === 'Pendaftaran Dibuka' ? 'background: #10b981; color: #fff;' : ($kegiatan->status === 'Ditutup' ? 'background: #ef4444; color: #fff;' : 'background: #64748b; color: #fff;')); ?>">
                                    <?php echo e($kegiatan->status); ?>

                                </span>
                            </div>

                            <!-- Date Tag Floating -->
                            <div style="position: absolute; bottom: 12px; left: 12px; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(4px); padding: 4px 10px; border-radius: 8px; font-size: 0.78rem; font-weight: 700; color: #1e293b; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                <i class="fas fa-calendar-alt" style="color: #966838; margin-right: 4px;"></i>
                                <?php echo e(\Carbon\Carbon::parse($kegiatan->tanggal_mulai)->translatedFormat('d M Y')); ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($kegiatan->tanggal_selesai && $kegiatan->tanggal_selesai != $kegiatan->tanggal_mulai): ?>
                                    - <?php echo e(\Carbon\Carbon::parse($kegiatan->tanggal_selesai)->translatedFormat('d M Y')); ?>

                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="news-body" style="flex: 1; display: flex; flex-direction: column; padding: 1.25rem;">
                            <h3 class="news-title" style="margin-bottom: 0.5rem; font-size: 1.15rem; line-height: 1.4;">
                                <?php echo e($kegiatan->nama_kegiatan); ?>

                            </h3>

                            <div style="display: flex; flex-direction: column; gap: 6px; font-size: 0.82rem; color: #64748b; margin-bottom: 0.85rem;">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($kegiatan->tempat): ?>
                                    <div><i class="fas fa-map-marker-alt" style="color: #966838; width: 16px;"></i> <?php echo e($kegiatan->tempat); ?></div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <div>
                                    <i class="fas fa-users" style="color: #966838; width: 16px;"></i> 
                                    Kuota: <strong><?php echo e($kegiatan->kuota ? $kegiatan->kuota . ' Peserta' : 'Tidak Dibatasi'); ?></strong>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($kegiatan->pendaftaran_count)): ?>
                                        <span style="color: #94a3b8;"> (<?php echo e($kegiatan->pendaftaran_count); ?> terdaftar)</span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>

                            <p class="news-excerpt" style="font-size: 0.85rem; line-height: 1.5; color: #475569; margin-bottom: 1.25rem; flex: 1;">
                                <?php echo e(Str::limit(strip_tags($kegiatan->deskripsi ?? 'Tidak ada deskripsi rinci untuk kegiatan ini.'), 130)); ?>

                            </p>

                            <!-- Actions -->
                            <div style="display: flex; gap: 8px; align-items: center; justify-content: space-between; border-top: 1px solid #f1f5f9; padding-top: 0.85rem; margin-top: auto;">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($kegiatan->poster): ?>
                                    <a href="<?php echo e(asset('storage/' . $kegiatan->poster)); ?>" target="_blank"
                                       style="font-size: 0.8rem; font-weight: 600; color: #64748b; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                                        <i class="fas fa-image"></i> Poster
                                    </a>
                                <?php else: ?>
                                    <span></span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($kegiatan->status === 'Pendaftaran Dibuka'): ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->role && auth()->user()->role->nama_role === 'Jemaat'): ?>
                                            <a href="<?php echo e(route('jemaat.kegiatan.index')); ?>" class="btn btn-primary" style="padding: 6px 14px; font-size: 0.82rem;">
                                                Daftar Kegiatan &rarr;
                                            </a>
                                        <?php else: ?>
                                            <span style="font-size: 0.78rem; color: #059669; font-weight: 600;">Pendaftaran Terbuka</span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <?php else: ?>
                                        <a href="<?php echo e(route('login')); ?>" class="btn btn-primary" style="padding: 6px 14px; font-size: 0.82rem;">
                                            Masuk &amp; Daftar &rarr;
                                        </a>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php else: ?>
                                    <span style="font-size: 0.8rem; color: #94a3b8; font-weight: 500;">
                                        <?php echo e($kegiatan->status === 'Selesai' ? 'Kegiatan Selesai' : 'Pendaftaran Tutup'); ?>

                                    </span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <div style="grid-column: 1 / -1; padding: 4rem 2rem; text-align: center; background: #fff; border-radius: 16px; border: 1px dashed #cbd5e1;">
                        <i class="fas fa-calendar-times" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 1rem; display: block;"></i>
                        <h4 style="font-size: 1.15rem; color: #334155; margin-bottom: 0.5rem;">Tidak Ada Kegiatan Ditemukan</h4>
                        <p style="color: #64748b; font-size: 0.9rem; max-width: 400px; margin: 0 auto;">
                            <?php echo e($search ? 'Tidak ada kegiatan yang sesuai dengan kata kunci pencarian Anda.' : 'Belum ada agenda kegiatan yang terdaftar untuk filter ini.'); ?>

                        </p>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($status || $search): ?>
                            <div style="margin-top: 1.25rem;">
                                <a href="<?php echo e(route('informations.kegiatan')); ?>" class="btn btn-secondary btn-sm">Reset Pencarian</a>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <!-- Pagination -->
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($kegiatanList->hasPages()): ?>
                <div style="margin-top: 2.5rem; display: flex; justify-content: center;">
                    <?php echo e($kegiatanList->links()); ?>

                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/pages/informations/kegiatan.blade.php ENDPATH**/ ?>