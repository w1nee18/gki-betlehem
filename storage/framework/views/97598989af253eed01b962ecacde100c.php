<?php $__env->startSection('title', 'Jadwal Kebaktian'); ?>
<?php $__env->startSection('content'); ?>
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <h2 class="page-greeting">Daftar Kebaktian</h2>
        <button type="button" class="btn-admin-primary" id="btnTambahKebaktian">
            <i class="fas fa-plus"></i> Tambah Kebaktian
        </button>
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
                        <th>Sektor</th>
                        <th>Jemaat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $kebaktian; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <tr>
                            <td><?php echo e($kebaktian->firstItem() + $i); ?></td>
                            <td><?php echo e(\Carbon\Carbon::parse($item->tanggal_kebaktian)->format('d M Y H:i')); ?></td>
                            <td><?php echo e($item->kategorial->nama_kategorial ?? '-'); ?></td>
                            <td><?php echo e($item->tempat_kebaktian); ?></td>
                            <td><?php echo e($item->sektor ?? '-'); ?></td>
                            <td><?php echo e($item->detail->total_jemaat ?? 0); ?></td>
                            <td class="action-cell">
                                <button type="button" class="btn-sm btn-edit"
                                    onclick="openModal('modalEditKebaktian<?php echo e($item->id); ?>')">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="<?php echo e(route('admin.kebaktian.destroy', $item)); ?>" method="POST"
                                    style="display:inline;">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="button" class="btn-sm btn-delete"
                                        onclick="confirmDelete(this.closest('form'))"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data.</td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="pagination-wrapper"><?php echo e($kebaktian->links()); ?></div>
    </div>

    
    <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['id' => 'modalTambahKebaktian','title' => 'Tambah Jadwal Kebaktian','icon' => 'fas fa-plus-circle','maxWidth' => '720px']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'modalTambahKebaktian','title' => 'Tambah Jadwal Kebaktian','icon' => 'fas fa-plus-circle','maxWidth' => '720px']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <form action="<?php echo e(route('admin.kebaktian.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="modal-body">
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Tanggal Kebaktian <span class="required">*</span></label>
                        <input type="datetime-local" name="tanggal_kebaktian" class="form-control"
                            value="<?php echo e(old('tanggal_kebaktian')); ?>">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['tanggal_kebaktian'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label>Kategorial <span class="required">*</span></label>
                        <select name="id_kategorial" class="form-control">
                            <option value="">-- Pilih --</option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $kategorial; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <option value="<?php echo e($kat->id); ?>" <?php echo e(old('id_kategorial') == $kat->id ? 'selected' : ''); ?>>
                                    <?php echo e($kat->nama_kategorial); ?>

                                </option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </select>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['id_kategorial'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Tempat Kebaktian <span class="required">*</span></label>
                        <input type="text" name="tempat_kebaktian" class="form-control"
                            value="<?php echo e(old('tempat_kebaktian')); ?>" placeholder="cth: Gedung Utama">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['tempat_kebaktian'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label>Sektor</label>
                        <input type="text" name="sektor" class="form-control" value="<?php echo e(old('sektor')); ?>"
                            placeholder="cth: Sektor A">
                    </div>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="2"
                        placeholder="Keterangan tambahan (opsional)..."><?php echo e(old('deskripsi')); ?></textarea>
                </div>

                
                <hr style="margin:16px 0; border:0; border-top:1px solid #e2e8f0;">
                <h4 style="margin-bottom:14px; font-size:0.95rem; color:#334155;">Detail Kehadiran &amp; Persembahan
                </h4>
                <div class="form-row">
                    <div class="form-group">
                        <label>Jumlah Pria</label>
                        <input type="number" name="jumlah_pria" class="form-control" value="<?php echo e(old('jumlah_pria', 0)); ?>"
                            min="0">
                    </div>
                    <div class="form-group">
                        <label>Jumlah Wanita</label>
                        <input type="number" name="jumlah_wanita" class="form-control" value="<?php echo e(old('jumlah_wanita', 0)); ?>"
                            min="0">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Jumlah Anak</label>
                        <input type="number" name="jumlah_anak" class="form-control" value="<?php echo e(old('jumlah_anak', 0)); ?>"
                            min="0">
                    </div>
                    <div class="form-group">
                        <label>Persembahan</label>
                        <div style="display:flex; align-items:center;">
                            <span
                                style="background:#f1f5f9; padding:8px 12px; border:1px solid #cbd5e1; border-right:none; border-radius:6px 0 0 6px; color:#64748b;">Rp</span>
                            <input type="text" name="persembahan" class="form-control mask-money"
                                style="border-radius:0 6px 6px 0;"
                                value="<?php echo e(number_format(old('persembahan', 0), 0, ',', '.')); ?>" placeholder="0">
                        </div>
                    </div>
                </div>

                
                <hr style="margin:16px 0; border:0; border-top:1px solid #e2e8f0;">
                <h4 style="margin-bottom:14px; font-size:0.95rem; color:#334155;">Petugas Pelayanan</h4>
                <div id="petugasContainer">
                    <div class="petugas-row"
                        style="border-bottom:1px solid #e2e8f0; padding-bottom:16px; margin-bottom:16px; position:relative; padding-right:40px;">
                        <div class="form-row">
                            <div class="form-group">
                                <label>PHMJ</label>
                                <select name="petugas[0][id_phmj]" class="form-control">
                                    <option value="">-- Pilih PHMJ --</option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $phmjList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <option value="<?php echo e($p->id); ?>"><?php echo e($p->nama); ?></option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Pelayanan</label>
                                <input type="text" name="petugas[0][pelayanan_phmj]" class="form-control"
                                    placeholder="cth: Liturgi">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Atau Nama Petugas (Non-PHMJ)</label>
                                <input type="text" name="petugas[0][nama_petugas]" class="form-control"
                                    placeholder="cth: Pdt. John Doe">
                            </div>
                            <div class="form-group">
                                <label>Pelayanan</label>
                                <input type="text" name="petugas[0][pelayanan_nama]" class="form-control"
                                    placeholder="cth: Firman">
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn-admin-secondary" style="margin-bottom:8px;" onclick="tambahPetugasModal()">
                    <i class="fas fa-plus"></i> Tambah Petugas
                </button>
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

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $kebaktian; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['id' => 'modalEditKebaktian'.e($item->id).'','title' => 'Edit Jadwal Kebaktian','icon' => 'fas fa-edit','maxWidth' => '720px']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'modalEditKebaktian'.e($item->id).'','title' => 'Edit Jadwal Kebaktian','icon' => 'fas fa-edit','maxWidth' => '720px']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

            <form action="<?php echo e(route('admin.kebaktian.update', $item)); ?>" method="POST">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <div class="modal-body">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Tanggal Kebaktian <span class="required">*</span></label>
                            <input type="datetime-local" name="tanggal_kebaktian" class="form-control"
                                value="<?php echo e(old('tanggal_kebaktian', $item->tanggal_kebaktian ? \Carbon\Carbon::parse($item->tanggal_kebaktian)->format('Y-m-d\TH:i') : '')); ?>"
                                required>
                        </div>
                        <div class="form-group">
                            <label>Kategorial <span class="required">*</span></label>
                            <select name="id_kategorial" class="form-control" required>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $kategorial; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <option value="<?php echo e($kat->id); ?>" <?php echo e(old('id_kategorial', $item->id_kategorial) == $kat->id ? 'selected' : ''); ?>>
                                        <?php echo e($kat->nama_kategorial); ?>

                                    </option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Tempat Kebaktian <span class="required">*</span></label>
                            <input type="text" name="tempat_kebaktian" class="form-control"
                                value="<?php echo e(old('tempat_kebaktian', $item->tempat_kebaktian)); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Sektor</label>
                            <input type="text" name="sektor" class="form-control" value="<?php echo e(old('sektor', $item->sektor)); ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control"
                            rows="2"><?php echo e(old('deskripsi', $item->deskripsi)); ?></textarea>
                    </div>

                    <hr style="margin:16px 0; border:0; border-top:1px solid #e2e8f0;">
                    <h4 style="margin-bottom:14px; font-size:0.95rem; color:#334155;">Detail Kehadiran & Persembahan</h4>
                    <?php $detail = $item->detail; ?>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Jumlah Pria</label>
                            <input type="number" name="jumlah_pria" class="form-control"
                                value="<?php echo e(old('jumlah_pria', $detail->jumlah_pria ?? 0)); ?>" min="0">
                        </div>
                        <div class="form-group">
                            <label>Jumlah Wanita</label>
                            <input type="number" name="jumlah_wanita" class="form-control"
                                value="<?php echo e(old('jumlah_wanita', $detail->jumlah_wanita ?? 0)); ?>" min="0">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Jumlah Anak</label>
                            <input type="number" name="jumlah_anak" class="form-control"
                                value="<?php echo e(old('jumlah_anak', $detail->jumlah_anak ?? 0)); ?>" min="0">
                        </div>
                        <div class="form-group">
                            <label>Persembahan</label>
                            <div style="display:flex; align-items:center;">
                                <span
                                    style="background:#f1f5f9; padding:8px 12px; border:1px solid #cbd5e1; border-right:none; border-radius:6px 0 0 6px; color:#64748b;">Rp</span>
                                <input type="text" name="persembahan" class="form-control mask-money"
                                    style="border-radius:0 6px 6px 0;"
                                    value="<?php echo e(number_format(old('persembahan', $detail->persembahan ?? 0), 0, ',', '.')); ?>"
                                    placeholder="0">
                            </div>
                        </div>
                    </div>

                    <hr style="margin:16px 0; border:0; border-top:1px solid #e2e8f0;">
                    <h4 style="margin-bottom:14px; font-size:0.95rem; color:#334155;">Petugas Pelayanan</h4>
                    <div id="petugasContainerEdit<?php echo e($item->id); ?>">
                        
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $item->petugasKebaktian; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $pt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <div class="petugas-row"
                                style="border-bottom:1px solid #e2e8f0; padding-bottom:16px; margin-bottom:16px; position:relative; padding-right:40px;">
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>PHMJ</label>
                                        <select name="petugas[<?php echo e($idx); ?>][id_phmj]" class="form-control">
                                            <option value="">-- Pilih PHMJ --</option>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $phmjList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                <option value="<?php echo e($p->id); ?>" <?php echo e($pt->id_phmj == $p->id ? 'selected' : ''); ?>><?php echo e($p->nama); ?>

                                                </option>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Pelayanan</label>
                                        <input type="text" name="petugas[<?php echo e($idx); ?>][pelayanan_phmj]" class="form-control"
                                            value="<?php echo e($pt->id_phmj ? $pt->pelayanan : ''); ?>">
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Atau Nama Petugas (Non-PHMJ)</label>
                                        <input type="text" name="petugas[<?php echo e($idx); ?>][nama_petugas]" class="form-control"
                                            value="<?php echo e(old('petugas.' . $idx . '.nama_petugas', $pt->nama_petugas)); ?>"
                                            placeholder="cth: Pdt. John Doe">
                                    </div>
                                    <div class="form-group">
                                        <label>Pelayanan</label>
                                        <input type="text" name="petugas[<?php echo e($idx); ?>][pelayanan_nama]" class="form-control"
                                            value="<?php echo e(!$pt->id_phmj ? $pt->pelayanan : ''); ?>">
                                    </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($idx > 0): ?>
                                        <button type="button" onclick="this.closest('.petugas-row').remove()"
                                            style="position:absolute; right:0; bottom:22px; margin:0; color:#ef4444; background:none; border:none; cursor:pointer; font-size:1.2rem;">
                                            <i class="fas fa-times-circle"></i>
                                        </button>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->petugasKebaktian->count() == 0): ?>
                            <div class="petugas-row"
                                style="border-bottom:1px solid #e2e8f0; padding-bottom:16px; margin-bottom:16px; position:relative; padding-right:40px;">
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>PHMJ</label>
                                        <select name="petugas[0][id_phmj]" class="form-control">
                                            <option value="">-- Pilih PHMJ --</option>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $phmjList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                <option value="<?php echo e($p->id); ?>"><?php echo e($p->nama); ?></option>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Pelayanan</label>
                                        <input type="text" name="petugas[0][pelayanan_phmj]" class="form-control">
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Atau Nama Petugas (Non-PHMJ)</label>
                                        <input type="text" name="petugas[0][nama_petugas]" class="form-control"
                                            placeholder="cth: Pdt. John Doe">
                                    </div>
                                    <div class="form-group">
                                        <label>Pelayanan</label>
                                        <input type="text" name="petugas[0][pelayanan_nama]" class="form-control">
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <button type="button" class="btn-admin-secondary" style="margin-bottom:8px;"
                        onclick="tambahPetugasEditModal(<?php echo e($item->id); ?>, <?php echo e($item->petugasKebaktian->count() ?: 1); ?>)">
                        <i class="fas fa-plus"></i> Tambah Petugas
                    </button>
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
        document.getElementById('btnTambahKebaktian').addEventListener('click', () => openModal('modalTambahKebaktian'));
            <?php if($errors->any()): ?> openModal('modalTambahKebaktian'); <?php endif; ?>

        let petugasIdx = 1;
        function tambahPetugasModal() {
            const container = document.getElementById('petugasContainer');
            const firstSelect = container.querySelector('select');
            const opts = firstSelect ? firstSelect.innerHTML : '';
            const i = petugasIdx;
            const html = `
                    <div class="petugas-row" style="border-bottom:1px solid #e2e8f0; padding-bottom:16px; margin-bottom:16px; position:relative; padding-right:40px;">
                        <div class="form-row">
                            <div class="form-group">
                                <label>PHMJ</label>
                                <select name="petugas[${i}][id_phmj]" class="form-control">${opts}</select>
                            </div>
                            <div class="form-group">
                                <label>Pelayanan</label>
                                <input type="text" name="petugas[${i}][pelayanan_phmj]" class="form-control" placeholder="cth: Liturgi">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Atau Nama Petugas (Non-PHMJ)</label>
                                <input type="text" name="petugas[${i}][nama_petugas]" class="form-control" placeholder="cth: Pdt. John Doe">
                            </div>
                            <div class="form-group">
                                <label>Pelayanan</label>
                                <input type="text" name="petugas[${i}][pelayanan_nama]" class="form-control" placeholder="cth: Firman">
                            </div>
                            <button type="button" onclick="this.closest('.petugas-row').remove()"
                                style="position:absolute; right:0; bottom:22px; margin:0; color:#ef4444; background:none; border:none; cursor:pointer; font-size:1.2rem;">
                                <i class="fas fa-times-circle"></i>
                            </button>
                        </div>
                    </div>`;
            container.insertAdjacentHTML('beforeend', html);
            petugasIdx++;
        }

        const petugasEditIndices = {};
        function tambahPetugasEditModal(itemId, initialCount) {
            if (petugasEditIndices[itemId] === undefined) {
                petugasEditIndices[itemId] = initialCount;
            }
            const container = document.getElementById('petugasContainerEdit' + itemId);
            const firstSelect = container.querySelector('select');
            const opts = firstSelect ? firstSelect.innerHTML : '';
            const i = petugasEditIndices[itemId];
            const html = `
                    <div class="petugas-row" style="border-bottom:1px solid #e2e8f0; padding-bottom:16px; margin-bottom:16px; position:relative; padding-right:40px;">
                        <div class="form-row">
                            <div class="form-group">
                                <label>PHMJ</label>
                                <select name="petugas[${i}][id_phmj]" class="form-control">${opts}</select>
                            </div>
                            <div class="form-group">
                                <label>Pelayanan</label>
                                <input type="text" name="petugas[${i}][pelayanan_phmj]" class="form-control" placeholder="cth: Liturgi">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Atau Nama Petugas (Non-PHMJ)</label>
                                <input type="text" name="petugas[${i}][nama_petugas]" class="form-control" placeholder="cth: Pdt. John Doe">
                            </div>
                            <div class="form-group">
                                <label>Pelayanan</label>
                                <input type="text" name="petugas[${i}][pelayanan_nama]" class="form-control" placeholder="cth: Firman">
                            </div>
                            <button type="button" onclick="this.closest('.petugas-row').remove()"
                                style="position:absolute; right:0; bottom:22px; margin:0; color:#ef4444; background:none; border:none; cursor:pointer; font-size:1.2rem;">
                                <i class="fas fa-times-circle"></i>
                            </button>
                        </div>
                    </div>`;
            container.insertAdjacentHTML('beforeend', html);
            petugasEditIndices[itemId]++;
        }

        // Rupiah Masking
        document.addEventListener('input', function (e) {
            if (e.target.classList.contains('mask-money')) {
                let value = e.target.value.replace(/[^0-9]/g, '');
                if (value === '') value = '0';
                e.target.value = new Intl.NumberFormat('id-ID').format(parseInt(value));
            }
        });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/admin/kebaktian/index.blade.php ENDPATH**/ ?>