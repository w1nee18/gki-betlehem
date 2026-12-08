<?php $__env->startSection('title', 'Data Sektor'); ?>
<?php $__env->startSection('content'); ?>
    <div style="margin-bottom: 20px;">
        <h2 class="page-greeting" style="margin-bottom: 4px;">Data Sektor</h2>
    </div>

    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('sektor-list');

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-3635731063-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key, $__componentSlots);

echo $__html;

unset($__html);
unset($__key);
$__key = $__keyOuter;
unset($__keyOuter);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
?>

    <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['id' => 'modalTambahSektor','title' => 'Tambah Sektor','icon' => 'fas fa-map-marker-alt','maxWidth' => '500px']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'modalTambahSektor','title' => 'Tambah Sektor','icon' => 'fas fa-map-marker-alt','maxWidth' => '500px']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <form action="<?php echo e(route('admin.sektor.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama Wilayah <span class="required">*</span></label>
                    <input type="text" name="nama_wilayah" class="form-control"
                        value="<?php echo e(old('nama_wilayah')); ?>" placeholder="cth: Betania">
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
                        value="<?php echo e(old('kategori_wilayah')); ?>" placeholder="cth: Wilayah Utara">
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
                    <textarea name="deskripsi" class="form-control" rows="3"
                        placeholder="Keterangan tambahan..."><?php echo e(old('deskripsi')); ?></textarea>
                </div>
                <div class="form-group" 
                     x-data="initSektorKoordinator('<?php echo e(old('id_phmj')); ?>', '', window.PHMJ_LIST_DATA)" 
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
                    <i class="fas fa-save"></i> Simpan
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

            <?php if($errors->any()): ?>
                document.addEventListener('DOMContentLoaded', function () {
                    if (typeof window.openModal === 'function') {
                        window.openModal('modalTambahSektor');
                    }
                });
            <?php endif; ?>
        </script>
    <?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/admin/sektor/index.blade.php ENDPATH**/ ?>