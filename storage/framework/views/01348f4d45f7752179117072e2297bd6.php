<div>
    
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; gap:16px; flex-wrap:wrap;">
        
        <div style="display:flex; align-items:center; flex:1; max-width:320px; position:relative; margin:0;">
            <input type="text" wire:model.live.debounce.300ms="search"
                placeholder="Cari nama, NIK, sektor..."
                class="search-input-konten">
            <i class="fas fa-search" style="position:absolute; left:14px; top:50%; transform:translateY(-50%); color:#8E877F; font-size:0.875rem;"></i>
        </div>

        
        <div style="display:flex; align-items:center; gap:12px;">
            
            
            <div style="display:flex; align-items:center; gap:8px;">
                <select wire:model.live="sektorFilter" class="form-control"
                    style="min-width:160px; height:36px; font-size:0.85rem;">
                    <option value="">Semua Sektor</option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $sektorList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <option value="<?php echo e($s->id); ?>"><?php echo e($s->nama_wilayah); ?></option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </select>

                <select wire:model.live="statusFilter" class="form-control"
                    style="min-width:140px; height:36px; font-size:0.85rem;">
                    <option value="">Semua Status</option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['Menunggu Verifikasi','Aktif','Ditolak','Tidak Aktif','Pindah','Meninggal']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <option value="<?php echo e($st); ?>"><?php echo e($st); ?></option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </select>
            </div>

            
            <div style="width:1px; height:24px; background-color:#e2e8f0; margin:0 4px;"></div>

            <button type="button" class="btn-admin-primary" onclick="openModal('modalTambahJemaat')"
                style="height:36px; padding:0 14px; font-size:0.85rem; display:inline-flex; align-items:center; gap:8px; box-shadow: 0 2px 4px rgba(140, 100, 62, 0.2);">
                <i class="fas fa-plus"></i> Tambah Jemaat
            </button>
        </div>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session()->has('success')): ?>
        <div style="background:#ecfdf5; border:1px solid #a7f3d0; color:#065f46; padding:12px 16px; border-radius:8px; margin-bottom:16px; font-size:0.875rem; display:flex; align-items:center; gap:8px;">
            <i class="fas fa-check-circle" style="color:#10b981; font-size:1.1rem;"></i>
            <span><?php echo e(session('success')); ?></span>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session()->has('warning')): ?>
        <div style="background:#fffbeb; border:1px solid #fde68a; color:#92400e; padding:12px 16px; border-radius:8px; margin-bottom:16px; font-size:0.875rem; display:flex; align-items:center; gap:8px;">
            <i class="fas fa-exclamation-triangle" style="color:#f59e0b; font-size:1.1rem;"></i>
            <span><?php echo e(session('warning')); ?></span>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width:50px; text-align:center;">No</th>
                        <th style="text-align:left;">Nama & Akun</th>
                        <th style="width:140px; text-align:left;">NIK</th>
                        <th style="width:120px; text-align:left;">Sektor</th>
                        <th style="width:80px; text-align:center;">JK</th>
                        <th style="width:110px; text-align:center;">Status</th>
                        <th style="width:120px; text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $jemaat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <tr <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'jemaat-row-'.e($item->id).''; ?>wire:key="jemaat-row-<?php echo e($item->id); ?>">
                            <td style="text-align:center;"><?php echo e($jemaat->firstItem() + $i); ?></td>
                            <td style="text-align:left;">
                                <div style="font-weight:600; color:#1e293b;"><?php echo e($item->nama); ?></div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->user): ?>
                                    <?php
                                        $akunSt = $item->status_akun ?: 'Aktif';
                                        $akunColor = match($akunSt) {
                                            'Menunggu Verifikasi' => '#d97706',
                                            'Ditolak'             => '#dc2626',
                                            default               => '#059669',
                                        };
                                    ?>
                                    <div style="font-size:0.75rem; color:<?php echo e($akunColor); ?>; margin-top:2px;">
                                        Akun: <?php echo e($item->user->username); ?> (<?php echo e($akunSt); ?>)
                                    </div>
                                <?php else: ?>
                                    <div style="font-size:0.75rem; color:#94a3b8; margin-top:2px;">
                                        Belum ada akun
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td style="text-align:left; font-family:monospace; font-size:0.85rem; color:#64748b;">
                                <?php if (isset($component)) { $__componentOriginal3c59ca4d47e316cc9ee80020ed553423 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3c59ca4d47e316cc9ee80020ed553423 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.masked-nik','data' => ['nik' => $item->nik]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('masked-nik'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nik' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item->nik)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3c59ca4d47e316cc9ee80020ed553423)): ?>
