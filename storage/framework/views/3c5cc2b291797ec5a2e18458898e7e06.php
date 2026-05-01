
<?php $__env->startSection('title', 'Tambah Kebaktian'); ?>
<?php $__env->startSection('content'); ?>
    <div style="margin-bottom:24px;"><a href="<?php echo e(route('admin.kebaktian.index')); ?>">&larr; Kembali</a></div>
    <div class="admin-card" style="max-width:700px;">
        <div class="admin-card-header">
            <h3>Form Tambah Kebaktian</h3>
        </div>
        <div class="form-body">
            <form action="<?php echo e(route('admin.kebaktian.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="form-row">
                    <div class="form-group">
                        <label>Tanggal Kebaktian <span class="required">*</span></label>
                        <input type="datetime-local" name="tanggal_kebaktian" class="form-control"
                            value="<?php echo e(old('tanggal_kebaktian')); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Kategorial <span class="required">*</span></label>
                        <select name="id_kategorial" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <?php $__currentLoopData = $kategorial; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($kat->id); ?>" <?php echo e(old('id_kategorial') == $kat->id ? 'selected' : ''); ?>>
                                    <?php echo e($kat->nama_kategorial); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Tempat Kebaktian <span class="required">*</span></label>
                        <input type="text" name="tempat_kebaktian" class="form-control"
                            value="<?php echo e(old('tempat_kebaktian')); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Sektor</label>
                        <input type="text" name="sektor" class="form-control" value="<?php echo e(old('sektor')); ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"><?php echo e(old('deskripsi')); ?></textarea>
                </div>

                <hr style="margin:24px 0; border:0; border-top:1px solid #e2e8f0;">
                <h4 style="margin-bottom:16px;">Detail Kehadiran & Persembahan</h4>
                <div class="form-row">
                    <div class="form-group"><label>Total Jemaat</label><input type="number" name="total_jemaat"
                            class="form-control" value="<?php echo e(old('total_jemaat', 0)); ?>" min="0"></div>
                    <div class="form-group"><label>Jumlah Pria</label><input type="number" name="jumlah_pria"
                            class="form-control" value="<?php echo e(old('jumlah_pria', 0)); ?>" min="0"></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label>Jumlah Wanita</label><input type="number" name="jumlah_wanita"
                            class="form-control" value="<?php echo e(old('jumlah_wanita', 0)); ?>" min="0"></div>
                    <div class="form-group"><label>Jumlah Anak</label><input type="number" name="jumlah_anak"
                            class="form-control" value="<?php echo e(old('jumlah_anak', 0)); ?>" min="0"></div>
                </div>
                <div class="form-group" style="max-width:300px;">
                    <label>Persembahan (Rp)</label>
                    <input type="number" name="persembahan" class="form-control" value="<?php echo e(old('persembahan', 0)); ?>"
                        min="0">
                </div>

                <hr style="margin:24px 0; border:0; border-top:1px solid #e2e8f0;">
                <h4 style="margin-bottom:16px;">Petugas Pelayanan</h4>
                <div id="petugas-container">
                    <div class="form-row petugas-row">
                        <div class="form-group">
                            <label>PHMJ</label>
                            <select name="petugas[0][id_phmj]" class="form-control">
                                <option value="">-- Pilih --</option>
                                <?php $__currentLoopData = $phmjList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($p->id); ?>"><?php echo e($p->nama); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Pelayanan</label>
                            <input type="text" name="petugas[0][pelayanan]" class="form-control"
                                placeholder="cth: Pengkhotbah">
                        </div>
                    </div>
                </div>
                <button type="button" class="btn-admin-secondary" style="margin-bottom:20px;" onclick="tambahPetugas()"><i
                        class="fas fa-plus"></i> Tambah Petugas</button>

                <div class="form-actions">
                    <button type="submit" class="btn-admin-primary">Simpan</button>
                    <a href="<?php echo e(route('admin.kebaktian.index')); ?>" class="btn-admin-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        let petugasIndex = 1;
        function tambahPetugas() {
            const container = document.getElementById('petugas-container');
            const firstSelect = container.querySelector('select');
            const options = firstSelect ? firstSelect.innerHTML : '';
            const html = `<div class="form-row petugas-row">
                    <div class="form-group">
                        <label>PHMJ</label>
                        <select name="petugas[${petugasIndex}][id_phmj]" class="form-control">${options}</select>
                    </div>
                    <div class="form-group">
                        <label>Pelayanan</label>
                        <input type="text" name="petugas[${petugasIndex}][pelayanan]" class="form-control">
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" style="align-self:flex-end;margin-bottom:16px;color:#ef4444;background:none;border:none;cursor:pointer;font-size:1.2rem;"><i class="fas fa-times-circle"></i></button>
                </div>`;
            container.insertAdjacentHTML('beforeend', html);
            petugasIndex++;
        }
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views\admin\kebaktian\create.blade.php ENDPATH**/ ?>