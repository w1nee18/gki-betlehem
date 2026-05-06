

<?php $__env->startSection('title', 'Tambah Kebaktian'); ?>

<?php $__env->startSection('content'); ?>

    <div style="margin-bottom:24px;">
        <a href="<?php echo e(route('admin.kebaktian.index')); ?>">&larr; Kembali</a>
    </div>

    <div class="admin-card" style="max-width:700px;">
        <div class="admin-card-header">
            <h3>Form Tambah Kebaktian</h3>
        </div>

        ```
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

                
                <hr class="my-4">
                <h4 class="mb-3">Detail Kehadiran & Persembahan</h4>

                <div class="form-row">
                    <div class="form-group">
                        <label>Total Jemaat</label>
                        <input type="number" name="total_jemaat" class="form-control" value="<?php echo e(old('total_jemaat', 0)); ?>"
                            min="0">
                    </div>

                    <div class="form-group">
                        <label>Jumlah Pria</label>
                        <input type="number" name="jumlah_pria" class="form-control" value="<?php echo e(old('jumlah_pria', 0)); ?>"
                            min="0">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Jumlah Wanita</label>
                        <input type="number" name="jumlah_wanita" class="form-control" value="<?php echo e(old('jumlah_wanita', 0)); ?>"
                            min="0">
                    </div>

                    <div class="form-group">
                        <label>Jumlah Anak</label>
                        <input type="number" name="jumlah_anak" class="form-control" value="<?php echo e(old('jumlah_anak', 0)); ?>"
                            min="0">
                    </div>
                </div>

                <div class="form-group" style="max-width:300px;">
                    <label>Persembahan (Rp)</label>
                    <input type="number" name="persembahan" class="form-control" value="<?php echo e(old('persembahan', 0)); ?>"
                        min="0">
                </div>

                
                <hr class="my-4">
                <h4 class="mb-3">Petugas Pelayanan</h4>

                <div id="petugas-container">
                    <?php echo $__env->make('admin.kebaktian.partials.petugas-row', ['index' => 0], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>

                <button type="button" class="btn-admin-secondary mb-3" id="btn-add-petugas">
                    <i class="fas fa-plus"></i> Tambah Petugas
                </button>

                
                <div class="form-actions">
                    <button type="submit" class="btn-admin-primary">Simpan</button>
                    <a href="<?php echo e(route('admin.kebaktian.index')); ?>" class="btn-admin-secondary">Batal</a>
                </div>

            </form>
        </div>
        ```

    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>

    <script>
        class PetugasManager {
            constructor() {
                this.index = 1;
                this.container = document.getElementById('petugas-container');
                this.addButton = document.getElementById('btn-add-petugas');

                this.init();
            }

            init() {
                this.bindEvents();
                this.applyLogic();
            }

            bindEvents() {
                this.addButton.addEventListener('click', () => this.addRow());
            }

            addRow() {
                const template = this.getTemplate();
                this.container.insertAdjacentHTML('beforeend', template);
                this.index++;
                this.applyLogic();
            }

            getTemplate() {
                const options = this.container.querySelector('.phmj-select').innerHTML;

                return `
            <div class="form-row petugas-row">
                <div class="form-group">
                    <label>PHMJ</label>
                    <select name="petugas[${this.index}][id_phmj]" class="form-control phmj-select">
                        ${options}
                    </select>
                </div>

                <div class="form-group">
                    <label>Pelayanan</label>
                    <input type="text" name="petugas[${this.index}][pelayanan]"
                        class="form-control pelayanan-input">
                </div>

                <input type="hidden" name="petugas[${this.index}][auto_firman]"
                    class="auto-firman" value="0">

                <button type="button" class="btn-remove">
                    ✖
                </button>
            </div>`;
            }

            applyLogic() {
                document.querySelectorAll('.petugas-row').forEach(row => {

                    const phmj = row.querySelector('.phmj-select');
                    const pelayanan = row.querySelector('.pelayanan-input');
                    const auto = row.querySelector('.auto-firman');
                    const removeBtn = row.querySelector('.btn-remove');

                    if (removeBtn) {
                        removeBtn.onclick = () => row.remove();
                    }

                    phmj?.addEventListener('change', () => {
                        if (phmj.value) {
                            pelayanan.value = 'Firman';
                            pelayanan.readOnly = true;
                            auto.value = 1;
                        } else {
                            pelayanan.readOnly = false;
                            auto.value = 0;
                        }
                    });

                    pelayanan?.addEventListener('input', () => {
                        if (!phmj.value) {
                            auto.value = 0;
                        }
                    });

                });
            }
        }

        document.addEventListener('DOMContentLoaded', () => new PetugasManager());
    </script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/admin/kebaktian/create.blade.php ENDPATH**/ ?>