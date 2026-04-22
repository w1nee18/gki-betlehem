
<?php $__env->startSection('title', 'Jadwal Kebaktian'); ?>
<?php $__env->startSection('content'); ?>
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <h2 class="page-greeting">Daftar Kebaktian</h2>
        <a href="<?php echo e(route('admin.kebaktian.create')); ?>" class="btn-admin-primary"><i class="fas fa-plus"></i> Tambah</a>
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
                                    style="display:inline;" onsubmit="return confirm('Yakin hapus?')">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn-sm btn-delete"><i class="fas fa-trash"></i></button>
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
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/admin/kebaktian/index.blade.php ENDPATH**/ ?>