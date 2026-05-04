<?php $__env->startSection('title', 'Data PHMJ'); ?>
<?php $__env->startSection('content'); ?>
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <h2 class="page-greeting">Daftar PHMJ</h2>
        <div style="display:flex;gap:10px;">
            <a href="<?php echo e(route('admin.phmj-jabatan.index')); ?>" class="btn-admin-secondary">
                <i class="fas fa-briefcase"></i> Kelola Jabatan
            </a>
            <button type="button" class="btn-admin-primary" id="btnTambahPhmj">
                <i class="fas fa-plus"></i> Tambah PHMJ
            </button>
        </div>
    </div>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Periode</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $phmj; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($phmj->firstItem() + $i); ?></td>
                            <td><?php echo e($item->nama); ?></td>
                            <td><?php echo e($item->jabatan->nama_jabatan ?? '-'); ?></td>
                            <td><?php echo e(\Carbon\Carbon::parse($item->periode_mulai)->format('Y')); ?> -
                                <?php echo e($item->periode_selesai ? \Carbon\Carbon::parse($item->periode_selesai)->format('Y') : 'Sekarang'); ?>

                            </td>
                            <td><span class="badge <?php echo e($item->status == 'Aktif' ? 'green' : 'yellow'); ?>"><?php echo e($item->status); ?></span>
                            </td>
                            <td class="action-cell">
                                <a href="<?php echo e(route('admin.phmj.edit', $item)); ?>" class="btn-sm btn-edit"><i
                                        class="fas fa-edit"></i></a>
                                <form action="<?php echo e(route('admin.phmj.destroy', $item)); ?>" method="POST" style="display:inline;">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="button" class="btn-sm btn-delete" onclick="confirmDelete(this.closest('form'))"><i class="fas fa-trash"></i></button>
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
        <div class="pagination-wrapper"><?php echo e($phmj->links()); ?></div>
    </div>

    
    <div class="modal-overlay" id="modalTambahPhmj" role="dialog" aria-modal="true" aria-labelledby="modalPhmjTitle">
        <div class="modal-box">
            <div class="modal-header">
                <h3 id="modalPhmjTitle"><i class="fas fa-plus-circle"></i> Tambah Data PHMJ</h3>
                <button type="button" class="modal-close-btn" id="btnClosePhmj" aria-label="Tutup">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form action="<?php echo e(route('admin.phmj.store')); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama <span class="required">*</span></label>
                        <input type="text" name="nama" class="form-control" value="<?php echo e(old('nama')); ?>"
                            placeholder="Nama lengkap...">
                        <?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Jabatan <span class="required">*</span></label>
                            <select name="id_phmj_jabatan" class="form-control">
                                <option value="">-- Pilih --</option>
                                <?php $__currentLoopData = $jabatan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jbt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($jbt->id); ?>" <?php echo e(old('id_phmj_jabatan') == $jbt->id ? 'selected' : ''); ?>>
                                        <?php echo e($jbt->nama_jabatan); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['id_phmj_jabatan'];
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
                            <select name="status" class="form-control">
                                <option value="Aktif" <?php echo e(old('status', 'Aktif') == 'Aktif' ? 'selected' : ''); ?>>Aktif</option>
                                <option value="Nonaktif" <?php echo e(old('status') == 'Nonaktif' ? 'selected' : ''); ?>>Nonaktif</option>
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
                    <div class="form-row">
                        <div class="form-group">
                            <label>Periode Mulai <span class="required">*</span></label>
                            <input type="date" name="periode_mulai" class="form-control" value="<?php echo e(old('periode_mulai')); ?>">
                            <?php $__errorArgs = ['periode_mulai'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="form-group">
                            <label>Periode Selesai</label>
                            <input type="date" name="periode_selesai" class="form-control" value="<?php echo e(old('periode_selesai')); ?>">
                            <?php $__errorArgs = ['periode_selesai'];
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
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3"
                            placeholder="Deskripsi (opsional)..."><?php echo e(old('deskripsi')); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Foto</label>
                        <input type="file" name="foto" class="form-control" accept="image/*">
                        <small style="color:#64748b;">Format: JPG, PNG. Maks 2MB.</small>
                        <?php $__errorArgs = ['foto'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-admin-secondary" id="btnCancelPhmj">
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
            const overlay   = document.getElementById('modalTambahPhmj');
            const btnOpen   = document.getElementById('btnTambahPhmj');
            const btnClose  = document.getElementById('btnClosePhmj');
            const btnCancel = document.getElementById('btnCancelPhmj');

            function openModal()  { overlay.classList.add('active');    document.body.style.overflow = 'hidden'; }
            function closeModal() { overlay.classList.remove('active'); document.body.style.overflow = ''; }

            btnOpen.addEventListener('click', openModal);
            btnClose.addEventListener('click', closeModal);
            btnCancel.addEventListener('click', closeModal);
            overlay.addEventListener('click', e => { if (e.target === overlay) closeModal(); });
            document.addEventListener('keydown', e => { if (e.key === 'Escape' && overlay.classList.contains('active')) closeModal(); });

            <?php if($errors->any()): ?> openModal(); <?php endif; ?>
        })();
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/admin/phmj/index.blade.php ENDPATH**/ ?>