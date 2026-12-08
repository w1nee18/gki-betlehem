<?php
    $idx = $idx ?? 0;
    $pt = $pt ?? null;
    $showRemoveButton = $showRemoveButton ?? false;
    $initialPhmjName = ($pt && $pt->id_phmj && $pt->phmj) ? $pt->phmj->nama : '';
    $initialPhmjId = ($pt && $pt->id_phmj) ? $pt->id_phmj : '';
?>

<div class="petugas-row" style="border-bottom:1px solid #e2e8f0; padding-bottom:16px; margin-bottom:16px; position:relative; padding-right:40px;">
    <div class="form-row">
        <div class="form-group">
            <label>PHMJ</label>
            <div class="gki-autocomplete" data-type="phmj">
                <div class="gki-autocomplete-wrap">
                    <i class="fas fa-search gki-autocomplete-icon"></i>
                    <input type="text" 
                           class="form-control gki-autocomplete-input" 
                           placeholder="Ketik nama majelis / PHMJ..." 
                           autocomplete="off"
                           value="<?php echo e($initialPhmjName); ?>">
                    <button type="button" class="gki-autocomplete-clear" title="Hapus"><i class="fas fa-times"></i></button>
                </div>
                <input type="hidden" name="petugas[<?php echo e($idx); ?>][id_phmj]" class="gki-autocomplete-hidden-id" value="<?php echo e($initialPhmjId); ?>">
                <div class="gki-autocomplete-dropdown"></div>
            </div>
        </div>
        <div class="form-group">
            <label>Pelayanan (PHMJ)</label>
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
            <label>Pelayanan (Non-PHMJ)</label>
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
<?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/admin/kebaktian/partials/petugas-row.blade.php ENDPATH**/ ?>