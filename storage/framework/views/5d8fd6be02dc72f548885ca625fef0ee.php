<?php $__env->startSection('title', 'Edit Konten'); ?>
<?php $__env->startSection('content'); ?>
    <div style="margin-bottom:24px;">
        <a href="<?php echo e(route('admin.konten.index', ['jenis' => $konten->jenis_konten])); ?>">&larr; Kembali ke <?php echo e($konten->jenis_konten); ?></a>
    </div>
    <div class="admin-card" style="max-width:650px;">
        <div class="admin-card-header">
            <h3>Edit: <?php echo e($konten->judul_konten); ?></h3>
        </div>
        <div class="form-body">
            <form action="<?php echo e(route('admin.konten.update', $konten)); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <div class="form-row">
                    <div class="form-group">
                        <label>Jenis Konten <span class="required">*</span></label>
                        <select name="jenis_konten" class="form-control" required>
                            <?php $__currentLoopData = $jenisKonten; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jenis): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($jenis); ?>" <?php echo e(old('jenis_konten', $konten->jenis_konten) == $jenis ? 'selected' : ''); ?>>
                                    <?php echo e($jenis); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['jenis_konten'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="form-group">
                        <label>Status <span class="required">*</span></label>
                        <select name="status" class="form-control" required>
                            <option value="draft" <?php echo e(old('status', $konten->status) == 'draft' ? 'selected' : ''); ?>>Draft</option>
                            <option value="publish" <?php echo e(old('status', $konten->status) == 'publish' ? 'selected' : ''); ?>>Publish</option>
                        </select>
                        <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
                <div class="form-group">
                    <label>Judul Konten <span class="required">*</span></label>
                    <input type="text" name="judul_konten" class="form-control"
                        value="<?php echo e(old('judul_konten', $konten->judul_konten)); ?>" required>
                    <?php $__errorArgs = ['judul_konten'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control"
                        rows="5"><?php echo e(old('deskripsi', $konten->deskripsi)); ?></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Tanggal <span class="required">*</span></label>
                        <input type="datetime-local" name="tanggal_konten" class="form-control"
                            value="<?php echo e(old('tanggal_konten', $konten->tanggal_konten ? \Carbon\Carbon::parse($konten->tanggal_konten)->format('Y-m-d\TH:i') : '')); ?>"
                            required>
                        <?php $__errorArgs = ['tanggal_konten'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="form-group">
                        <label>Dokumen / File Baru</label>
                        <input type="file" name="dokumen" class="form-control">
                        <?php if($konten->dokumen): ?>
                            <small style="color:#64748b;margin-top:4px;display:block;">
                                <i class="fas fa-paperclip"></i>
                                File saat ini: <strong><?php echo e(basename($konten->dokumen)); ?></strong>
                            </small>
                        <?php endif; ?>
                        <?php $__errorArgs = ['dokumen'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-admin-primary"><i class="fas fa-save"></i> Perbarui</button>
                    <a href="<?php echo e(route('admin.konten.index', ['jenis' => $konten->jenis_konten])); ?>" class="btn-admin-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/admin/konten/edit.blade.php ENDPATH**/ ?>