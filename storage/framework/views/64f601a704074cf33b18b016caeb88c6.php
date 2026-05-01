<?php $__env->startSection('title', 'Role Akses'); ?>
<?php $__env->startSection('content'); ?>
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <h2 class="page-greeting">Daftar Role</h2>
        <button type="button" class="btn-admin-primary" id="btnTambahRole">
            <i class="fas fa-plus"></i> Tambah Role
        </button>
    </div>

    <?php if(session('success')): ?>
        <div class="admin-alert alert-success" style="margin-bottom:20px;">
            <p><i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?></p>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="admin-alert" style="background:#fef2f2;border-left:4px solid #ef4444;color:#991b1b;margin-bottom:20px;">
            <p><i class="fas fa-exclamation-circle"></i> <?php echo e(session('error')); ?></p>
        </div>
    <?php endif; ?>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Role</th>
                        <th>Jumlah User</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($roles->firstItem() + $i); ?></td>
                            <td><?php echo e($role->nama_role); ?></td>
                            <td><?php echo e($role->users_count); ?></td>
                            <td class="action-cell">
                                <a href="<?php echo e(route('admin.role.edit', $role)); ?>" class="btn-sm btn-edit"><i
                                        class="fas fa-edit"></i></a>
                                <form action="<?php echo e(route('admin.role.destroy', $role)); ?>" method="POST" style="display:inline;"
                                    onsubmit="return confirm('Yakin hapus role ini?')">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn-sm btn-delete"><i class="fas fa-trash"></i></button>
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
        <div class="pagination-wrapper"><?php echo e($roles->links()); ?></div>
    </div>

    
    <div class="modal-overlay" id="modalTambahRole" role="dialog" aria-modal="true" aria-labelledby="modalRoleTitle">
        <div class="modal-box" style="max-width:480px;">
            <div class="modal-header">
                <h3 id="modalRoleTitle"><i class="fas fa-shield-alt"></i> Tambah Role Akses</h3>
                <button type="button" class="modal-close-btn" id="btnCloseRole" aria-label="Tutup">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form action="<?php echo e(route('admin.role.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Role <span class="required">*</span></label>
                        <input type="text" name="nama_role" class="form-control"
                            value="<?php echo e(old('nama_role')); ?>"
                            placeholder="cth: Admin, Sekretaris, Bendahara...">
                        <?php $__errorArgs = ['nama_role'];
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
                    <button type="button" class="btn-admin-secondary" id="btnCancelRole">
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
            const overlay   = document.getElementById('modalTambahRole');
            const btnOpen   = document.getElementById('btnTambahRole');
            const btnClose  = document.getElementById('btnCloseRole');
            const btnCancel = document.getElementById('btnCancelRole');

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
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/admin/role/index.blade.php ENDPATH**/ ?>