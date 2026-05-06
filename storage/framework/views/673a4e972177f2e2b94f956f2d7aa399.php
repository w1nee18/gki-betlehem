
<?php $__env->startSection('title', 'Edit Jabatan'); ?>
<?php $__env->startSection('content'); ?>
    <div style="margin-bottom:24px;"><a href="<?php echo e(route('admin.phmj-jabatan.index')); ?>">&larr; Kembali</a></div>
    <div class="admin-card" style="max-width:500px;">
        <div class="admin-card-header">
            <h3>Edit: <?php echo e($jabatan->nama_jabatan); ?></h3>
        </div>
        <div class="form-body">
            <form action="<?php echo e(route('admin.phmj-jabatan.update', $jabatan)); ?>" method="POST">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <div class="form-group">
                    <label>Nama Jabatan <span class="required">*</span></label>
                    <input type="text" name="nama_jabatan" class="form-control"
                        value="<?php echo e(old('nama_jabatan', $jabatan->nama_jabatan)); ?>" required>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control"
                        rows="3"><?php echo e(old('deskripsi', $jabatan->deskripsi)); ?></textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-admin-primary">Perbarui</button>
                    <a href="<?php echo e(route('admin.phmj-jabatan.index')); ?>" class="btn-admin-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/admin/phmj-jabatan/edit.blade.php ENDPATH**/ ?>