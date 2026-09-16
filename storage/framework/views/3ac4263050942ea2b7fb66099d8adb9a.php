<?php $__env->startSection('title', 'Permohonan Doa Jemaat'); ?>
<?php $__env->startSection('content'); ?>
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 class="page-greeting" style="margin-bottom: 4px;">Permohonan Doa Jemaat</h2>
        <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Pelayanan pastoral & pokok doa syafaat dari jemaat GKI Betlehem</p>
    </div>
    <div>
        <a href="<?php echo e(route('informations.doa')); ?>" target="_blank" class="btn-admin-secondary" style="padding: 9px 16px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; color: #334155; background: #fff;">
            <i class="fas fa-globe"></i> Lihat Pokok Doa Publik
        </a>
    </div>
</div>


<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #f59e0b; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Permohonan Baru</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #d97706;">
            <?php echo e($totalBaru); ?> Pokok
        </div>
    </div>
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #3b82f6; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Sedang Didoakan</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #2563eb;">
            <?php echo e($totalDidoakan); ?> Pokok
        </div>
    </div>
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #10b981; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Selesai Didoakan</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #059669;">
            <?php echo e($totalSelesai); ?> Pokok
        </div>
    </div>
</div>


<div class="admin-card" style="margin-bottom: 20px; padding: 16px 20px;">
    <form method="GET" action="<?php echo e(route('admin.permohonan-doa.index')); ?>" style="display: flex; gap: 14px; align-items: center; flex-wrap: wrap;">
        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Status:</label>
            <select name="status" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem;" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="Baru" <?php echo e($status == 'Baru' ? 'selected' : ''); ?>>Baru</option>
                <option value="Didoakan" <?php echo e($status == 'Didoakan' ? 'selected' : ''); ?>>Sedang Didoakan</option>
                <option value="Selesai" <?php echo e($status == 'Selesai' ? 'selected' : ''); ?>>Selesai</option>
            </select>
        </div>

        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Kategori:</label>
            <select name="kategori" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem;" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $kategoriList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <option value="<?php echo e($k); ?>" <?php echo e($kategori == $k ? 'selected' : ''); ?>><?php echo e($k); ?></option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </select>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($status || $kategori): ?>
            <a href="<?php echo e(route('admin.permohonan-doa.index')); ?>" style="color: #64748b; font-size: 0.85rem; text-decoration: none; padding: 6px 12px; background: #f1f5f9; border-radius: 6px;">
                <i class="fas fa-undo"></i> Reset
            </a>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </form>
</div>


<div class="admin-card">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">No</th>
                    <th style="width: 160px;">Pengaju</th>
                    <th style="width: 120px;">Kategori</th>
                    <th>Pokok Permohonan Doa</th>
                    <th style="width: 120px; text-align: center;">Tgl Masuk</th>
                    <th style="width: 140px; text-align: center;">Status</th>
                    <th style="width: 120px; text-align: center;">Publikasi</th>
                    <th style="width: 70px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $doaList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr>
                        <td style="text-align: center;"><?php echo e($doaList->firstItem() + $i); ?></td>
                        <td>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->is_anonim): ?>
                                <span class="badge gray" style="font-size: 0.8rem; margin-bottom: 2px;">
                                    <i class="fas fa-user-secret"></i> Anonim
                                </span>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->jemaat): ?>
                                    <div style="font-size: 0.78rem; color: #94a3b8;" title="Nama asli hanya terlihat oleh Majelis/Sekretariat">
                                        (<?php echo e($item->jemaat->nama); ?>)
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php else: ?>
                                <div style="font-weight: 600; color: #1e293b; font-size: 0.9rem;">
                                    <?php echo e($item->jemaat->nama ?? 'Jemaat'); ?>

                                </div>
                                <div style="font-size: 0.8rem; color: #64748b;">
                                    <?php echo e($item->jemaat?->sektor?->nama_wilayah ?? '-'); ?>

                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                        <td>
                            <span class="badge blue" style="font-size: 0.82rem;">
                                <?php echo e($item->kategori ?? 'Umum'); ?>

                            </span>
                        </td>
                        <td>
                            <div style="font-size: 0.88rem; color: #334155; line-height: 1.5;">
                                <?php echo e($item->isi_permohonan); ?>

                            </div>
                        </td>
                        <td style="text-align: center; font-size: 0.85rem; color: #64748b;">
                            <?php echo e(\Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y')); ?>

                        </td>
                        <td style="text-align: center;">
                            <form action="<?php echo e(route('admin.permohonan-doa.status', $item)); ?>" method="POST">
                                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                <select name="status" onchange="this.form.submit()" class="form-control" style="height: 30px; font-size: 0.8rem; padding: 2px 6px; border-radius: 4px; font-weight: 600; color: <?php echo e(match($item->status) { 'Baru' => '#d97706', 'Didoakan' => '#2563eb', 'Selesai' => '#059669', default => '#475569' }); ?>;">
                                    <option value="Baru" <?php echo e($item->status == 'Baru' ? 'selected' : ''); ?>>Baru</option>
                                    <option value="Didoakan" <?php echo e($item->status == 'Didoakan' ? 'selected' : ''); ?>>Didoakan</option>
                                    <option value="Selesai" <?php echo e($item->status == 'Selesai' ? 'selected' : ''); ?>>Selesai</option>
                                </select>
                            </form>
                        </td>
                        <td style="text-align: center;">
                            <form action="<?php echo e(route('admin.permohonan-doa.toggle-publik', $item)); ?>" method="POST">
                                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                <button type="submit" class="btn-sm" style="background: <?php echo e($item->is_publik ? '#10b981' : '#cbd5e1'); ?>; color: <?php echo e($item->is_publik ? '#fff' : '#475569'); ?>; border: none; border-radius: 9999px; padding: 4px 10px; font-size: 0.78rem; cursor: pointer;" title="Klik untuk toggle publikasi ke website">
                                    <i class="fas <?php echo e($item->is_publik ? 'fa-eye' : 'fa-eye-slash'); ?>"></i>
                                    <?php echo e($item->is_publik ? 'Publik' : 'Privat'); ?>

                                </button>
                            </form>
                        </td>
                        <td class="action-cell" style="text-align: center;">
                            <form action="<?php echo e(route('admin.permohonan-doa.destroy', $item)); ?>" method="POST" style="display: inline;">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="button" class="btn-sm btn-delete" onclick="confirmDelete(this.closest('form'))">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px; color: #94a3b8;">
                            <i class="fas fa-praying-hands" style="font-size: 2.2rem; display: block; margin-bottom: 8px; opacity: 0.4;"></i>
                            Belum ada permohonan doa pada filter ini.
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

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/admin/permohonan-doa/index.blade.php ENDPATH**/ ?>