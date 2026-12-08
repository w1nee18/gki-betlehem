<?php $__env->startSection('title', 'Fungsionaris PHMJ - GKI Betlehem'); ?>

<?php $__env->startSection('content'); ?>
    <section class="hero hero-small">
        <div class="hero-content">
            <h1 class="hero-title">PHMJ</h1>
            <p class="hero-subtitle">Pelaksana Harian Majelis Jemaat GKI Betlehem</p>
        </div>
    </section>


    <section class="section phmj-section">
        <div class="container">
            <div class="phmj-intro">
                <div class="phmj-intro-badge">
                    <i class="fas fa-cross"></i>
                    Periode Pelayanan 2021 – 2027
                </div>
                <h2 class="phmj-intro-title">Struktur Kepemimpinan</h2>
                <p class="phmj-intro-desc">
                    Majelis Jemaat dipilih dan dipercaya untuk memimpin pelayanan gereja demi terwujudnya
                    visi GKI Betlehem sebagai gereja yang hidup, bertumbuh, dan bermisi.
                </p>
            </div>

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
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/pages/functionaries/phmj.blade.php ENDPATH**/ ?>