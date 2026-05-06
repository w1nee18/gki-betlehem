
<?php $__env->startSection('title', 'Edit Kategorial'); ?>
<?php $__env->startSection('content'); ?>
    <div style="margin-bottom:24px;"><a href="<?php echo e(route('admin.kategorial.index')); ?>">&larr; Kembali</a></div>
    <div class="admin-card" style="max-width:550px;">
        <div class="admin-card-header">
            <h3>Edit: <?php echo e($kategorial->nama_kategorial); ?></h3>
        </div>
        <div class="form-body">
            <form action="<?php echo e(route('admin.kategorial.update', $kategorial)); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <div class="form-group">
                    <label>Nama Kategorial <span class="required">*</span></label>
                    <input type="text" name="nama_kategorial" class="form-control"
                        value="<?php echo e(old('nama_kategorial', $kategorial->nama_kategorial)); ?>" required>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control"
                        rows="4"><?php echo e(old('deskripsi', $kategorial->deskripsi)); ?></textarea>
                </div>
                <div class="form-group">
                    <label>Foto</label>
                    <input type="file" name="foto" class="form-control" accept="image/*">
                    <?php if($kategorial->foto): ?> <small>File saat ini: <?php echo e(basename($kategorial->foto)); ?></small> <?php endif; ?>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-admin-primary">Perbarui</button>
                    <a href="<?php echo e(route('admin.kategorial.index')); ?>" class="btn-admin-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/admin/kategorial/edit.blade.php ENDPATH**/ ?>