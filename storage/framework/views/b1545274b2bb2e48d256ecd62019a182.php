<?php $__env->startSection('title', 'Detail Kegiatan'); ?>
<?php $__env->startSection('content'); ?>
<div style="margin-bottom: 24px;">
    <div style="margin-bottom: 10px;">
        <a href="<?php echo e(route('admin.kegiatan.index')); ?>" style="color: #8C643E; text-decoration: none; font-size: 0.88rem;">&larr; Kembali</a>
    </div>
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
        <div>
            <h2 class="page-greeting" style="margin-bottom: 4px;"><?php echo e($kegiatan->nama_kegiatan); ?></h2>
            <p style="color: #64748b; font-size: 0.88rem; margin: 0;">
                <?php echo e(\Carbon\Carbon::parse($kegiatan->tanggal_mulai)->translatedFormat('d F Y')); ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($kegiatan->tanggal_selesai): ?> — <?php echo e(\Carbon\Carbon::parse($kegiatan->tanggal_selesai)->translatedFormat('d F Y')); ?> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </p>
        </div>
        <span class="badge <?php echo e(match($kegiatan->status) {
            'Pendaftaran Dibuka' => 'green',
            'Ditutup' => 'yellow',
            'Selesai' => 'gray',
            default => 'gray'
        }); ?>" style="padding: 6px 18px; font-size: 0.85rem;"><?php echo e($kegiatan->status); ?></span>
    </div>
</div>


<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 24px;">
    <div class="admin-card" style="padding: 20px;">
        <div style="font-size: 0.75rem; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid #f1f5f9;">Detail Kegiatan</div>
        <table style="width: 100%; font-size: 0.88rem; border-collapse: collapse;">
            <tr><td style="padding: 6px 0; color: #64748b; width: 40%;">Tempat</td><td style="padding: 6px 0; color: #1e293b; font-weight: 600;"><?php echo e($kegiatan->tempat ?? '-'); ?></td></tr>
            <tr><td style="padding: 6px 0; color: #64748b;">Kuota</td><td style="padding: 6px 0; color: #1e293b; font-weight: 600;"><?php echo e($kegiatan->kuota ?? 'Tanpa Batas'); ?></td></tr>
            <tr><td style="padding: 6px 0; color: #64748b;">Jumlah Peserta</td><td style="padding: 6px 0; font-weight: 700; color: #8C643E;"><?php echo e($pesertaList->where('status', 'Terdaftar')->count()); ?> orang</td></tr>
            <tr><td style="padding: 6px 0; color: #64748b;">Dibuat oleh</td><td style="padding: 6px 0; color: #334155;"><?php echo e($kegiatan->user->nama ?? '-'); ?></td></tr>
        </table>
    </div>
    <div class="admin-card" style="padding: 20px;">
        <div style="font-size: 0.75rem; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid #f1f5f9;">Deskripsi</div>
        <p style="font-size: 0.88rem; color: #475569; line-height: 1.6; margin: 0;"><?php echo e($kegiatan->deskripsi ?? 'Tidak ada deskripsi.'); ?></p>
    </div>
</div>


<div class="admin-card">
    <div style="padding: 16px 20px; border-bottom: 1px solid #f1f5f9;">
        <h3 style="margin: 0; font-size: 0.95rem; font-weight: 600; color: #1e293b;">Daftar Peserta</h3>
    </div>
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">No</th>
                    <th>Nama Jemaat</th>
                    <th style="width: 130px;">Sektor</th>
                    <th style="width: 120px;">Tgl Daftar</th>
                    <th style="width: 120px; text-align: center;">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $pesertaList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $peserta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr>
                        <td style="text-align: center;"><?php echo e($i + 1); ?></td>
                        <td style="font-weight: 600; color: #1e293b;"><?php echo e($peserta->jemaat->nama ?? '-'); ?></td>
                        <td style="font-size: 0.85rem; color: #475569;"><?php echo e($peserta->jemaat->sektor?->nama_wilayah ?? '-'); ?></td>
                        <td style="font-size: 0.85rem; color: #64748b;"><?php echo e(\Carbon\Carbon::parse($peserta->tanggal_daftar)->format('d/m/Y')); ?></td>
                        <td style="text-align: center;">
                            <span class="badge <?php echo e($peserta->status === 'Terdaftar' ? 'green' : 'red'); ?>"><?php echo e($peserta->status); ?></span>
                        </td>
                    </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 40px; color: #94a3b8;">Belum ada peserta terdaftar.</td>
                    </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/admin/kegiatan/show.blade.php ENDPATH**/ ?>