<?php $__env->startSection('title', 'Tambah Kategorial'); ?>
<?php $__env->startSection('content'); ?>
    <div style="margin-bottom:24px;"><a href="<?php echo e(route('admin.kategorial.index')); ?>">&larr; Kembali</a></div>
    <div class="admin-card" style="max-width:550px;">
        <div class="admin-card-header">
            <h3>Form Tambah Kategorial</h3>
        </div>
        <div class="form-body">
            <form action="<?php echo e(route('admin.kategorial.store')); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <div class="form-group">
                    <label>Nama Kategorial <span class="required">*</span></label>
                    <input type="text" name="nama_kategorial" class="form-control" value="<?php echo e(old('nama_kategorial')); ?>"
                        required>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['nama_kategorial'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4"><?php echo e(old('deskripsi')); ?></textarea>
                </div>
                <div class="form-group">
                    <label>Foto</label>
                    <input type="file" name="foto" class="form-control" accept="image/*">
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-admin-primary">Simpan</button>
                    <a href="<?php echo e(route('admin.kategorial.index')); ?>" class="btn-admin-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/admin/kategorial/create.blade.php ENDPATH**/ ?>