<?php $attributes = $__attributesOriginal3c59ca4d47e316cc9ee80020ed553423; ?>
<?php unset($__attributesOriginal3c59ca4d47e316cc9ee80020ed553423); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3c59ca4d47e316cc9ee80020ed553423)): ?>
<?php $component = $__componentOriginal3c59ca4d47e316cc9ee80020ed553423; ?>
<?php unset($__componentOriginal3c59ca4d47e316cc9ee80020ed553423); ?>
<?php endif; ?>
                            </td>
                            <td style="text-align:left;"><?php echo e($item->sektor?->nama_wilayah ?? '-'); ?></td>
                            <td style="text-align:center;">
                                <span class="badge <?php echo e($item->jenis_kelamin == 'L' ? 'blue' : 'pink'); ?>">
                                    <?php echo e($item->jenis_kelamin == 'L' ? 'L' : 'P'); ?>

                                </span>
                            </td>
                            <td style="text-align:center;">
                                <span class="badge <?php echo e(match($item->status_keanggotaan) {
                                    'Aktif' => 'green',
                                    'Menunggu Verifikasi' => 'yellow',
                                    'Ditolak' => 'red',
                                    'Tidak Aktif' => 'gray',
                                    'Pindah' => 'blue',
                                    'Meninggal' => 'dark',
                                    default => 'gray'
                                }); ?>"><?php echo e($item->status_keanggotaan); ?></span>
                            </td>
                            <td class="action-cell" style="text-align:center;">
                                <button type="button" class="btn-sm btn-edit" onclick="openModal('modalDetailJemaat<?php echo e($item->id); ?>')" title="Detail Jemaat">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button type="button" class="btn-sm btn-edit" onclick="openModal('modalEditJemaat<?php echo e($item->id); ?>')" title="Edit Data">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="<?php echo e(route('admin.jemaat.destroy', $item)); ?>" method="POST" style="display:inline;">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="button" class="btn-sm btn-delete"
                                        onclick="confirmDelete(this.closest('form'))" title="Hapus Data">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr>
                            <td colspan="7" style="text-align:center; padding:40px; color:#94a3b8;">
                                <i class="fas fa-users" style="font-size:2rem; display:block; margin-bottom:8px; opacity:0.4;"></i>
                                Belum ada data jemaat.
                            </td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="pagination-wrapper">
            <?php echo e($jemaat->links('livewire.custom-pagination')); ?>

        </div>
    </div>

    
    <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['id' => 'modalTambahJemaat','title' => 'Tambah Jemaat','icon' => 'fas fa-user-plus','maxWidth' => '800px']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'modalTambahJemaat','title' => 'Tambah Jemaat','icon' => 'fas fa-user-plus','maxWidth' => '800px']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <form action="<?php echo e(route('admin.jemaat.store')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <div class="modal-body">
                
                <h4 style="margin-bottom:14px; font-size:0.95rem; color:#334155;">Informasi Dasar</h4>
                <div class="form-row">
                    <div class="form-group">
                        <label>Sektor <span class="required">*</span></label>
                        <select name="id_sektor" class="form-control" required>
                            <option value="">-- Pilih Sektor --</option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $sektorList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <option value="<?php echo e($s->id); ?>" <?php echo e(old('id_sektor') == $s->id ? 'selected' : ''); ?>>
                                    <?php echo e($s->nama_wilayah); ?>

                                </option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </select>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['id_sektor'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label>Status Keanggotaan <span class="required">*</span></label>
                        <select name="status_keanggotaan" class="form-control" required>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['Menunggu Verifikasi','Aktif','Ditolak','Tidak Aktif','Pindah','Meninggal']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <option value="<?php echo e($st); ?>" <?php echo e(old('status_keanggotaan', 'Aktif') == $st ? 'selected' : ''); ?>><?php echo e($st); ?></option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </select>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['status_keanggotaan'];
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
                        <label>Nama Lengkap <span class="required">*</span></label>
                        <input type="text" name="nama" class="form-control" value="<?php echo e(old('nama')); ?>" required>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label>NIK (16 digit)</label>
                        <input type="text" name="nik" class="form-control" value="<?php echo e(old('nik')); ?>"
                            maxlength="16" placeholder="Nomor Induk Kependudukan">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['nik'];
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
                        <label>Jenis Kelamin <span class="required">*</span></label>
                        <select name="jenis_kelamin" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <option value="L" <?php echo e(old('jenis_kelamin') == 'L' ? 'selected' : ''); ?>>Laki-laki</option>
                            <option value="P" <?php echo e(old('jenis_kelamin') == 'P' ? 'selected' : ''); ?>>Perempuan</option>
                        </select>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['jenis_kelamin'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label>Status Perkawinan</label>
                        <select name="status_perkawinan" class="form-control">
                            <option value="">-- Pilih --</option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['Belum Menikah','Menikah','Cerai','Janda','Duda']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <option value="<?php echo e($sp); ?>" <?php echo e(old('status_perkawinan') == $sp ? 'selected' : ''); ?>><?php echo e($sp); ?></option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </select>
                    </div>
                </div>

                
                <hr style="margin:16px 0; border:0; border-top:1px solid #e2e8f0;">
                <h4 style="margin-bottom:14px; font-size:0.95rem; color:#334155;">Data Kelahiran & Kontak</h4>
                <div class="form-row">
                    <div class="form-group">
                        <label>Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" class="form-control" value="<?php echo e(old('tempat_lahir')); ?>">
                    </div>
                    <div class="form-group">
                        <label>Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control" value="<?php echo e(old('tanggal_lahir')); ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>No. Telepon</label>
                        <input type="text" name="no_tlp" class="form-control" value="<?php echo e(old('no_tlp')); ?>" placeholder="cth: 08123456789">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="<?php echo e(old('email')); ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2"><?php echo e(old('alamat')); ?></textarea>
                </div>

                
                <hr style="margin:16px 0; border:0; border-top:1px solid #e2e8f0;">
                <h4 style="margin-bottom:14px; font-size:0.95rem; color:#334155;">Data Keanggotaan Gereja</h4>
                <div class="form-row">
                    <div class="form-group">
                        <label>Tanggal Bergabung</label>
                        <input type="date" name="tanggal_bergabung" class="form-control" value="<?php echo e(old('tanggal_bergabung')); ?>">
                    </div>
                    <div class="form-group">
                        <label>Foto</label>
                        <input type="file" name="foto" class="form-control" accept="image/*">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                            <input type="checkbox" name="status_baptis" value="1"
                                <?php echo e(old('status_baptis') ? 'checked' : ''); ?>> Sudah Baptis
                        </label>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Baptis</label>
                        <input type="date" name="tanggal_baptis" class="form-control" value="<?php echo e(old('tanggal_baptis')); ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                            <input type="checkbox" name="status_sidi" value="1"
                                <?php echo e(old('status_sidi') ? 'checked' : ''); ?>> Sudah Sidi
                        </label>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Sidi</label>
                        <input type="date" name="tanggal_sidi" class="form-control" value="<?php echo e(old('tanggal_sidi')); ?>">
                    </div>
                </div>

                
                <hr style="margin:16px 0; border:0; border-top:1px solid #e2e8f0;">
                <h4 style="margin-bottom:14px; font-size:0.95rem; color:#334155;">Pendidikan & Pekerjaan</h4>
                <div class="form-row">
                    <div class="form-group">
                        <label>Pekerjaan</label>
                        <input type="text" name="pekerjaan" class="form-control" value="<?php echo e(old('pekerjaan')); ?>">
                    </div>
                    <div class="form-group">
                        <label>Pendidikan Terakhir</label>
                        <select name="pendidikan_terakhir" class="form-control">
                            <option value="">-- Pilih --</option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['SD','SMP','SMA/SMK','D3','S1','S2','S3','Lainnya']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pend): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <option value="<?php echo e($pend); ?>" <?php echo e(old('pendidikan_terakhir') == $pend ? 'selected' : ''); ?>><?php echo e($pend); ?></option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </select>
                    </div>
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

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $jemaat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
        <div <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'modal-detail-jemaat-'.e($item->id).''; ?>wire:key="modal-detail-jemaat-<?php echo e($item->id); ?>">
            <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['id' => 'modalDetailJemaat'.e($item->id).'','title' => 'Detail Jemaat: '.e($item->nama).'','maxWidth' => '800px']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'modalDetailJemaat'.e($item->id).'','title' => 'Detail Jemaat: '.e($item->nama).'','maxWidth' => '800px']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                <div class="modal-body" style="padding: 24px;">

                    
                    <div style="display: flex; gap: 16px; align-items: center; margin-bottom: 24px; padding-bottom: 18px; border-bottom: 1px solid #f1f5f9;">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->foto): ?>
                            <img src="<?php echo e(Storage::url($item->foto)); ?>" alt="<?php echo e($item->nama); ?>"
                                style="width: 52px; height: 52px; object-fit: cover; border-radius: 8px; border: 1px solid #e2e8f0;">
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <div style="flex: 1;">
                            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px; flex-wrap: wrap;">
                                <h3 style="margin: 0; font-size: 1.15rem; font-weight: 600; color: #0f172a;"><?php echo e($item->nama); ?></h3>
                                <span class="badge <?php echo e(match($item->status_keanggotaan) {
                                    'Aktif' => 'green',
                                    'Menunggu Verifikasi' => 'yellow',
                                    'Ditolak' => 'red',
                                    'Tidak Aktif' => 'gray',
                                    'Pindah' => 'blue',
                                    'Meninggal' => 'dark',
                                    default => 'gray'
                                }); ?>"><?php echo e($item->status_keanggotaan); ?></span>
                            </div>
                            <div style="font-size: 0.82rem; color: #64748b;">
                                NIK: <span style="font-family: monospace; color: #334155;"><?php if (isset($component)) { $__componentOriginal3c59ca4d47e316cc9ee80020ed553423 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3c59ca4d47e316cc9ee80020ed553423 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.masked-nik','data' => ['nik' => $item->nik]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('masked-nik'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nik' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item->nik)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3c59ca4d47e316cc9ee80020ed553423)): ?>
