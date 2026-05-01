
<?php $__env->startSection('title', 'Manajemen User'); ?>
<?php $__env->startSection('content'); ?>
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <h2 class="page-greeting">Daftar User</h2>
        <a href="<?php echo e(route('admin.user.create')); ?>" class="btn-admin-primary"><i class="fas fa-plus"></i> Tambah User</a>
    </div>

    <?php if(session('error')): ?>
        <div class="admin-alert" style="background:#fef2f2;border-color:#ef4444;color:#991b1b;">
            <p><?php echo e(session('error')); ?></p>
        </div>
    <?php endif; ?>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($users->firstItem() + $i); ?></td>
                            <td><?php echo e($user->nama); ?></td>
                            <td><?php echo e($user->username); ?></td>
                            <td><?php echo e($user->email); ?></td>
                            <td><span class="badge gray"><?php echo e($user->role->nama_role); ?></span></td>
                            <td class="action-cell">
                                <a href="<?php echo e(route('admin.user.edit', $user)); ?>" class="btn-sm btn-edit"><i
                                        class="fas fa-edit"></i></a>
                                <form action="<?php echo e(route('admin.user.destroy', $user)); ?>" method="POST" style="display:inline;"
                                    onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn-sm btn-delete"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="text-center">Belum ada data user.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="pagination-wrapper"><?php echo e($users->links()); ?></div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/admin/user/index.blade.php ENDPATH**/ ?>