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
                        <th style="text-align:left;">Koordinator</th>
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
                            <td style="text-align:left; color:#64748b;">
                                <?php echo e($item->koordinator->nama ?? '-'); ?>

                            </td>
                            <td style="text-align:center;">
                                <span class="badge blue"><?php echo e($item->jemaat_count); ?> Jemaat</span>
                            </td>
                            <td class="action-cell" style="text-align:center;">
                                <button type="button" class="btn-sm btn-edit" onclick="openModal('modalEditSektor<?php echo e($item->id); ?>')">
                                    <i class="fas fa-edit"></i>
                                </button>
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
                            <td colspan="6" style="text-align:center; padding:40px; color:#94a3b8;">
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

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $sektor; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
        <div <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'modal-edit-sektor-'.e($item->id).''; ?>wire:key="modal-edit-sektor-<?php echo e($item->id); ?>">
            <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['id' => 'modalEditSektor'.e($item->id).'','title' => 'Edit Sektor: '.e($item->nama_wilayah).'','icon' => 'fas fa-edit','maxWidth' => '500px']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'modalEditSektor'.e($item->id).'','title' => 'Edit Sektor: '.e($item->nama_wilayah).'','icon' => 'fas fa-edit','maxWidth' => '500px']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                <form action="<?php echo e(route('admin.sektor.update', $item)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Nama Wilayah <span class="required">*</span></label>
                            <input type="text" name="nama_wilayah" class="form-control"
                                value="<?php echo e(old('nama_wilayah', $item->nama_wilayah)); ?>" required>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['nama_wilayah'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div class="form-group">
                            <label>Kategori Wilayah</label>
                            <input type="text" name="kategori_wilayah" class="form-control"
                                value="<?php echo e(old('kategori_wilayah', $item->kategori_wilayah)); ?>">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['kategori_wilayah'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div class="form-group">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3"><?php echo e(old('deskripsi', $item->deskripsi)); ?></textarea>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['deskripsi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <?php
                            $initialKoordinatorQuery = $item->koordinator->nama ?? '';
                        ?>
                        <div class="form-group" 
                             x-data="initSektorKoordinator('<?php echo e(old('id_phmj', $item->id_phmj)); ?>', '<?php echo e(addslashes($initialKoordinatorQuery)); ?>', window.PHMJ_LIST_DATA)" 
                             @click.outside="open = false">
                            <label>Koordinator Sektor</label>
                            <div class="gki-autocomplete">
                                <div class="gki-autocomplete-wrap">
                                    <i class="fas fa-search gki-autocomplete-icon"></i>
                                    <input type="text" 
                                           class="form-control gki-autocomplete-input" 
                                           placeholder="Ketik nama koordinator sektor..." 
                                           autocomplete="off"
                                           x-model="query"
                                           @focus="open = true"
                                           @input="open = true; selectedId = ''">
                                    <button type="button" 
                                            class="gki-autocomplete-clear" 
                                            title="Hapus pilihan" 
                                            x-show="query.length > 0" 
                                            @click="clear()" 
                                            style="display: flex;">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                <input type="hidden" name="id_phmj" :value="selectedId">
                                <div class="gki-autocomplete-dropdown" :style="open ? 'display: block !important;' : 'display: none !important;'">
                                    <template x-if="filteredItems.length === 0">
                                        <div class="gki-autocomplete-empty">Data tidak ditemukan</div>
                                    </template>
                                    <template x-for="item in filteredItems" :key="item.id">
                                        <div class="gki-autocomplete-item" @click="select(item)">
                                            <div class="item-title">
                                                <span x-text="item.nama"></span>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['id_phmj'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-admin-secondary" onclick="closeModal(this.closest('.modal-overlay'))">
                            <i class="fas fa-times"></i> Batal
                        </button>
                        <button type="submit" class="btn-admin-primary">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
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
        </div>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

    <script>
        window.PHMJ_LIST_DATA = <?php echo \Illuminate\Support\Js::from($phmjListJson)->toHtml() ?>;
        if (typeof window.initSektorKoordinator !== 'function') {
            window.initSektorKoordinator = function(initialId, initialQuery, items) {
                return {
                    open: false,
                    query: initialQuery || '',
                    selectedId: initialId || '',
                    items: items || (window.PHMJ_LIST_DATA || []),
                    get filteredItems() {
                        if (!this.query.trim()) return this.items;
                        const q = this.query.toLowerCase();
                        return this.items.filter(item => 
                            item.nama && item.nama.toLowerCase().includes(q)
                        );
                    },
                    select(item) {
                        this.selectedId = item.id;
                        this.query = item.nama;
                        this.open = false;
                    },
                    clear() {
                        this.selectedId = '';
                        this.query = '';
                        this.open = false;
                    }
                };
            };
        }
    </script>
</div>
<?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/livewire/sektor-list.blade.php ENDPATH**/ ?>