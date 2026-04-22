
<?php $__env->startSection('title', 'Data Kategorial'); ?>
<?php $__env->startSection('content'); ?>
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <h2 class="page-greeting">Daftar Kategorial</h2>
        <a href="<?php echo e(route('admin.kategorial.create')); ?>" class="btn-admin-primary"><i class="fas fa-plus"></i> Tambah</a>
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
                                    style="display:inline;" onsubmit="return confirm('Yakin hapus?')">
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
        <div class="pagination-wrapper"><?php echo e($kategorial->links()); ?></div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/admin/kategorial/index.blade.php ENDPATH**/ ?>