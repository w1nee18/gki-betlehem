<?php $__env->startSection('title', 'Kategori Keuangan'); ?>
<?php $__env->startSection('content'); ?>
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
    <div>
        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
            <a href="<?php echo e(route('admin.keuangan.index')); ?>" style="color: #8C643E; text-decoration: none; font-size: 0.9rem;">
                <i class="fas fa-arrow-left"></i> Kembali ke Keuangan
            </a>
        </div>
        <h2 class="page-greeting" style="margin-bottom: 4px;">Kategori Keuangan</h2>
        <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Pengelompokan jenis pos pemasukan dan pos pengeluaran gereja</p>
    </div>
    <div>
        <button type="button" class="btn-admin-primary" onclick="openModal('modalTambahKategori')" style="padding: 9px 18px; font-size: 0.88rem; display: inline-flex; align-items: center; gap: 8px; border-radius: 8px; background: #8C643E; color: #fff; border: none; cursor: pointer;">
            <i class="fas fa-plus"></i> Tambah Kategori
        </button>
    </div>
</div>

<div class="admin-card">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 60px; text-align: center;">No</th>
                    <th style="width: 140px; text-align: center;">Jenis Pos</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th style="width: 120px; text-align: center;">Jml Transaksi</th>
                    <th style="width: 100px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $kategoriList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr>
                        <td style="text-align: center;"><?php echo e($kategoriList->firstItem() + $i); ?></td>
                        <td style="text-align: center;">
                            <span class="badge <?php echo e($item->jenis == 'Pemasukan' ? 'green' : 'red'); ?>">
                                <?php echo e($item->jenis); ?>

                            </span>
                        </td>
                        <td style="font-weight: 600; font-size: 0.92rem; color: #1e293b;">
                            <?php echo e($item->nama_kategori); ?>

                        </td>
                        <td style="font-size: 0.88rem; color: #64748b;">
                            <?php echo e($item->deskripsi ?? '-'); ?>

                        </td>
                        <td style="text-align: center; font-weight: 500; font-size: 0.9rem;">
                            <?php echo e($item->keuangan_count); ?>

                        </td>
                        <td class="action-cell" style="text-align: center;">
                            <button type="button" class="btn-sm btn-edit" onclick="openModal('modalEditKategori<?php echo e($item->id); ?>')">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="<?php echo e(route('admin.kategori-keuangan.destroy', $item)); ?>" method="POST" style="display: inline;">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="button" class="btn-sm btn-delete" onclick="confirmDelete(this.closest('form'))">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px; color: #94a3b8;">
                            Belum ada kategori keuangan yang terdaftar.
                        </td>
                    </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($kategoriList->hasPages()): ?>
        <div class="pagination-wrapper" style="padding: 16px;">
            <?php echo e($kategoriList->links()); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>


<?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['id' => 'modalTambahKategori','title' => 'Tambah Kategori Keuangan','icon' => 'fas fa-plus-circle','maxWidth' => '550px']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'modalTambahKategori','title' => 'Tambah Kategori Keuangan','icon' => 'fas fa-plus-circle','maxWidth' => '550px']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <form action="<?php echo e(route('admin.kategori-keuangan.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <div class="modal-body">
            <div class="form-group" style="margin-bottom: 14px;">
                <label>Jenis Pos <span class="required">*</span></label>
                <select name="jenis" class="form-control" required>
                    <option value="Pemasukan">Pemasukan</option>
                    <option value="Pengeluaran">Pengeluaran</option>
                </select>
            </div>
            <div class="form-group" style="margin-bottom: 14px;">
                <label>Nama Kategori <span class="required">*</span></label>
                <input type="text" name="nama_kategori" class="form-control" placeholder="Contoh: Persembahan Syukur" required>
            </div>
            <div class="form-group" style="margin-bottom: 14px;">
                <label>Deskripsi Singkat</label>
                <textarea name="deskripsi" class="form-control" rows="2" placeholder="Keterangan kategori ini..."></textarea>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-cancel" onclick="closeModal('modalTambahKategori')">Batal</button>
            <button type="submit" class="btn-submit">Simpan</button>
        </div>
    </form>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $attributes = $__attributesOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__attributesOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $component = $__componentOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__componentOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>


<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $kategoriList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
    <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['id' => 'modalEditKategori'.e($item->id).'','title' => 'Edit Kategori Keuangan','icon' => 'fas fa-edit','maxWidth' => '550px']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'modalEditKategori'.e($item->id).'','title' => 'Edit Kategori Keuangan','icon' => 'fas fa-edit','maxWidth' => '550px']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <form action="<?php echo e(route('admin.kategori-keuangan.update', $item)); ?>" method="POST">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
            <div class="modal-body">
                <div class="form-group" style="margin-bottom: 14px;">
                    <label>Jenis Pos <span class="required">*</span></label>
                    <select name="jenis" class="form-control" required>
                        <option value="Pemasukan" <?php echo e($item->jenis == 'Pemasukan' ? 'selected' : ''); ?>>Pemasukan</option>
                        <option value="Pengeluaran" <?php echo e($item->jenis == 'Pengeluaran' ? 'selected' : ''); ?>>Pengeluaran</option>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom: 14px;">
                    <label>Nama Kategori <span class="required">*</span></label>
                    <input type="text" name="nama_kategori" class="form-control" value="<?php echo e($item->nama_kategori); ?>" required>
                </div>
                <div class="form-group" style="margin-bottom: 14px;">
                    <label>Deskripsi Singkat</label>
                    <textarea name="deskripsi" class="form-control" rows="2"><?php echo e($item->deskripsi); ?></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('modalEditKategori<?php echo e($item->id); ?>')">Batal</button>
                <button type="submit" class="btn-submit">Simpan Perubahan</button>
            </div>
        </form>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $attributes = $__attributesOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__attributesOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9f64f32e90b9102968f2bc548315018c)): ?>
<?php $component = $__componentOriginal9f64f32e90b9102968f2bc548315018c; ?>
<?php unset($__componentOriginal9f64f32e90b9102968f2bc548315018c); ?>
<?php endif; ?>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views\admin\keuangan\kategori\index.blade.php ENDPATH**/ ?>