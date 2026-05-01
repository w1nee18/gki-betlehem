
<?php $__env->startSection('title', 'Edit Role'); ?>
<?php $__env->startSection('content'); ?>
    <div style="margin-bottom:24px;"><a href="<?php echo e(route('admin.role.index')); ?>">&larr; Kembali</a></div>
    <div class="admin-card" style="max-width:450px;">
        <div class="admin-card-header">
            <h3>Edit: <?php echo e($role->nama_role); ?></h3>
        </div>
        <div class="form-body">
            <form action="<?php echo e(route('admin.role.update', $role)); ?>" method="POST">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <div class="form-group">
                    <label>Nama Role <span class="required">*</span></label>
                    <input type="text" name="nama_role" class="form-control"
                        value="<?php echo e(old('nama_role', $role->nama_role)); ?>" required>
                    <?php $__errorArgs = ['nama_role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-admin-primary">Perbarui</button>
                    <a href="<?php echo e(route('admin.role.index')); ?>" class="btn-admin-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views\admin\role\edit.blade.php ENDPATH**/ ?>