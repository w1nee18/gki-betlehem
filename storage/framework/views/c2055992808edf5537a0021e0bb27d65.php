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

                <?php
                    $sectors = [
                        [
                            'number' => 'I',
                            'name' => 'Sikhem',
                            'color' => 'blue',
                            'icon' => 'fas fa-map-pin',
                            'desc' => 'Meliputi wilayah perumahan dan RT sekitar Sikhem dengan pelayanan kategorial aktif.'
                        ],
                        [
                            'number' => 'II',
                            'name' => 'Moria',
                            'color' => 'green',
                            'icon' => 'fas fa-map-pin',
                            'desc' => 'Wilayah Moria dengan komunitas jemaat yang aktif dalam setiap persekutuan.'
                        ],
                        [
                            'number' => 'III',
                            'name' => 'Galilea',
                            'color' => 'purple',
                            'icon' => 'fas fa-map-pin',
                            'desc' => 'Sektor Galilea mencakup lingkungan perumahan di kawasan barat kota.'
                        ],
                        [
                            'number' => 'IV',
                            'name' => 'Kalvari',
                            'color' => 'orange',
                            'icon' => 'fas fa-map-pin',
                            'desc' => 'Sektor Kalvari bertugas melayani jemaat di kawasan Kalvari dan sekitarnya.'
                        ],
                        [
                            'number' => 'V',
                            'name' => 'Betania',
                            'color' => 'teal',
                            'icon' => 'fas fa-map-pin',
                            'desc' => 'Sektor Betania meliputi wilayah timur dengan pelayanan berbasis keluarga.'
                        ],
                    ];
                ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $sectors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sector): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div class="coord-card coord-card--<?php echo e($sector['color']); ?>">
                        <div class="coord-card-header">
                            <div class="coord-sector-badge">Sektor <?php echo e($sector['number']); ?></div>

                        </div>
                        <h3 class="coord-sector-name"><?php echo e($sector['name']); ?></h3>
                        <p class="coord-sector-desc"><?php echo e($sector['desc']); ?></p>
                        <div class="coord-sector-footer">
                            <div class="coord-coordinator-label">
                                <i class="fas fa-user-tie"></i>
                                Koordinator Sektor
                            </div>
                            <div class="coord-coordinator-name">Pnt. [Nama Koordinator]</div>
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
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/pages/functionaries/coordinator.blade.php ENDPATH**/ ?>