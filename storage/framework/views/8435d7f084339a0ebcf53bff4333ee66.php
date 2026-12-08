<?php $__env->startSection('title', 'Edit Kegiatan'); ?>
<?php $__env->startSection('content'); ?>
<div style="margin-bottom: 24px;">
    <div style="margin-bottom: 8px;">
        <a href="<?php echo e(route('admin.kegiatan.index')); ?>" style="color: #8C643E; text-decoration: none; font-size: 0.88rem;">&larr; Kembali</a>
    </div>
    <h2 class="page-greeting" style="margin-bottom: 4px;">Edit Kegiatan</h2>
</div>

<div class="admin-card" style="max-width: 760px; padding: 28px;">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
        <div style="margin-bottom: 20px; background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; padding: 12px 16px; border-radius: 8px; font-size: 0.88rem;">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin: 6px 0 0 0; padding-left: 20px;">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?> <li><?php echo e($error); ?></li> <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </ul>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <form action="<?php echo e(route('admin.kegiatan.update', $kegiatan)); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
        <div class="form-group" style="margin-bottom: 16px;">
            <label>Nama Kegiatan <span class="required">*</span></label>
            <input type="text" name="nama_kegiatan" class="form-control" value="<?php echo e(old('nama_kegiatan', $kegiatan->nama_kegiatan)); ?>" required>
        </div>
        <div class="form-group" style="margin-bottom: 16px;">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3"><?php echo e(old('deskripsi', $kegiatan->deskripsi)); ?></textarea>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Tanggal Mulai <span class="required">*</span></label>
                <input type="date" name="tanggal_mulai" class="form-control" value="<?php echo e(old('tanggal_mulai', $kegiatan->tanggal_mulai->format('Y-m-d'))); ?>" required>
            </div>
            <div class="form-group">
                <label>Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" class="form-control" value="<?php echo e(old('tanggal_selesai', $kegiatan->tanggal_selesai?->format('Y-m-d'))); ?>">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Tempat</label>
                <input type="text" name="tempat" class="form-control" value="<?php echo e(old('tempat', $kegiatan->tempat)); ?>">
            </div>
            <div class="form-group">
                <label>Kuota Peserta</label>
                <input type="number" name="kuota" class="form-control" value="<?php echo e(old('kuota', $kegiatan->kuota)); ?>" min="1">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Status <span class="required">*</span></label>
                <select name="status" class="form-control" required>
                    <option value="Pendaftaran Dibuka" <?php echo e(old('status', $kegiatan->status) == 'Pendaftaran Dibuka' ? 'selected' : ''); ?>>Pendaftaran Dibuka</option>
                    <option value="Ditutup" <?php echo e(old('status', $kegiatan->status) == 'Ditutup' ? 'selected' : ''); ?>>Ditutup</option>
                    <option value="Selesai" <?php echo e(old('status', $kegiatan->status) == 'Selesai' ? 'selected' : ''); ?>>Selesai</option>
                </select>
            </div>
            <div class="form-group">
                <label>Poster <?php echo e($kegiatan->poster ? '(sudah ada)' : ''); ?></label>
                <input type="file" name="poster" class="form-control" accept="image/*">
            </div>
        </div>
        <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 8px; padding-top: 20px; border-top: 1px solid #f1f5f9;">
            <a href="<?php echo e(route('admin.kegiatan.index')); ?>" style="padding: 10px 20px; border-radius: 8px; border: 1px solid #e2e8f0; color: #64748b; text-decoration: none; font-size: 0.88rem;">Batal</a>
            <button type="submit" class="btn-submit" style="padding: 10px 24px; border-radius: 8px; font-size: 0.88rem;">Perbarui</button>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/admin/kegiatan/edit.blade.php ENDPATH**/ ?>