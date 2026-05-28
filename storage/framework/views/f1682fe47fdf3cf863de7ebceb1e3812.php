<?php
    $idx = $idx ?? 0;
    $pt = $pt ?? null;
    $showRemoveButton = $showRemoveButton ?? false;
?>

<div class="petugas-row" style="border-bottom:1px solid #e2e8f0; padding-bottom:16px; margin-bottom:16px; position:relative; padding-right:40px;">
    <div class="form-row">
        <div class="form-group">
            <label>PHMJ</label>
            <select name="petugas[<?php echo e($idx); ?>][id_phmj]" class="form-control">
                <option value="">-- Pilih PHMJ --</option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $phmjList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <option value="<?php echo e($p->id); ?>" <?php echo e(($pt && $pt->id_phmj == $p->id) ? 'selected' : ''); ?>>
                        <?php echo e($p->nama); ?>

                    </option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Pelayanan</label>
            <input type="text" name="petugas[<?php echo e($idx); ?>][pelayanan_phmj]" class="form-control"
                value="<?php echo e($pt && $pt->id_phmj ? $pt->pelayanan : ''); ?>" placeholder="cth: Liturgi">
        </div>
    </div>
    <div class="form-row">
        <div class="form-group">
            <label>Atau Nama Petugas (Non-PHMJ)</label>
            <input type="text" name="petugas[<?php echo e($idx); ?>][nama_petugas]" class="form-control"
                value="<?php echo e($pt ? old('petugas.' . $idx . '.nama_petugas', $pt->nama_petugas) : ''); ?>"
                placeholder="cth: Pdt. John Doe">
        </div>
        <div class="form-group">
            <label>Pelayanan</label>
            <input type="text" name="petugas[<?php echo e($idx); ?>][pelayanan_nama]" class="form-control"
                value="<?php echo e($pt && !$pt->id_phmj ? $pt->pelayanan : ''); ?>" placeholder="cth: Firman">
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showRemoveButton): ?>
            <button type="button" onclick="this.closest('.petugas-row').remove()"
                class="btn-remove-petugas"
                style="position:absolute; right:0; bottom:22px; margin:0; color:#ef4444; background:none; border:none; cursor:pointer; font-size:1.2rem;">
                <i class="fas fa-times-circle"></i>
            </button>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/admin/kebaktian/partials/petugas-row.blade.php ENDPATH**/ ?>