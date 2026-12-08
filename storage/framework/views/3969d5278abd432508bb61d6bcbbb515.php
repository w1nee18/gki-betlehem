<?php $__env->startSection('title', 'Edit Sektor'); ?>
<?php $__env->startSection('content'); ?>
    <div style="margin-bottom:24px;"><a href="<?php echo e(route('admin.sektor.index')); ?>">&larr; Kembali</a></div>
    <div class="admin-card" style="max-width:500px;">
        <div class="admin-card-header">
            <h3>Edit Sektor: <?php echo e($sektor->nama_wilayah); ?></h3>
        </div>
        <div class="form-body">
            <form action="<?php echo e(route('admin.sektor.update', $sektor)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div class="form-group">
                    <label>Nama Wilayah <span class="required">*</span></label>
                    <input type="text" name="nama_wilayah" class="form-control"
                        value="<?php echo e(old('nama_wilayah', $sektor->nama_wilayah)); ?>" required>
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
                        value="<?php echo e(old('kategori_wilayah', $sektor->kategori_wilayah)); ?>">
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"><?php echo e(old('deskripsi', $sektor->deskripsi)); ?></textarea>
                </div>
                <?php
                    $initialKoordinatorQuery = $sektor->koordinator->nama ?? '';
                ?>
                <div class="form-group" 
                     x-data="initSektorKoordinator('<?php echo e(old('id_phmj', $sektor->id_phmj)); ?>', '<?php echo e(addslashes($initialKoordinatorQuery)); ?>', window.PHMJ_LIST_DATA)" 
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
                <div class="form-actions">
                    <button type="submit" class="btn-admin-primary">Simpan Perubahan</button>
                    <a href="<?php echo e(route('admin.sektor.index')); ?>" class="btn-admin-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <?php $__env->startPush('scripts'); ?>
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
    <?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/admin/sektor/edit.blade.php ENDPATH**/ ?>