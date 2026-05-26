<?php $__env->startSection('title', $jenis ? 'Konten: ' . $jenis : 'Konten Publikasi'); ?>
<?php $__env->startSection('content'); ?>

    
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <div>
            <h2 class="page-greeting" style="margin-bottom:4px;">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($jenis): ?>
                    <?php echo e($jenis); ?>

                <?php else: ?>
                    Konten Publikasi
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </h2>
        </div>
        
        <button type="button" class="btn-admin-primary" id="btnTambahKonten">
            <i class="fas fa-plus"></i> Tambah Konten
        </button>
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
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $konten; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <tr>
                            <td><?php echo e($konten->firstItem() + $i); ?></td>
                            <td>
                                <div style="font-weight:500;"><?php echo e($item->judul_konten); ?></div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->dokumen): ?>
                                    <small style="color:#64748b;"><i class="fas fa-paperclip"></i>
                                        <?php echo e(basename($item->dokumen)); ?></small>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->role->nama_role === 'Sekretaris'): ?>
                                    <select class="badge-select <?php echo e($item->status == 'publish' ? 'green' : 'yellow'); ?>" 
                                            onchange="updateKontenStatus(this, <?php echo e($item->id); ?>)"
                                            data-original-val="<?php echo e($item->status); ?>">
                                        <option value="draft" <?php echo e($item->status == 'draft' ? 'selected' : ''); ?>>Draft</option>
                                        <option value="publish" <?php echo e($item->status == 'publish' ? 'selected' : ''); ?>>Publish</option>
                                    </select>
                                <?php else: ?>
                                    <span class="badge <?php echo e($item->status == 'publish' ? 'green' : 'yellow'); ?>">
                                        <?php echo e(ucfirst($item->status)); ?>

                                    </span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td class="action-cell">
                                <button type="button" class="btn-sm btn-edit"
                                    onclick="openModal('modalEditKonten<?php echo e($item->id); ?>')">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="<?php echo e(route('admin.konten.destroy', $item)); ?>" method="POST" style="display:inline;">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="button" class="btn-sm btn-delete"
                                        onclick="confirmDelete(this.closest('form'))"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr>
                            <td colspan="6" class="text-center">
                                <div style="padding:30px 0;">
                                    <i class="fas fa-inbox"
                                        style="font-size:2rem;color:#cbd5e1;display:block;margin-bottom:8px;"></i>
                                    Belum ada konten <?php echo e($jenis ? '"' . $jenis . '"' : ''); ?>.
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="pagination-wrapper"><?php echo e($konten->links()); ?></div>
    </div>

    
    <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['id' => 'modalTambahKonten','title' => 'Tambah Konten Baru']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'modalTambahKonten','title' => 'Tambah Konten Baru']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <form action="<?php echo e(route('admin.konten.store')); ?>" method="POST" enctype="multipart/form-data" id="formTambahKonten">
            <?php echo csrf_field(); ?>
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label>Jenis Konten <span class="required">*</span></label>
                        <select name="jenis_konten" class="form-control" id="modal_jenis_konten">
                            <option value="">-- Pilih Jenis --</option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $jenisKonten; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jenis_item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <option value="<?php echo e($jenis_item); ?>" <?php echo e(old('jenis_konten') == $jenis_item ? 'selected' : ''); ?>>
                                    <?php echo e($jenis_item); ?>

                                </option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </select>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['jenis_konten'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label>Status <span class="required">*</span></label>
                        <select name="status" class="form-control" id="modal_status">
                            <option value="">-- Pilih --</option>
                            <option value="draft" <?php echo e(old('status') == 'draft' ? 'selected' : ''); ?>>Draft</option>
                            <option value="publish" <?php echo e(old('status') == 'publish' ? 'selected' : ''); ?>>Publish</option>
                        </select>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
                <div class="form-group">
                    <label>Judul Konten <span class="required">*</span></label>
                    <input type="text" name="judul_konten" id="modal_judul" class="form-control"
                        value="<?php echo e(old('judul_konten')); ?>" placeholder="Masukkan judul konten...">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['judul_konten'];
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
                    <textarea name="deskripsi" id="modal_deskripsi" class="form-control" rows="4"
                        placeholder="Deskripsi singkat konten (opsional)..."><?php echo e(old('deskripsi')); ?></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Tanggal <span class="required">*</span></label>
                        <input type="datetime-local" name="tanggal_konten" id="modal_tanggal" class="form-control"
                            value="<?php echo e(old('tanggal_konten')); ?>">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['tanggal_konten'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label>Upload Dokumen / File</label>
                        <input type="file" name="dokumen" id="modal_dokumen" class="form-control">
                        <small style="color:#64748b;">PDF, Doc, Gambar, dll. Maks 10MB.</small>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['dokumen'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-admin-secondary" onclick="closeModal(this.closest('.modal-overlay'))">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button type="submit" class="btn-admin-primary">
                    <i class="fas fa-save"></i> Simpan Konten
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

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $konten; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['id' => 'modalEditKonten'.e($item->id).'','title' => 'Edit Konten','icon' => 'fas fa-edit','maxWidth' => '800px']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'modalEditKonten'.e($item->id).'','title' => 'Edit Konten','icon' => 'fas fa-edit','maxWidth' => '800px']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

            <form action="<?php echo e(route('admin.konten.update', $item)); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <div class="modal-body">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Jenis Konten <span class="required">*</span></label>
                            <select name="jenis_konten" class="form-control" required>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $jenisKonten; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jenis_item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <option value="<?php echo e($jenis_item); ?>" <?php echo e(old('jenis_konten', $item->jenis_konten) == $jenis_item ? 'selected' : ''); ?>>
                                        <?php echo e($jenis_item); ?>

                                    </option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Status <span class="required">*</span></label>
                            <select name="status" class="form-control" required>
                                <option value="draft" <?php echo e(old('status', $item->status) == 'draft' ? 'selected' : ''); ?>>Draft
                                </option>
                                <option value="publish" <?php echo e(old('status', $item->status) == 'publish' ? 'selected' : ''); ?>>Publish
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Judul Konten <span class="required">*</span></label>
                        <input type="text" name="judul_konten" class="form-control"
                            value="<?php echo e(old('judul_konten', $item->judul_konten)); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control"
                            rows="4"><?php echo e(old('deskripsi', $item->deskripsi)); ?></textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Tanggal <span class="required">*</span></label>
                            <input type="datetime-local" name="tanggal_konten" class="form-control"
                                value="<?php echo e(old('tanggal_konten', $item->tanggal_konten ? \Carbon\Carbon::parse($item->tanggal_konten)->format('Y-m-d\TH:i') : '')); ?>"
                                required>
                        </div>
                        <div class="form-group">
                            <label>Upload Dokumen / File</label>
                            <input type="file" name="dokumen" class="form-control">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->dokumen): ?> <small style="display:block; margin-top:6px; color:#64748b;">File saat ini:
                            <?php echo e(basename($item->dokumen)); ?></small> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-admin-secondary" onclick="closeModal(this.closest('.modal-overlay'))">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn-admin-primary">
                        <i class="fas fa-save"></i> Perbarui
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
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

    <script>
        document.getElementById('btnTambahKonten').addEventListener('click', () => openModal('modalTambahKonten'));
        <?php if($errors->any()): ?> openModal('modalTambahKonten'); <?php endif; ?>

        function updateKontenStatus(selectElement, id) {
            const originalValue = selectElement.getAttribute('data-original-val') || selectElement.value;
            const newValue = selectElement.value;
            
            if (!selectElement.getAttribute('data-original-val')) {
                selectElement.setAttribute('data-original-val', originalValue);
            }
            
            selectElement.disabled = true;
            
            fetch(`/admin/konten/${id}/status`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    status: newValue
                })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Terjadi kesalahan jaringan.');
                }
                return response.json();
            })
            .then(data => {
                selectElement.disabled = false;
                if (data.success) {
                    selectElement.classList.remove('green', 'yellow');
                    if (data.status === 'publish') {
                        selectElement.classList.add('green');
                    } else {
                        selectElement.classList.add('yellow');
                    }
                    
                    selectElement.setAttribute('data-original-val', data.status);
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: data.message,
                        confirmButtonColor: '#966838',
                        timer: 2000,
                        timerProgressBar: true
                    });
                } else {
                    throw new Error(data.message || 'Gagal memperbarui status.');
                }
            })
            .catch(error => {
                selectElement.disabled = false;
                selectElement.value = selectElement.getAttribute('data-original-val');
                
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: error.message,
                    confirmButtonColor: '#966838'
                });
            });
        }
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/admin/konten/index.blade.php ENDPATH**/ ?>