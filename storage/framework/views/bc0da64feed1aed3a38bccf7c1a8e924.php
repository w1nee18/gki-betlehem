<div class="form-body">
    
    <div class="form-row">
        <div class="form-group">
            <label>Tanggal Kebaktian <span class="required">*</span></label>
            <input type="datetime-local" name="tanggal_kebaktian" class="form-control"
                value="<?php echo e(old('tanggal_kebaktian', isset($kebaktian) ? \Carbon\Carbon::parse($kebaktian->tanggal_kebaktian)->format('Y-m-d\TH:i') : '')); ?>" required>
        </div>

        <div class="form-group">
            <label>Kategorial <span class="required">*</span></label>
            <select name="id_kategorial" class="form-control" required>
                <option value="">-- Pilih Kategorial --</option>
                <?php $__currentLoopData = $kategorial; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($kat->id); ?>" <?php echo e(old('id_kategorial', $kebaktian->id_kategorial ?? '') == $kat->id ? 'selected' : ''); ?>>
                        <?php echo e($kat->nama_kategorial); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Tempat Kebaktian <span class="required">*</span></label>
            <input type="text" name="tempat_kebaktian" class="form-control"
                value="<?php echo e(old('tempat_kebaktian', $kebaktian->tempat_kebaktian ?? '')); ?>" placeholder="Contoh: Gedung Gereja" required>
        </div>

        <div class="form-group">
            <label>Sektor</label>
            <input type="text" name="sektor" class="form-control" value="<?php echo e(old('sektor', $kebaktian->sektor ?? '')); ?>" placeholder="Contoh: Sektor 1">
        </div>
    </div>

    <div class="form-group">
        <label>Deskripsi / Tema</label>
        <textarea name="deskripsi" class="form-control" rows="2" placeholder="Masukkan deskripsi atau tema kebaktian..."><?php echo e(old('deskripsi', $kebaktian->deskripsi ?? '')); ?></textarea>
    </div>

    
    <hr style="margin:24px 0; border:0; border-top:1px solid #e2e8f0;">
    <h4 style="margin-bottom:16px; font-size:1rem; color:#334155;"><i class="fas fa-users"></i> Detail Kehadiran & Persembahan</h4>
    
    <?php $detail = $kebaktian->detail ?? null; ?>
    <div class="form-row">
        <div class="form-group">
            <label>Jumlah Pria</label>
            <input type="number" name="jumlah_pria" class="form-control" value="<?php echo e(old('jumlah_pria', $detail->jumlah_pria ?? 0)); ?>" min="0">
        </div>
        <div class="form-group">
            <label>Jumlah Wanita</label>
            <input type="number" name="jumlah_wanita" class="form-control" value="<?php echo e(old('jumlah_wanita', $detail->jumlah_wanita ?? 0)); ?>" min="0">
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Jumlah Anak</label>
            <input type="number" name="jumlah_anak" class="form-control" value="<?php echo e(old('jumlah_anak', $detail->jumlah_anak ?? 0)); ?>" min="0">
        </div>
        <div class="form-group">
            <label>Persembahan</label>
            <div style="display:flex; align-items:center;">
                <span style="background:#f1f5f9; padding:8px 12px; border:1px solid #cbd5e1; border-right:none; border-radius:6px 0 0 6px; color:#64748b;">Rp</span>
                <input type="text" name="persembahan" class="form-control mask-money" style="border-radius:0 6px 6px 0;" 
                    value="<?php echo e(number_format(old('persembahan', $detail->persembahan ?? 0), 0, ',', '.')); ?>" placeholder="0">
            </div>
        </div>
    </div>

    
    <hr style="margin:24px 0; border:0; border-top:1px solid #e2e8f0;">
    <h4 style="margin-bottom:16px; font-size:1rem; color:#334155;"><i class="fas fa-user-shield"></i> Petugas Pelayanan</h4>
    
    <div id="petugas-container">
        <?php 
            $petugasItems = isset($kebaktian) && $kebaktian->petugasKebaktian->count() > 0 
                ? $kebaktian->petugasKebaktian 
                : [null]; 
        ?>

        <?php $__currentLoopData = $petugasItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $pt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="petugas-row" style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:16px; margin-bottom:16px; position:relative;">
                <div class="form-row">
                    <div class="form-group">
                        <label>PHMJ (Jika Ada)</label>
                        <select name="petugas[<?php echo e($index); ?>][id_phmj]" class="form-control phmj-select">
                            <option value="">-- Bukan PHMJ --</option>
                            <?php $__currentLoopData = $phmjList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($p->id); ?>" <?php echo e((isset($pt) && $pt->id_phmj == $p->id) ? 'selected' : ''); ?>><?php echo e($p->nama); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Atau Nama Petugas Manual</label>
                        <input type="text" name="petugas[<?php echo e($index); ?>][nama_petugas]" class="form-control nama-manual" 
                            value="<?php echo e(isset($pt) ? $pt->nama_petugas : ''); ?>" placeholder="Contoh: Pdt. John Doe" <?php echo e((isset($pt) && $pt->id_phmj) ? 'disabled' : ''); ?>>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Pelayanan <span class="required">*</span></label>
                        <input type="text" name="petugas[<?php echo e($index); ?>][pelayanan]" class="form-control pelayanan-input" 
                            value="<?php echo e(isset($pt) ? $pt->pelayanan : ''); ?>" placeholder="Contoh: Firman / Liturgi" required <?php echo e((isset($pt) && $pt->id_phmj) ? 'readonly' : ''); ?>>
                    </div>
                    <?php if($index > 0): ?>
                        <button type="button" class="btn-remove" style="align-self:flex-end; margin-bottom:16px; color:#ef4444; background:none; border:none; cursor:pointer; font-size:1.2rem;">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <button type="button" class="btn-admin-secondary" id="btn-add-petugas" style="margin-bottom:24px;">
        <i class="fas fa-plus"></i> Tambah Petugas
    </button>
</div>
<?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/admin/kebaktian/partials/_form.blade.php ENDPATH**/ ?>