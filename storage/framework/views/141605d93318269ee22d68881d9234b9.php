<?php $__env->startSection('title', 'Verifikasi Sakramen'); ?>
<?php $__env->startSection('content'); ?>
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 class="page-greeting" style="margin-bottom: 4px;">Daftar Pengajuan Sakramen</h2>
        <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Verifikasi dan peninjauan pengajuan baptisan, sidi, pernikahan, dan pemakaman</p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="<?php echo e(route('admin.laporan.sakramen')); ?>" class="btn-admin-secondary" style="padding: 9px 16px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; color: #334155; background: #fff;">
            <i class="fas fa-file-invoice"></i> Laporan Sakramen
        </a>
    </div>
</div>


<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #f59e0b; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Menunggu Verifikasi</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #d97706;">
            <?php echo e($totalMenunggu); ?> Pengajuan
        </div>
    </div>
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #10b981; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Disetujui</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #059669;">
            <?php echo e($totalDisetujui); ?> Pelaksanaan
        </div>
    </div>
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #ef4444; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Ditolak</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #dc2626;">
            <?php echo e($totalDitolak); ?> Berkas
        </div>
    </div>
</div>


<div class="admin-card" style="margin-bottom: 20px; padding: 16px 20px;">
    <form method="GET" action="<?php echo e(route('admin.pengajuan-sakramen.index')); ?>" style="display: flex; gap: 14px; align-items: center; flex-wrap: wrap;">
        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Jenis Sakramen:</label>
            <select name="jenis_sakramen" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem;" onchange="this.form.submit()">
                <option value="">Semua Jenis Sakramen</option>
                <option value="Baptis" <?php echo e($jenisSakramen == 'Baptis' ? 'selected' : ''); ?>>Baptisan Kudus</option>
                <option value="Sidi" <?php echo e($jenisSakramen == 'Sidi' ? 'selected' : ''); ?>>Peneguhan Sidi</option>
                <option value="Pernikahan" <?php echo e($jenisSakramen == 'Pernikahan' ? 'selected' : ''); ?>>Pernikahan</option>
                <option value="Pemakaman" <?php echo e($jenisSakramen == 'Pemakaman' ? 'selected' : ''); ?>>Pemakaman</option>
            </select>
        </div>

        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Status:</label>
            <select name="status" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem;" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="Menunggu Verifikasi" <?php echo e($status == 'Menunggu Verifikasi' ? 'selected' : ''); ?>>Menunggu Verifikasi</option>
                <option value="Disetujui" <?php echo e($status == 'Disetujui' ? 'selected' : ''); ?>>Disetujui</option>
                <option value="Ditolak" <?php echo e($status == 'Ditolak' ? 'selected' : ''); ?>>Ditolak</option>
            </select>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($jenisSakramen || $status): ?>
            <a href="<?php echo e(route('admin.pengajuan-sakramen.index')); ?>" style="color: #64748b; font-size: 0.85rem; text-decoration: none; padding: 6px 12px; background: #f1f5f9; border-radius: 6px;">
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
                    <th style="width: 140px;">Jenis Sakramen</th>
                    <th>Nama Pemohon</th>
                    <th style="width: 130px;">Sektor</th>
                    <th style="width: 110px;">Tgl Pengajuan</th>
                    <th style="width: 130px;">Rencana Tgl</th>
                    <th style="width: 140px; text-align: center;">Status</th>
                    <th style="width: 90px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $pengajuanList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr>
                        <td style="text-align: center;"><?php echo e($pengajuanList->firstItem() + $i); ?></td>
                        <td>
                            <span style="font-weight: 600; color: #8C643E; font-size: 0.9rem;">
                                <?php echo e($item->jenis_sakramen); ?>

                            </span>
                        </td>
                        <td>
                            <div style="font-weight: 600; font-size: 0.92rem; color: #1e293b;">
                                <?php echo e($item->jemaat->nama ?? '-'); ?>

                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->jenis_sakramen === 'Pernikahan' && $item->detailPernikahan): ?>
                                <div style="font-size: 0.8rem; color: #64748b;">
                                    Pasangan: <?php echo e($item->detailPernikahan->nama_pasangan); ?>

                                </div>
                            <?php elseif($item->jenis_sakramen === 'Pemakaman' && $item->detailPemakaman): ?>
                                <div style="font-size: 0.8rem; color: #64748b;">
                                    Almarhum: <?php echo e($item->detailPemakaman->nama_almarhum); ?>

                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                        <td style="font-size: 0.88rem; color: #475569;">
                            <?php echo e($item->jemaat?->sektor?->nama_wilayah ?? '-'); ?>

                        </td>
                        <td style="font-size: 0.88rem; color: #64748b;">
                            <?php echo e(\Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y')); ?>

                        </td>
                        <td style="font-size: 0.88rem; color: #334155;">
                            <?php echo e($item->tanggal_pelaksanaan ? \Carbon\Carbon::parse($item->tanggal_pelaksanaan)->format('d/m/Y') : '-'); ?>

                        </td>
                        <td style="text-align: center;">
                            <span class="badge <?php echo e(match($item->status) {
                                'Disetujui' => 'green',
                                'Menunggu Verifikasi' => 'yellow',
                                'Ditolak' => 'red',
                                default => 'gray'
                            }); ?>">
                                <?php echo e($item->status); ?>

                            </span>
                        </td>
                        <td class="action-cell" style="text-align: center;">
                            <a href="<?php echo e(route('admin.pengajuan-sakramen.show', $item)); ?>" class="btn-sm btn-edit" title="Tinjau & Verifikasi">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px; color: #94a3b8;">
                            <i class="fas fa-clipboard-check" style="font-size: 2rem; display: block; margin-bottom: 8px; opacity: 0.4;"></i>
                            Tidak ada permohonan sakramen pada filter ini.
                        </td>
                    </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pengajuanList->hasPages()): ?>
        <div class="pagination-wrapper" style="padding: 16px;">
            <?php echo e($pengajuanList->links()); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views\admin\sakramen\index.blade.php ENDPATH**/ ?>