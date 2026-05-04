<?php $__env->startSection('title', 'Data Kategorial'); ?>
<?php $__env->startSection('content'); ?>
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <h2 class="page-greeting">Daftar Kategorial</h2>
        <button type="button" class="btn-admin-primary" id="btnTambahKategorial">
            <i class="fas fa-plus"></i> Tambah
        </button>
    </div>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategorial</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $kategorial; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($kategorial->firstItem() + $i); ?></td>
                            <td><?php echo e($item->nama_kategorial); ?></td>
                            <td><?php echo e(Str::limit($item->deskripsi, 50)); ?></td>
                            <td class="action-cell">
                                <a href="<?php echo e(route('admin.kategorial.edit', $item)); ?>" class="btn-sm btn-edit"><i
                                        class="fas fa-edit"></i></a>
                                <form action="<?php echo e(route('admin.kategorial.destroy', $item)); ?>" method="POST"
                                    style="display:inline;">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="button" class="btn-sm btn-delete"
                                        onclick="confirmDelete(this.closest('form'))"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="4" class="text-center">Belum ada data.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="pagination-wrapper"><?php echo e($kategorial->links()); ?></div>
    </div>

    
    <div class="modal-overlay" id="modalTambahKategorial" role="dialog" aria-modal="true"
        aria-labelledby="modalKategorialTitle">
        <div class="modal-box">
            <div class="modal-header">
                <h3 id="modalKategorialTitle"><i class="fas fa-plus-circle"></i> Tambah Kategorial Baru</h3>
                <button type="button" class="modal-close-btn" id="btnCloseKategorial" aria-label="Tutup">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form action="<?php echo e(route('admin.kategorial.store')); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Kategorial <span class="required">*</span></label>
                        <input type="text" name="nama_kategorial" class="form-control" value="<?php echo e(old('nama_kategorial')); ?>"
                            placeholder="Masukkan nama kategorial...">
                        <?php $__errorArgs = ['nama_kategorial'];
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
                        <textarea name="deskripsi" class="form-control" rows="4"
                            placeholder="Deskripsi kategorial (opsional)..."><?php echo e(old('deskripsi')); ?></textarea>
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
                    <button type="button" class="btn-admin-secondary" id="btnCancelKategorial">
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
            const overlay = document.getElementById('modalTambahKategorial');
            const btnOpen = document.getElementById('btnTambahKategorial');
            const btnClose = document.getElementById('btnCloseKategorial');
            const btnCancel = document.getElementById('btnCancelKategorial');

            function openModal() { overlay.classList.add('active'); document.body.style.overflow = 'hidden'; }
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
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/admin/kategorial/index.blade.php ENDPATH**/ ?>