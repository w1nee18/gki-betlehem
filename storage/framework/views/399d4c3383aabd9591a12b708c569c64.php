<?php $__env->startSection('title', 'Koordinator Sektor - GKI Betlehem'); ?>

<?php $__env->startSection('content'); ?>
    <section class="hero hero-small">
        <div class="hero-content">
            <h1 class="hero-title">Koordinator Sektor</h1>
            <p class="hero-subtitle">Pelayanan Berbasis Wilayah Tempat Tinggal Jemaat</p>
        </div>
    </section>

    <section class="section coord-section">
        <div class="container">

            <!-- Intro -->
            <div class="coord-intro">
                <p class="coord-intro-text">
                    GKI Betlehem membagi wilayah pelayanan menjadi <strong>5 Sektor</strong> untuk memastikan setiap
                    warga jemaat mendapatkan pelayanan pastoral yang maksimal dan terjangkau di lingkungan
                    tempat tinggal masing-masing.
                </p>

            </div>

            <!-- Sector Cards -->
            <div class="coord-grid">

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $sektorList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sektor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div class="coord-card">
                        <div class="coord-card-header">
                            <div class="coord-sector-badge"><?php echo e($sektor->kategori_wilayah ?? 'Rayon'); ?></div>
                        </div>
                        <h3 class="coord-sector-name"><?php echo e($sektor->nama_wilayah); ?></h3>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sektor->deskripsi): ?>
                            <p class="coord-sector-desc"><?php echo e($sektor->deskripsi); ?></p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <div class="coord-sector-footer">
                            <div class="coord-coordinator-label">
                                <i class="fas fa-user-tie"></i>
                                Koordinator Sektor
                            </div>
                            <div class="coord-coordinator-name">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sektor->koordinator): ?>
                                    <?php echo e($sektor->koordinator->nama); ?>

                                <?php else: ?>
                                    <em style="color: #aaa;">Belum ditentukan</em>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                        <div class="coord-kategorial-chips">
                            <span class="coord-chip">PKB</span>
                            <span class="coord-chip">PW</span>
                            <span class="coord-chip">PAM</span>
                            <span class="coord-chip">KSP</span>
                        </div>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/pages/functionaries/coordinator.blade.php ENDPATH**/ ?>