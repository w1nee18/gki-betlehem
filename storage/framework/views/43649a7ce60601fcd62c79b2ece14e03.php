<div>
    
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; gap:16px; flex-wrap:wrap;">
        <div style="display:flex; align-items:center; flex:1; max-width:320px; position:relative; margin:0;">
            <input
                type="text"
                wire:model.live.debounce.300ms="search"
                placeholder="Cari sektor..."
                class="search-input-konten"
            >
            <i class="fas fa-search" style="position:absolute; left:14px; top:50%; transform:translateY(-50%); color:#8E877F; font-size:0.875rem;"></i>
        </div>
        <div style="display:flex; align-items:center; gap:12px;">
            <button type="button" class="btn-admin-primary" onclick="openModal('modalTambahSektor')"
                style="height:36px; padding:0 12px; font-size:0.85rem; display:inline-flex; align-items:center; gap:6px;">
                <i class="fas fa-plus"></i> Tambah Sektor
            </button>
        </div>
    </div>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width:50px; text-align:center;">No</th>
                        <th style="text-align:left;">Nama Wilayah</th>
                        <th style="text-align:left;">Kategori Wilayah</th>
                        <th style="width:100px; text-align:center;">Jumlah Jemaat</th>
                        <th style="width:100px; text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $sektor; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <tr <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'sektor-row-'.e($item->id).''; ?>wire:key="sektor-row-<?php echo e($item->id); ?>">
                            <td style="text-align:center;"><?php echo e($sektor->firstItem() + $i); ?></td>
                            <td style="text-align:left; font-weight:500;"><?php echo e($item->nama_wilayah); ?></td>
                            <td style="text-align:left; color:#64748b;"><?php echo e($item->kategori_wilayah ?? '-'); ?></td>
                            <td style="text-align:center;">
                                <span class="badge blue"><?php echo e($item->jemaat_count); ?> Jemaat</span>
                            </td>
                            <td class="action-cell" style="text-align:center;">
                                <a href="<?php echo e(route('admin.sektor.edit', $item)); ?>" class="btn-sm btn-edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="<?php echo e(route('admin.sektor.destroy', $item)); ?>" method="POST" style="display:inline;">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="button" class="btn-sm btn-delete"
                                        onclick="confirmDelete(this.closest('form'))">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr>
                            <td colspan="5" style="text-align:center; padding:40px; color:#94a3b8;">
                                <i class="fas fa-map-marker-alt" style="font-size:2rem; display:block; margin-bottom:8px; opacity:0.4;"></i>
                                Belum ada data sektor.
                            </td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="pagination-wrapper">
            <?php echo e($sektor->links('livewire.custom-pagination')); ?>

        </div>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views\livewire\sektor-list.blade.php ENDPATH**/ ?>