<?php $attributes = $__attributesOriginal3c59ca4d47e316cc9ee80020ed553423; ?>
<?php unset($__attributesOriginal3c59ca4d47e316cc9ee80020ed553423); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3c59ca4d47e316cc9ee80020ed553423)): ?>
<?php $component = $__componentOriginal3c59ca4d47e316cc9ee80020ed553423; ?>
<?php unset($__componentOriginal3c59ca4d47e316cc9ee80020ed553423); ?>
<?php endif; ?></span> &bull; 
                                Sektor: <?php echo e($item->sektor?->nama_wilayah ?? 'Jemaat Induk'); ?> &bull; 
                                Bergabung: <?php echo e($item->tanggal_bergabung ? $item->tanggal_bergabung->translatedFormat('d F Y') : '-'); ?>

                            </div>
                        </div>
                    </div>

                    
                    <div style="margin-bottom: 22px;">
                        <div style="font-size: 0.75rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 12px; padding-bottom: 6px; border-bottom: 1px solid #f1f5f9;">
                            Identitas Jemaat
                        </div>
                        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px 24px;">
                            <div>
                                <span style="display: block; font-size: 0.76rem; color: #64748b; margin-bottom: 2px;">Jenis Kelamin</span>
                                <span style="font-size: 0.88rem; color: #0f172a; font-weight: 500;">
                                    <?php echo e($item->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'); ?>

                                </span>
                            </div>
                            <div>
                                <span style="display: block; font-size: 0.76rem; color: #64748b; margin-bottom: 2px;">Tempat, Tanggal Lahir</span>
                                <span style="font-size: 0.88rem; color: #0f172a; font-weight: 500;">
                                    <?php echo e($item->tempat_lahir ?? '-'); ?>, <?php echo e($item->tanggal_lahir ? $item->tanggal_lahir->translatedFormat('d F Y') : '-'); ?>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->tanggal_lahir): ?>
                                        <span style="color: #64748b; font-weight: normal;">(<?php echo e(\Carbon\Carbon::parse($item->tanggal_lahir)->age); ?> thn)</span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </span>
                            </div>
                            <div>
                                <span style="display: block; font-size: 0.76rem; color: #64748b; margin-bottom: 2px;">Status Pernikahan</span>
                                <span style="font-size: 0.88rem; color: #0f172a; font-weight: 500;">
                                    <?php echo e($item->status_perkawinan ?? '-'); ?>

                                </span>
                            </div>
                            <div>
                                <span style="display: block; font-size: 0.76rem; color: #64748b; margin-bottom: 2px;">No. Telepon / WA</span>
                                <span style="font-size: 0.88rem; color: #0f172a; font-weight: 500;">
                                    <?php echo e($item->no_tlp ?? '-'); ?>

                                </span>
                            </div>
                            <div>
                                <span style="display: block; font-size: 0.76rem; color: #64748b; margin-bottom: 2px;">Alamat Email</span>
                                <span style="font-size: 0.88rem; color: #0f172a; font-weight: 500;">
                                    <?php echo e($item->email ?? '-'); ?>

                                </span>
                            </div>
                            <div>
                                <span style="display: block; font-size: 0.76rem; color: #64748b; margin-bottom: 2px;">Pekerjaan</span>
                                <span style="font-size: 0.88rem; color: #0f172a; font-weight: 500;">
                                    <?php echo e($item->pekerjaan ?? '-'); ?>

                                </span>
                            </div>
                            <div>
                                <span style="display: block; font-size: 0.76rem; color: #64748b; margin-bottom: 2px;">Pendidikan Terakhir</span>
                                <span style="font-size: 0.88rem; color: #0f172a; font-weight: 500;">
                                    <?php echo e($item->pendidikan_terakhir ?? '-'); ?>

                                </span>
                            </div>
                            <div>
                                <span style="display: block; font-size: 0.76rem; color: #64748b; margin-bottom: 2px;">Alamat Domisili</span>
                                <span style="font-size: 0.88rem; color: #0f172a; font-weight: 500;">
                                    <?php echo e($item->alamat ?? '-'); ?>

                                </span>
                            </div>
                        </div>
                    </div>

                    
                    <div style="margin-bottom: 22px;">
                        <div style="font-size: 0.75rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 12px; padding-bottom: 6px; border-bottom: 1px solid #f1f5f9;">
                            Status Sakramen
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                            <div style="border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 14px;">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                                    <span style="font-size: 0.85rem; font-weight: 600; color: #0f172a;">Pelayanan Baptis</span>
                                    <span class="badge <?php echo e($item->status_baptis ? 'green' : 'gray'); ?>">
                                        <?php echo e($item->status_baptis ? 'Sudah Baptis' : 'Belum Baptis'); ?>

                                    </span>
                                </div>
                                <div style="font-size: 0.8rem; color: #64748b;">
                                    Pelaksanaan: <span style="color: #0f172a; font-weight: 500;"><?php echo e($item->tanggal_baptis ? $item->tanggal_baptis->translatedFormat('d F Y') : '-'); ?></span>
                                </div>
                            </div>

                            <div style="border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 14px;">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                                    <span style="font-size: 0.85rem; font-weight: 600; color: #0f172a;">Peneguhan Sidi</span>
                                    <span class="badge <?php echo e($item->status_sidi ? 'blue' : 'gray'); ?>">
                                        <?php echo e($item->status_sidi ? 'Sudah Sidi' : 'Belum Sidi'); ?>

                                    </span>
                                </div>
                                <div style="font-size: 0.8rem; color: #64748b;">
                                    Pelaksanaan: <span style="color: #0f172a; font-weight: 500;"><?php echo e($item->tanggal_sidi ? $item->tanggal_sidi->translatedFormat('d F Y') : '-'); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    
                    <div style="margin-bottom: 22px;">
                        <div style="font-size: 0.75rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 12px; padding-bottom: 6px; border-bottom: 1px solid #f1f5f9;">
                            Riwayat Sakramen
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->pengajuanSakramen && $item->pengajuanSakramen->count() > 0): ?>
                            <div style="border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden;">
                                <table style="width: 100%; border-collapse: collapse; font-size: 0.82rem;">
                                    <thead>
                                        <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; text-align: left; color: #64748b;">
                                            <th style="padding: 8px 12px; font-weight: 600;">Jenis Sakramen</th>
                                            <th style="padding: 8px 12px; font-weight: 600;">Tgl Pengajuan</th>
                                            <th style="padding: 8px 12px; font-weight: 600;">Tgl Pelaksanaan</th>
                                            <th style="padding: 8px 12px; font-weight: 600;">Tempat</th>
                                            <th style="padding: 8px 12px; font-weight: 600; text-align: center;">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $item->pengajuanSakramen; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sakramen): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                                <td style="padding: 8px 12px; font-weight: 500; color: #0f172a;"><?php echo e($sakramen->jenis_sakramen); ?></td>
                                                <td style="padding: 8px 12px; color: #64748b;"><?php echo e($sakramen->tanggal_pengajuan ? \Carbon\Carbon::parse($sakramen->tanggal_pengajuan)->format('d/m/Y') : '-'); ?></td>
                                                <td style="padding: 8px 12px; color: #0f172a;"><?php echo e($sakramen->tanggal_pelaksanaan ? \Carbon\Carbon::parse($sakramen->tanggal_pelaksanaan)->format('d/m/Y') : '-'); ?></td>
                                                <td style="padding: 8px 12px; color: #64748b;"><?php echo e($sakramen->tempat ?? '-'); ?></td>
                                                <td style="padding: 8px 12px; text-align: center;">
                                                    <span class="badge <?php echo e(match($sakramen->status) {
                                                        'Disetujui' => 'green',
                                                        'Menunggu Verifikasi' => 'yellow',
                                                        'Ditolak' => 'red',
                                                        default => 'gray'
                                                    }); ?>"><?php echo e($sakramen->status); ?></span>
                                                </td>
                                            </tr>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div style="padding: 12px; background: #f8fafc; border: 1px solid #f1f5f9; border-radius: 8px; color: #94a3b8; font-size: 0.82rem; text-align: center;">
                                Tidak ada riwayat sakramen yang tercatat.
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    
                    <div>
                        <div style="font-size: 0.75rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 12px; padding-bottom: 6px; border-bottom: 1px solid #f1f5f9;">
                            Akun Login Jemaat
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->user): ?>
                            <div style="border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 16px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                                <div>
                                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 2px;">
                                        <span class="badge green">Akun Sudah Dibuat</span>
                                        <span style="font-size: 0.88rem; font-weight: 600; color: #0f172a;"><?php echo e($item->user->username); ?></span>
                                    </div>
                                    <div style="font-size: 0.78rem; color: #64748b;">
                                        <?php echo e($item->user->email); ?> &bull; Dibuat: <?php echo e($item->user->created_at ? $item->user->created_at->format('d/m/Y') : '-'); ?>

                                    </div>
                                </div>
                                <span class="badge <?php echo e($item->status_akun === 'Aktif' || $item->status_keanggotaan === 'Aktif' ? 'green' : 'yellow'); ?>">
                                    Status: <?php echo e($item->status_akun ?: 'Aktif'); ?>

                                </span>
                            </div>
                        <?php else: ?>
                            <div style="border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 16px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                                <div>
                                    <div style="font-size: 0.86rem; font-weight: 500; color: #1e293b; margin-bottom: 2px;">
                                        Belum Memiliki Akun
                                    </div>
                                    <div style="font-size: 0.78rem; color: #64748b;">
                                        Jemaat belum memiliki akun login untuk layanan mandiri website.
                                    </div>
                                </div>
                                <button type="button" class="btn-admin-primary"
                                    wire:click="generateAkun(<?php echo e($item->id); ?>)"
                                    wire:confirm="Buatkan akun login website untuk <?php echo e($item->nama); ?>?"
                                    style="padding: 7px 16px; font-size: 0.82rem;">
                                    Buat Akun Jemaat
                                </button>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                </div>

                <div class="modal-footer" style="padding: 14px 24px; border-top: 1px solid #f1f5f9; display: flex; justify-content: flex-end; gap: 8px;">
                    <button type="button" class="btn-admin-secondary" onclick="closeModal(this.closest('.modal-overlay'))">
                        Tutup
                    </button>
                    <button type="button" class="btn-admin-primary" onclick="closeModal(this.closest('.modal-overlay')); openModal('modalEditJemaat<?php echo e($item->id); ?>')">
                        Edit Data Jemaat
                    </button>
                </div>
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

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $jemaat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
        <div <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'modal-edit-jemaat-'.e($item->id).''; ?>wire:key="modal-edit-jemaat-<?php echo e($item->id); ?>">
            <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['id' => 'modalEditJemaat'.e($item->id).'','title' => 'Edit Jemaat: '.e($item->nama).'','icon' => 'fas fa-user-edit','maxWidth' => '800px']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'modalEditJemaat'.e($item->id).'','title' => 'Edit Jemaat: '.e($item->nama).'','icon' => 'fas fa-user-edit','maxWidth' => '800px']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                <form action="<?php echo e(route('admin.jemaat.update', $item)); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <div class="modal-body">
                        <h4 style="margin-bottom:14px; font-size:0.95rem; color:#334155;">Informasi Dasar</h4>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Sektor <span class="required">*</span></label>
                                <select name="id_sektor" class="form-control" required>
                                    <option value="">-- Pilih Sektor --</option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $sektorList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <option value="<?php echo e($s->id); ?>"
                                            <?php echo e(old('id_sektor', $item->id_sektor) == $s->id ? 'selected' : ''); ?>>
                                            <?php echo e($s->nama_wilayah); ?>

                                        </option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </select>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['id_sektor'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <div class="form-group">
                                <label>Status Keanggotaan <span class="required">*</span></label>
                                <select name="status_keanggotaan" class="form-control" required>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['Menunggu Verifikasi','Aktif','Ditolak','Tidak Aktif','Pindah','Meninggal']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <option value="<?php echo e($st); ?>"
                                            <?php echo e(old('status_keanggotaan', $item->status_keanggotaan) == $st ? 'selected' : ''); ?>>
                                            <?php echo e($st); ?>

                                        </option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Nama Lengkap <span class="required">*</span></label>
                                <input type="text" name="nama" class="form-control"
                                    value="<?php echo e(old('nama', $item->nama)); ?>" required>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <div class="form-group">
                                <label>NIK (16 digit)</label>
                                <input type="text" name="nik" class="form-control"
                                    value="<?php echo e(old('nik', $item->nik)); ?>" maxlength="16">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['nik'];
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
                                <label>Jenis Kelamin <span class="required">*</span></label>
                                <select name="jenis_kelamin" class="form-control" required>
                                    <option value="L" <?php echo e(old('jenis_kelamin', $item->jenis_kelamin) == 'L' ? 'selected' : ''); ?>>Laki-laki</option>
                                    <option value="P" <?php echo e(old('jenis_kelamin', $item->jenis_kelamin) == 'P' ? 'selected' : ''); ?>>Perempuan</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Status Perkawinan</label>
                                <select name="status_perkawinan" class="form-control">
                                    <option value="">-- Pilih --</option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['Belum Menikah','Menikah','Cerai','Janda','Duda']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <option value="<?php echo e($sp); ?>"
                                            <?php echo e(old('status_perkawinan', $item->status_perkawinan) == $sp ? 'selected' : ''); ?>>
                                            <?php echo e($sp); ?>

                                        </option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </select>
                            </div>
                        </div>

                        <hr style="margin:16px 0; border:0; border-top:1px solid #e2e8f0;">
                        <h4 style="margin-bottom:14px; font-size:0.95rem; color:#334155;">Data Kelahiran & Kontak</h4>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control"
                                    value="<?php echo e(old('tempat_lahir', $item->tempat_lahir)); ?>">
                            </div>
                            <div class="form-group">
                                <label>Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control"
                                    value="<?php echo e(old('tanggal_lahir', $item->tanggal_lahir?->format('Y-m-d'))); ?>">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>No. Telepon</label>
                                <input type="text" name="no_tlp" class="form-control"
                                    value="<?php echo e(old('no_tlp', $item->no_tlp)); ?>">
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control"
                                    value="<?php echo e(old('email', $item->email)); ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Alamat</label>
                            <textarea name="alamat" class="form-control" rows="2"><?php echo e(old('alamat', $item->alamat)); ?></textarea>
                        </div>

                        <hr style="margin:16px 0; border:0; border-top:1px solid #e2e8f0;">
                        <h4 style="margin-bottom:14px; font-size:0.95rem; color:#334155;">Data Keanggotaan Gereja</h4>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Tanggal Bergabung</label>
                                <input type="date" name="tanggal_bergabung" class="form-control"
                                    value="<?php echo e(old('tanggal_bergabung', $item->tanggal_bergabung?->format('Y-m-d'))); ?>">
                            </div>
                            <div class="form-group">
                                <label>Foto</label>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->foto): ?>
                                    <div style="margin-bottom:8px;">
                                        <img src="<?php echo e(Storage::url($item->foto)); ?>" alt="Foto"
                                            style="width:80px; height:80px; object-fit:cover; border-radius:8px; border:1px solid #e2e8f0;">
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <input type="file" name="foto" class="form-control" accept="image/*">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                                    <input type="checkbox" name="status_baptis" value="1"
                                        <?php echo e(old('status_baptis', $item->status_baptis) ? 'checked' : ''); ?>> Sudah Baptis
                                </label>
                            </div>
                            <div class="form-group">
                                <label>Tanggal Baptis</label>
                                <input type="date" name="tanggal_baptis" class="form-control"
                                    value="<?php echo e(old('tanggal_baptis', $item->tanggal_baptis?->format('Y-m-d'))); ?>">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                                    <input type="checkbox" name="status_sidi" value="1"
                                        <?php echo e(old('status_sidi', $item->status_sidi) ? 'checked' : ''); ?>> Sudah Sidi
                                </label>
                            </div>
                            <div class="form-group">
                                <label>Tanggal Sidi</label>
                                <input type="date" name="tanggal_sidi" class="form-control"
                                    value="<?php echo e(old('tanggal_sidi', $item->tanggal_sidi?->format('Y-m-d'))); ?>">
                            </div>
                        </div>

                        <hr style="margin:16px 0; border:0; border-top:1px solid #e2e8f0;">
                        <h4 style="margin-bottom:14px; font-size:0.95rem; color:#334155;">Pendidikan & Pekerjaan</h4>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Pekerjaan</label>
                                <input type="text" name="pekerjaan" class="form-control"
                                    value="<?php echo e(old('pekerjaan', $item->pekerjaan)); ?>">
                            </div>
                            <div class="form-group">
                                <label>Pendidikan Terakhir</label>
                                <select name="pendidikan_terakhir" class="form-control">
                                    <option value="">-- Pilih --</option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['SD','SMP','SMA/SMK','D3','S1','S2','S3','Lainnya']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pend): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <option value="<?php echo e($pend); ?>"
                                            <?php echo e(old('pendidikan_terakhir', $item->pendidikan_terakhir) == $pend ? 'selected' : ''); ?>>
                                            <?php echo e($pend); ?>

                                        </option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </select>
                            </div>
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
</div>
<?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/livewire/jemaat-list.blade.php ENDPATH**/ ?>