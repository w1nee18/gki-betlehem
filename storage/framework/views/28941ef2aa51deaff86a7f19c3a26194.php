<?php $__env->startSection('title', 'Pokok Doa Jemaat - GKI Betlehem DOK II Jayapura'); ?>
<?php $__env->startSection('content'); ?>
    <section class="hero hero-small">
        <div class="hero-content">
            <h1 class="hero-title">Pokok Doa Jemaat</h1>
            <p class="hero-subtitle">"Saling mendoakanlah kamu, supaya kamu sembuh. Doa orang yang benar, bila dengan yakin didoakan, sangat besar kuasanya." (Yakobus 5:16b)</p>
        </div>
    </section>

    <section class="section" style="background-color: #f8fafc; padding: 60px 0;">
        <div class="container" style="max-width: 1100px; margin: 0 auto; padding: 0 20px;">
            <div style="background: #ffffff; border-radius: 16px; padding: 30px; box-shadow: 0 4px 20px rgba(0,0,0,0.04); margin-bottom: 40px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px; border-left: 5px solid #8C643E;">
                <div style="max-width: 700px;">
                    <h3 style="font-size: 1.25rem; font-weight: 700; color: #1e293b; margin: 0 0 6px 0;">
                        Apakah Anda Membutuhkan Dukungan Doa?
                    </h3>
                    <p style="color: #64748b; font-size: 0.92rem; margin: 0; line-height: 1.6;">
                        Setiap pergumulan sakit penyakit, keluarga, pekerjaan, maupun ucapan syukur dapat Anda sampaikan kepada Majelis dan Tim Pelayan Doa Jemaat GKI Betlehem.
                    </p>
                </div>
                <div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Auth::user()->role && Auth::user()->role->nama_role === 'Jemaat'): ?>
                            <a href="<?php echo e(route('jemaat.permohonan-doa.create')); ?>" class="btn-primary" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; border-radius: 10px; background: #8C643E; color: #fff; text-decoration: none; font-weight: 600;">
                                <i class="fas fa-hands-praying"></i> Kirim Pokok Doa
                            </a>
                        <?php else: ?>
                            <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn-primary" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; border-radius: 10px; background: #8C643E; color: #fff; text-decoration: none; font-weight: 600;">
                                Buka Panel Admin
                            </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="btn-primary" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; border-radius: 10px; background: #8C643E; color: #fff; text-decoration: none; font-weight: 600;">
                            <i class="fas fa-sign-in-alt"></i> Masuk untuk Kirim Doa
                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 24px;">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $pokokDoa; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div style="background: #ffffff; border-radius: 14px; padding: 24px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); border: 1px solid #e2e8f0; display: flex; flex-direction: column;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                            <span style="font-size: 0.78rem; font-weight: 600; padding: 4px 10px; border-radius: 9999px; background: #eff6ff; color: #1e40af;">
                                <i class="fas fa-tag"></i> <?php echo e($doa->kategori ?? 'Umum'); ?>

                            </span>
                            <span style="font-size: 0.8rem; color: #94a3b8;">
                                <?php echo e(\Carbon\Carbon::parse($doa->tanggal_pengajuan)->translatedFormat('d M Y')); ?>

                            </span>
                        </div>

                        <div style="font-size: 0.95rem; color: #334155; line-height: 1.6; margin-bottom: 20px; flex: 1; font-style: italic;">
                            "<?php echo e($doa->isi_permohonan); ?>"
                        </div>

                        <div style="border-top: 1px solid #f1f5f9; padding-top: 14px; display: flex; justify-content: space-between; align-items: center;">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <div style="width: 34px; height: 34px; border-radius: 50%; background: #f1f5f9; display: flex; align-items: center; justify-content: center; color: #8C643E; font-size: 0.9rem;">
                                    <i class="fas <?php echo e($doa->is_anonim ? 'fa-user-secret' : 'fa-user'); ?>"></i>
                                </div>
                                <div>
                                    <div style="font-size: 0.86rem; font-weight: 600; color: #1e293b;">
                                        <?php echo e($doa->is_anonim ? 'Jemaat (Anonim)' : ($doa->jemaat->nama ?? 'Jemaat')); ?>

                                    </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$doa->is_anonim && $doa->jemaat?->sektor): ?>
                                        <div style="font-size: 0.76rem; color: #64748b;">
                                            <?php echo e($doa->jemaat->sektor->nama_wilayah); ?>

                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>

                            <span style="font-size: 0.78rem; font-weight: 600; padding: 4px 8px; border-radius: 6px; background: #ecfdf5; color: #047857;">
                                <i class="fas fa-check"></i> <?php echo e($doa->status == 'Selesai' ? 'Selesai' : 'Didoakan'); ?>

                            </span>
                        </div>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <div style="grid-column: 1 / -1; text-align: center; padding: 60px 20px; background: #fff; border-radius: 14px;">
                        <i class="fas fa-hands-praying" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 14px;"></i>
                        <h4 style="color: #64748b; font-weight: 500;">Belum ada pokok doa publik yang ditampilkan saat ini.</h4>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pokokDoa->hasPages()): ?>
                <div style="margin-top: 36px; display: flex; justify-content: center;">
                    <?php echo e($pokokDoa->links()); ?>

                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/pages/informations/doa.blade.php ENDPATH**/ ?>