<?php $__env->startSection('title', 'Fungsionaris PHMJ - GKI Betlehem'); ?>

<?php $__env->startSection('content'); ?>
    <section class="hero hero-small">
        <div class="hero-content">
            <h1 class="hero-title">PHMJ</h1>
            <p class="hero-subtitle">Pelaksana Harian Majelis Jemaat GKI Betlehem</p>
        </div>
    </section>

    <?php
        // Organize PHMJ Data
        $ketua = $phmjList->first(function ($item) {
            return $item->jabatan && strtolower($item->jabatan->nama_jabatan) === 'ketua majelis jemaat';
        });

        $officers = $phmjList->filter(function ($item) {
            if (!$item->jabatan)
                return false;
            $j = strtolower($item->jabatan->nama_jabatan);
            return in_array($j, [
                'wakil ketua majelis jemaat',
                'sekretaris majelis jemaat',
                'wakil sekretaris majelis jemaat',
                'bendahara majelis jemaat'
            ]);
        })->sortBy(function ($item) {
            $j = strtolower($item->jabatan->nama_jabatan);
            if (str_contains($j, 'wakil ketua'))
                return 1;
            if ($j === 'sekretaris majelis jemaat')
                return 2;
            if (str_contains($j, 'wakil sekretaris'))
                return 3;
            if (str_contains($j, 'bendahara'))
                return 4;
            return 5;
        });

        // Map abbreviations to full names
        $urusanInfo = [
            'PSDMKP' => 'Pengembangan Sumber Daya Manusia & Kelembagaan Pelayanan',
            'MPPK' => 'Misi, Pelayanan, Pekabaran Injil & Koinonia',
            'PPJ' => 'Pembinaan & Pendidikan Jemaat',
            'PKK' => 'Pelayanan Keluarga & Kategorial',
            'AEKP' => 'Anggaran, Ekonomi, Kesehatan & Properti',
        ];

        $urusanMembers = $phmjList->filter(function ($item) {
            return $item->jabatan && str_contains(strtolower($item->jabatan->nama_jabatan), 'urusan');
        })->groupBy(function ($item) {
            // e.g., "Anggota Urusan PSDMKP" -> "PSDMKP"
            $parts = explode('Urusan', $item->jabatan->nama_jabatan);
            return trim(end($parts));
        });

        // Default logo profil
        $defaultLogo = 'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="%23d1c4ae"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>';
    ?>

    <section class="section phmj-section">
        <div class="container">

            <!-- Section intro -->
            <div class="phmj-intro">
                <div class="phmj-intro-badge">
                    <i class="fas fa-cross"></i>
                    Periode Pelayanan 2024 – 2027
                </div>
                <h2 class="phmj-intro-title">Struktur Kepemimpinan</h2>
                <p class="phmj-intro-desc">
                    Majelis Jemaat dipilih dan dipercaya untuk memimpin pelayanan gereja demi terwujudnya
                    visi GKI Betlehem sebagai gereja yang hidup, bertumbuh, dan bermisi.
                </p>
            </div>

            <!-- Ketua -->
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($ketua): ?>
                <div class="phmj-leader-wrap">
                    <div class="phmj-leader-card">
                        <div class="phmj-leader-avatar">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($ketua->foto): ?>
                                <img src="<?php echo e(asset('storage/' . $ketua->foto)); ?>" alt="<?php echo e($ketua->nama); ?>" class="phmj-img-profile">
                            <?php else: ?>
                                <img src="<?php echo e($defaultLogo); ?>" alt="Default Profile" class="phmj-img-profile default">
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div class="phmj-leader-badge-role"><?php echo e($ketua->jabatan->nama_jabatan); ?></div>
                        <div class="phmj-leader-name"><?php echo e($ketua->nama); ?></div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($ketua->deskripsi): ?>
                            <div class="phmj-leader-contact">
                                <i class="fas fa-phone-alt"></i>
                                <span><?php echo e($ketua->deskripsi); ?></span>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <!-- Officers Grid -->
            <div class="phmj-officers-grid">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $officers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $officer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div class="phmj-leader-card" style="margin: 0 auto;">
                        <div class="phmj-leader-avatar">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($officer->foto): ?>
                                <img src="<?php echo e(asset('storage/' . $officer->foto)); ?>" alt="<?php echo e($officer->nama); ?>"
                                    class="phmj-img-profile">
                            <?php else: ?>
                                <img src="<?php echo e($defaultLogo); ?>" alt="Default Profile" class="phmj-img-profile default">
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div class="phmj-leader-badge-role"><?php echo e($officer->jabatan->nama_jabatan); ?></div>
                        <div class="phmj-leader-name"><?php echo e($officer->nama); ?></div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($officer->deskripsi): ?>
                            <div class="phmj-leader-contact">
                                <i class="fas fa-phone-alt"></i>
                                <span><?php echo e($officer->deskripsi); ?></span>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>

            <!-- Urusan Section -->
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($urusanMembers->count() > 0): ?>
                <div class="phmj-urusan-section">
                    <div class="phmj-urusan-header">
                        <div class="phmj-urusan-label-wrap">
                            <span class="phmj-urusan-eyebrow">Bidang Pelayanan</span>
                            <h2 class="phmj-urusan-title">Urusan-Urusan</h2>
                            <p class="phmj-urusan-subtitle">Pendukung Pelayanan Majelis Jemaat</p>
                        </div>
                    </div>

                    <div class="phmj-urusan-grid">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $urusanMembers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $urusanName => $members): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <div class="phmj-urusan-card">
                                <div class="phmj-urusan-card-top">
                                    <div class="phmj-urusan-name-wrap">
                                        <div class="phmj-urusan-badge">Urusan <?php echo e($urusanName); ?></div>
                                        <p class="phmj-urusan-desc"><?php echo e($urusanInfo[$urusanName] ?? 'Bidang Pelayanan Gereja'); ?></p>
                                    </div>
                                </div>
                                <ul class="phmj-urusan-members">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <li>
                                            <?php echo e($member->nama); ?>

                                        </li>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </ul>
                            </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/pages/functionaries/phmj.blade.php ENDPATH**/ ?>