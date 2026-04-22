
<?php $__env->startSection('title', 'Data PHMJ'); ?>
<?php $__env->startSection('content'); ?>
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <h2 class="page-greeting">Daftar PHMJ</h2>
        <div style="display:flex;gap:10px;">
            <a href="<?php echo e(route('admin.phmj-jabatan.index')); ?>" class="btn-admin-secondary"><i class="fas fa-briefcase"></i>
                Kelola Jabatan</a>
            <a href="<?php echo e(route('admin.phmj.create')); ?>" class="btn-admin-primary"><i class="fas fa-plus"></i> Tambah PHMJ</a>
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
                                <form action="<?php echo e(route('admin.phmj.destroy', $item)); ?>" method="POST" style="display:inline;"
                                    onsubmit="return confirm('Yakin hapus?')">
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
        <div class="pagination-wrapper"><?php echo e($phmj->links()); ?></div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/admin/phmj/index.blade.php ENDPATH**/ ?>