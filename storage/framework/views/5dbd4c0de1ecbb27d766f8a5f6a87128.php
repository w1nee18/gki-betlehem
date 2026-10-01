<?php $__env->startSection('title', 'Permohonan Doa Saya'); ?>
<?php $__env->startSection('content'); ?>
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 class="page-greeting" style="margin-bottom: 4px;">Permohonan Doa & Syafaat</h2>
        <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Sampaikan pergumulan, permohonan kesembuhan, atau ucapan syukur Anda untuk didoakan bersama</p>
    </div>
    <div>
        <a href="<?php echo e(route('jemaat.permohonan-doa.create')); ?>" class="btn-admin-primary" style="padding: 10px 20px; font-size: 0.9rem; display: inline-flex; align-items: center; gap: 8px; border-radius: 8px; background: #8C643E; color: #fff; text-decoration: none; font-weight: 600;">
            <i class="fas fa-plus"></i> Kirim Pokok Doa Baru
        </a>
    </div>
</div>

<div class="admin-card">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">No</th>
                    <th style="width: 130px; text-align: center;">Tgl Pengajuan</th>
                    <th style="width: 140px;">Kategori</th>
                    <th>Isi Pokok Permohonan Doa</th>
                    <th style="width: 120px; text-align: center;">Tampilan</th>
                    <th style="width: 130px; text-align: center;">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $doaList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr>
                        <td style="text-align: center;"><?php echo e($doaList->firstItem() + $i); ?></td>
                        <td style="text-align: center; color: #64748b; font-size: 0.88rem;">
                            <?php echo e(\Carbon\Carbon::parse($item->tanggal_pengajuan)->translatedFormat('d M Y')); ?>

                        </td>
                        <td>
                            <span class="badge blue" style="font-size: 0.82rem;">
                                <?php echo e($item->kategori ?? 'Umum'); ?>

                            </span>
                        </td>
                        <td>
                            <div style="font-size: 0.9rem; color: #1e293b; line-height: 1.5;">
                                <?php echo e($item->isi_permohonan); ?>

                            </div>
                        </td>
                        <td style="text-align: center;">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->is_anonim): ?>
                                <span class="badge gray" style="font-size: 0.78rem;">
                                    <i class="fas fa-user-secret"></i> Anonim
                                </span>
                            <?php else: ?>
                                <span class="badge blue" style="font-size: 0.78rem;">
                                    <i class="fas fa-user"></i> Terbuka
                                </span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->is_publik): ?>
                                <div style="font-size: 0.75rem; color: #059669; margin-top: 4px;">
                                    <i class="fas fa-globe"></i> Publik
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                        <td style="text-align: center;">
                            <span class="badge <?php echo e(match($item->status) {
                                'Didoakan' => 'blue',
                                'Selesai' => 'green',
                                default => 'yellow'
                            }); ?>">
                                <?php echo e($item->status == 'Baru' ? 'Terkirim' : ($item->status == 'Didoakan' ? 'Sedang Didoakan' : 'Selesai')); ?>

                            </span>
                        </td>
                    </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px; color: #94a3b8;">
                            <i class="fas fa-hands-praying" style="font-size: 2.2rem; display: block; margin-bottom: 8px; opacity: 0.4;"></i>
                            Anda belum pernah mengirimkan pokok permohonan doa.
                        </td>
                    </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($doaList->hasPages()): ?>
        <div class="pagination-wrapper" style="padding: 16px;">
            <?php echo e($doaList->links()); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/pages/jemaat/permohonan-doa/index.blade.php ENDPATH**/ ?>