<?php $__env->startSection('title', 'Jadwal Kebaktian'); ?>
<?php $__env->startSection('content'); ?>
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <h2 class="page-greeting">Daftar Kebaktian</h2>
        <button type="button" class="btn-admin-primary" id="btnTambahKebaktian">
            <i class="fas fa-plus"></i> Tambah
        </button>
    </div>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Kategorial</th>
                        <th>Tempat</th>
                        <th>Jemaat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $kebaktian; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($kebaktian->firstItem() + $i); ?></td>
                            <td><?php echo e(\Carbon\Carbon::parse($item->tanggal_kebaktian)->format('d M Y H:i')); ?></td>
                            <td><?php echo e($item->kategorial->nama_kategorial ?? '-'); ?></td>
                            <td><?php echo e($item->tempat_kebaktian); ?></td>
                            <td><?php echo e($item->detail->total_jemaat ?? 0); ?></td>
                            <td class="action-cell">
                                <a href="<?php echo e(route('admin.kebaktian.edit', $item)); ?>" class="btn-sm btn-edit"><i
                                        class="fas fa-edit"></i></a>
                                <form action="<?php echo e(route('admin.kebaktian.destroy', $item)); ?>" method="POST"
                                    style="display:inline;">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="button" class="btn-sm btn-delete"
                                        onclick="confirmDelete(this.closest('form'))"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="text-center">Belum ada data.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="pagination-wrapper"><?php echo e($kebaktian->links()); ?></div>
    </div>

    
    <div class="modal-overlay" id="modalTambahKebaktian" role="dialog" aria-modal="true"
        aria-labelledby="modalKebaktianTitle">
        <div class="modal-box" style="max-width:720px;">
            <div class="modal-header">
                <h3 id="modalKebaktianTitle"><i class="fas fa-plus-circle"></i> Tambah Jadwal Kebaktian</h3>
                <button type="button" class="modal-close-btn" id="btnCloseKebaktian" aria-label="Tutup">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form action="<?php echo e(route('admin.kebaktian.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body">

                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Tanggal Kebaktian <span class="required">*</span></label>
                            <input type="datetime-local" name="tanggal_kebaktian" class="form-control"
                                value="<?php echo e(old('tanggal_kebaktian')); ?>">
                            <?php $__errorArgs = ['tanggal_kebaktian'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="form-group">
                            <label>Kategorial <span class="required">*</span></label>
                            <select name="id_kategorial" class="form-control">
                                <option value="">-- Pilih --</option>
                                <?php $__currentLoopData = $kategorial; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($kat->id); ?>" <?php echo e(old('id_kategorial') == $kat->id ? 'selected' : ''); ?>>
                                        <?php echo e($kat->nama_kategorial); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['id_kategorial'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Tempat Kebaktian <span class="required">*</span></label>
                            <input type="text" name="tempat_kebaktian" class="form-control"
                                value="<?php echo e(old('tempat_kebaktian')); ?>" placeholder="cth: Gedung Utama">
                            <?php $__errorArgs = ['tempat_kebaktian'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="form-group">
                            <label>Sektor</label>
                            <input type="text" name="sektor" class="form-control" value="<?php echo e(old('sektor')); ?>"
                                placeholder="cth: Sektor A">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="2"
                            placeholder="Keterangan tambahan (opsional)..."><?php echo e(old('deskripsi')); ?></textarea>
                    </div>

                    
                    <hr style="margin:16px 0; border:0; border-top:1px solid #e2e8f0;">
                    <h4 style="margin-bottom:14px; font-size:0.95rem; color:#334155;">Detail Kehadiran &amp; Persembahan
                    </h4>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Total Jemaat</label>
                            <input type="number" name="total_jemaat" class="form-control"
                                value="<?php echo e(old('total_jemaat', 0)); ?>" min="0">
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
                            <input type="number" name="jumlah_wanita" class="form-control"
                                value="<?php echo e(old('jumlah_wanita', 0)); ?>" min="0">
                        </div>
                        <div class="form-group">
                            <label>Jumlah Anak</label>
                            <input type="number" name="jumlah_anak" class="form-control" value="<?php echo e(old('jumlah_anak', 0)); ?>"
                                min="0">
                        </div>
                    </div>
                    <div class="form-group" style="max-width:50%;">
                        <label>Persembahan (Rp)</label>
                        <input type="number" name="persembahan" class="form-control" value="<?php echo e(old('persembahan', 0)); ?>"
                            min="0">
                    </div>

                    
                    <hr style="margin:16px 0; border:0; border-top:1px solid #e2e8f0;">
                    <h4 style="margin-bottom:14px; font-size:0.95rem; color:#334155;">Petugas Pelayanan</h4>
                    <div id="petugasContainer">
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
                    <button type="button" class="btn-admin-secondary" style="margin-bottom:8px;"
                        onclick="tambahPetugasModal()">
                        <i class="fas fa-plus"></i> Tambah Petugas
                    </button>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-admin-secondary" id="btnCancelKebaktian">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn-admin-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const overlay = document.getElementById('modalTambahKebaktian');
            const btnOpen = document.getElementById('btnTambahKebaktian');
            const btnClose = document.getElementById('btnCloseKebaktian');
            const btnCancel = document.getElementById('btnCancelKebaktian');

            function openModal() { overlay.classList.add('active'); document.body.style.overflow = 'hidden'; }
            function closeModal() { overlay.classList.remove('active'); document.body.style.overflow = ''; }

            btnOpen.addEventListener('click', openModal);
            btnClose.addEventListener('click', closeModal);
            btnCancel.addEventListener('click', closeModal);
            overlay.addEventListener('click', e => { if (e.target === overlay) closeModal(); });
            document.addEventListener('keydown', e => { if (e.key === 'Escape' && overlay.classList.contains('active')) closeModal(); });

                <?php if($errors->any()): ?> openModal(); <?php endif; ?>
            })();

        let petugasIdx = 1;
        function tambahPetugasModal() {
            const container = document.getElementById('petugasContainer');
            const firstSelect = container.querySelector('select');
            const opts = firstSelect ? firstSelect.innerHTML : '';
            const html = `<div class="form-row petugas-row" style="position:relative;">
                    <div class="form-group">
                        <label>PHMJ</label>
                        <select name="petugas[${petugasIdx}][id_phmj]" class="form-control">${opts}</select>
                    </div>
                    <div class="form-group">
                        <label>Pelayanan</label>
                        <input type="text" name="petugas[${petugasIdx}][pelayanan]" class="form-control" placeholder="cth: Pengkhotbah">
                    </div>
                    <button type="button" onclick="this.closest('.petugas-row').remove()"
                        style="align-self:flex-end;margin-bottom:16px;color:#ef4444;background:none;border:none;cursor:pointer;font-size:1.2rem;">
                        <i class="fas fa-times-circle"></i>
                    </button>
                </div>`;
            container.insertAdjacentHTML('beforeend', html);
            petugasIdx++;
        }
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/admin/kebaktian/index.blade.php ENDPATH**/ ?>