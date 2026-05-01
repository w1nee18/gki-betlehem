
<?php $__env->startSection('title', 'Edit PHMJ'); ?>
<?php $__env->startSection('content'); ?>
    <div style="margin-bottom:24px;"><a href="<?php echo e(route('admin.phmj.index')); ?>">&larr; Kembali</a></div>
    <div class="admin-card" style="max-width:600px;">
        <div class="admin-card-header">
            <h3>Edit: <?php echo e($phmj->nama); ?></h3>
        </div>
        <div class="form-body">
            <form action="<?php echo e(route('admin.phmj.update', $phmj)); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <div class="form-group">
                    <label>Nama <span class="required">*</span></label>
                    <input type="text" name="nama" class="form-control" value="<?php echo e(old('nama', $phmj->nama)); ?>" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Jabatan <span class="required">*</span></label>
                        <select name="id_phmj_jabatan" class="form-control" required>
                            <?php $__currentLoopData = $jabatan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jbt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($jbt->id); ?>" <?php echo e(old('id_phmj_jabatan', $phmj->id_phmj_jabatan) == $jbt->id ? 'selected' : ''); ?>>
                                    <?php echo e($jbt->nama_jabatan); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Status <span class="required">*</span></label>
                        <select name="status" class="form-control" required>
                            <option value="Aktif" <?php echo e(old('status', $phmj->status) == 'Aktif' ? 'selected' : ''); ?>>Aktif</option>
                            <option value="Nonaktif" <?php echo e(old('status', $phmj->status) == 'Nonaktif' ? 'selected' : ''); ?>>Nonaktif
                            </option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Periode Mulai <span class="required">*</span></label>
                        <input type="date" name="periode_mulai" class="form-control"
                            value="<?php echo e(old('periode_mulai', $phmj->periode_mulai ? $phmj->periode_mulai->format('Y-m-d') : '')); ?>"
                            required>
                    </div>
                    <div class="form-group">
                        <label>Periode Selesai</label>
                        <input type="date" name="periode_selesai" class="form-control"
                            value="<?php echo e(old('periode_selesai', $phmj->periode_selesai ? $phmj->periode_selesai->format('Y-m-d') : '')); ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control"
                        rows="3"><?php echo e(old('deskripsi', $phmj->deskripsi)); ?></textarea>
                </div>
                <div class="form-group">
                    <label>Foto</label>
                    <input type="file" name="foto" class="form-control" accept="image/*">
                    <?php if($phmj->foto): ?> <small>File saat ini: <?php echo e(basename($phmj->foto)); ?></small> <?php endif; ?>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-admin-primary">Perbarui</button>
                    <a href="<?php echo e(route('admin.phmj.index')); ?>" class="btn-admin-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views\admin\phmj\edit.blade.php ENDPATH**/ ?>