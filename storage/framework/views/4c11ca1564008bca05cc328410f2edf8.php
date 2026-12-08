<?php $__env->startSection('title', 'Tambah Kegiatan'); ?>
<?php $__env->startSection('content'); ?>
<div style="margin-bottom: 24px;">
    <div style="margin-bottom: 8px;">
        <a href="<?php echo e(route('admin.kegiatan.index')); ?>" style="color: #8C643E; text-decoration: none; font-size: 0.88rem;">&larr; Kembali</a>
    </div>
    <h2 class="page-greeting" style="margin-bottom: 4px;">Tambah Kegiatan Baru</h2>
    <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Buat kegiatan gereja baru yang dapat diikuti oleh jemaat</p>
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

    <form action="<?php echo e(route('admin.kegiatan.store')); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <div class="form-group" style="margin-bottom: 16px;">
            <label>Nama Kegiatan <span class="required">*</span></label>
            <input type="text" name="nama_kegiatan" class="form-control" value="<?php echo e(old('nama_kegiatan')); ?>" required placeholder="Contoh: Retret Pemuda 2026">
        </div>
        <div class="form-group" style="margin-bottom: 16px;">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3" placeholder="Informasi detail mengenai kegiatan ini..."><?php echo e(old('deskripsi')); ?></textarea>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Tanggal Mulai <span class="required">*</span></label>
                <input type="date" name="tanggal_mulai" class="form-control" value="<?php echo e(old('tanggal_mulai')); ?>" required>
            </div>
            <div class="form-group">
                <label>Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" class="form-control" value="<?php echo e(old('tanggal_selesai')); ?>">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Tempat</label>
                <input type="text" name="tempat" class="form-control" value="<?php echo e(old('tempat')); ?>" placeholder="Lokasi kegiatan...">
            </div>
            <div class="form-group">
                <label>Kuota Peserta</label>
                <input type="number" name="kuota" class="form-control" value="<?php echo e(old('kuota')); ?>" min="1" placeholder="Kosongkan jika tanpa batas">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Status <span class="required">*</span></label>
                <select name="status" class="form-control" required>
                    <option value="Pendaftaran Dibuka" <?php echo e(old('status') == 'Pendaftaran Dibuka' ? 'selected' : ''); ?>>Pendaftaran Dibuka</option>
                    <option value="Ditutup" <?php echo e(old('status') == 'Ditutup' ? 'selected' : ''); ?>>Ditutup</option>
                    <option value="Selesai" <?php echo e(old('status') == 'Selesai' ? 'selected' : ''); ?>>Selesai</option>
                </select>
            </div>
            <div class="form-group">
                <label>Poster</label>
                <input type="file" name="poster" class="form-control" accept="image/*">
            </div>
        </div>
        <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 8px; padding-top: 20px; border-top: 1px solid #f1f5f9;">
            <a href="<?php echo e(route('admin.kegiatan.index')); ?>" style="padding: 10px 20px; border-radius: 8px; border: 1px solid #e2e8f0; color: #64748b; text-decoration: none; font-size: 0.88rem;">Batal</a>
            <button type="submit" class="btn-submit" style="padding: 10px 24px; border-radius: 8px; font-size: 0.88rem;">Simpan Kegiatan</button>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/admin/kegiatan/create.blade.php ENDPATH**/ ?>