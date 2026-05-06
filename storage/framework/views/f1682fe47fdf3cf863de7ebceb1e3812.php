<div class="form-row petugas-row">
    <div class="form-group">
        <label>PHMJ</label>
        <select name="petugas[<?php echo e($index); ?>][id_phmj]" class="form-control phmj-select">
            <option value="">-- Pilih --</option>
            <?php $__currentLoopData = $phmjList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($p->id); ?>"><?php echo e($p->nama); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>

    <div class="form-group">
        <label>Pelayanan</label>
        <input type="text" name="petugas[<?php echo e($index); ?>][pelayanan]" class="form-control pelayanan-input">
    </div>

    <input type="hidden" name="petugas[<?php echo e($index); ?>][auto_firman]" class="auto-firman" value="0">
</div><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/admin/kebaktian/partials/petugas-row.blade.php ENDPATH**/ ?>