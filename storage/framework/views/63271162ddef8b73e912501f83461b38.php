<?php $__env->startSection('title', $jenis ? 'Konten: ' . $jenis : 'Konten Publikasi'); ?>
<?php $__env->startSection('content'); ?>
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <div>
            <h2 class="page-greeting" style="margin-bottom:4px;">
                <?php if($jenis): ?>
                    <?php if($jenis === 'Warta Jemaat'): ?> <i class="fas fa-scroll" style="color:#0ea5e9;"></i>
                    <?php elseif($jenis === 'Tata Ibadah'): ?> <i class="fas fa-book-open" style="color:#a855f7;"></i>
                    <?php elseif($jenis === 'Formulir Lainnya'): ?> <i class="fas fa-file-signature" style="color:#f97316;"></i>
                    <?php elseif($jenis === 'Berita'): ?> <i class="fas fa-rss" style="color:#22c55e;"></i>
                    <?php elseif($jenis === 'Event'): ?> <i class="fas fa-calendar-star" style="color:#f59e0b;"></i>
                    <?php endif; ?>
                    <?php echo e($jenis); ?>

                <?php else: ?>
                    <i class="fas fa-newspaper" style="color:#1D3557;"></i> Konten Publikasi
                <?php endif; ?>
            </h2>

        </div>
        <a href="<?php echo e(route('admin.konten.create')); ?>" class="btn-admin-primary">
            <i class="fas fa-plus"></i> Tambah Konten
        </a>
    </div>



    <div class="admin-card">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Jenis</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $konten; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($konten->firstItem() + $i); ?></td>
                            <td>
                                <div style="font-weight:500;"><?php echo e($item->judul_konten); ?></div>
                                <?php if($item->dokumen): ?>
                                    <small style="color:#64748b;"><i class="fas fa-paperclip"></i>
                                        <?php echo e(basename($item->dokumen)); ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge
                                            <?php if($item->jenis_konten === 'Warta Jemaat'): ?> badge-blue
                                            <?php elseif($item->jenis_konten === 'Tata Ibadah'): ?> badge-purple
                                            <?php elseif($item->jenis_konten === 'Formulir Lainnya'): ?> badge-orange
                                            <?php elseif($item->jenis_konten === 'Berita'): ?> badge-green
                                            <?php elseif($item->jenis_konten === 'Event'): ?> badge-yellow-dark
                                            <?php else: ?> gray <?php endif; ?>">
                                    <?php echo e($item->jenis_konten); ?>

                                </span>
                            </td>
                            <td><?php echo e(\Carbon\Carbon::parse($item->tanggal_konten)->format('d M Y')); ?></td>
                            <td>
                                <span class="badge <?php echo e($item->status == 'publish' ? 'green' : 'yellow'); ?>">
                                    <?php echo e(ucfirst($item->status)); ?>

                                </span>
                            </td>
                            <td class="action-cell">
                                <a href="<?php echo e(route('admin.konten.edit', $item)); ?>" class="btn-sm btn-edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="<?php echo e(route('admin.konten.destroy', $item)); ?>" method="POST" style="display:inline;"
                                    onsubmit="return confirm('Yakin hapus konten ini?')">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn-sm btn-delete"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="text-center">
                                <div style="padding:30px 0;">
                                    <i class="fas fa-inbox"
                                        style="font-size:2rem;color:#cbd5e1;display:block;margin-bottom:8px;"></i>
                                    Belum ada konten <?php echo e($jenis ? '"' . $jenis . '"' : ''); ?>.
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="pagination-wrapper"><?php echo e($konten->links()); ?></div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/admin/konten/index.blade.php ENDPATH**/ ?>