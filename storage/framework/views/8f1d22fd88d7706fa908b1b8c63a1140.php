<div>
    
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; gap: 16px; flex-wrap: wrap;">
        <!-- Form Pencarian (Livewire) -->
        <div style="display:flex; align-items:center; flex:1; max-width:320px; position:relative; margin:0;">
            <input 
                type="text" 
                wire:model.live.debounce.300ms="search" 
                placeholder="Cari kebaktian..." 
                class="search-input-konten"
            >
            <i class="fas fa-search" style="position:absolute; left:14px; top:50%; transform:translateY(-50%); color:#8E877F; font-size:0.875rem;"></i>
        </div>

        <!-- Filter & Tambah Kebaktian -->
        <div style="display:flex; align-items:center; gap:12px;">
            <!-- Dropdown Filter Sektor -->
            <div x-data="{ open: false }" @click.outside="open = false" style="position:relative;">
                <button 
                    type="button" 
                    class="btn-filter-toggle"
                    @click="open = !open"
                    title="Filter Sektor"
                >
                    <!-- Lucide list-filter icon (Modern & Professional) -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-list-filter">
                        <line x1="3" x2="21" y1="6" y2="6"/>
                        <line x1="6" x2="18" y1="12" y2="12"/>
                        <line x1="9" x2="15" y1="18" y2="18"/>
                    </svg>
                </button>

                <!-- Clean Dropdown Menu -->
                <div 
                    class="filter-dropdown-menu"
                    x-show="open"
                    x-transition:enter="transition-enter"
                    x-transition:enter-start="transition-enter-start"
                    x-transition:enter-end="transition-enter-end"
                    x-cloak
                >
                    <div style="padding:6px 0;">
                        <a
                            href="javascript:void(0)"
                            wire:click="selectSektor('')"
                            @click="open = false"
                            class="filter-item <?php echo e(!$sektorFilter ? 'filter-active' : ''); ?>"
                        >
                            Semua Sektor
                        </a>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $sektorList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sek): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <a
                                href="javascript:void(0)"
                                wire:click="selectSektor('<?php echo e($sek->id); ?>')"
                                @click="open = false"
                                class="filter-item <?php echo e($sektorFilter == $sek->id ? 'filter-active' : ''); ?>"
                            >
                                <?php echo e($sek->nama_wilayah); ?>

                            </a>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>
            </div>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Auth::user()->role->nama_role === 'Sekretaris'): ?>
                <button type="button" class="btn-admin-primary" id="btnTambahKebaktian" onclick="openModal('modalTambahKebaktian')" style="height:36px; padding: 0 12px; font-size: 0.85rem; display:inline-flex; align-items:center; gap:6px;">
                    <i class="fas fa-plus"></i> Tambah Kebaktian
                </button>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    
    <div class="admin-card">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 50px; text-align: center;">No</th>
                        <th style="width: 135px; text-align: center; white-space: nowrap;">Tanggal</th>
                        <th style="text-align: left;">Nama / Jenis Kebaktian</th>
                        <th style="text-align: left;">Tempat &amp; Sektor</th>
                        <th style="width: 100px; text-align: center;">Status</th>
                        <th style="width: 125px; text-align: right;">Persembahan</th>
                        <th style="width: 130px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $kebaktian; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <tr <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'kebaktian-row-'.e($item->id).''; ?>wire:key="kebaktian-row-<?php echo e($item->id); ?>">
                            <td style="text-align: center;"><?php echo e($kebaktian->firstItem() + $i); ?></td>
                            <td style="text-align: center;"><?php echo e(\Carbon\Carbon::parse($item->tanggal_kebaktian)->format('d M Y H:i')); ?></td>
                            <td style="text-align: left;">
                                <div style="font-weight: 600; color: #1e293b;">
                                    <?php echo e($item->nama_kebaktian ?: ($item->jenis_kebaktian ?: ($item->kategorial->nama_kategorial ?? 'Kebaktian'))); ?>

                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->kategorial || $item->jenis_kebaktian): ?>
                                    <div style="font-size: 0.75rem; color: #64748b;">
                                        <?php echo e($item->kategorial->nama_kategorial ?? ''); ?> <?php echo e($item->jenis_kebaktian ? '• ' . $item->jenis_kebaktian : ''); ?>

                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td style="text-align: left;">
                                <div><?php echo e($item->tempat_kebaktian); ?></div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->sektor): ?>
                                    <div style="font-size: 0.75rem; color: #64748b;">Sektor <?php echo e($item->sektor->nama_wilayah); ?></div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td style="text-align: center;">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($item->status ?? 'Terjadwal') === 'Selesai'): ?>
                                    <span style="display:inline-block; padding:3px 8px; border-radius:4px; font-size:0.75rem; font-weight:600; background:#dcfce7; color:#15803d;">
                                        Selesai
                                    </span>
                                <?php else: ?>
                                    <div style="display:inline-flex; flex-direction:column; align-items:center; gap:4px;">
                                        <span style="display:inline-block; padding:2px 6px; border-radius:4px; font-size:0.72rem; font-weight:600; background:#fef3c7; color:#b45309;">
                                            Terjadwal
                                        </span>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Auth::user()->role->nama_role === 'Sekretaris'): ?>
                                            <button type="button" wire:click="updateStatus(<?php echo e($item->id); ?>, 'Selesai')"
                                                style="border:1px solid #bbf7d0; background:#f0fdf4; color:#15803d; border-radius:4px; font-size:0.7rem; padding:2px 6px; cursor:pointer;"
                                                title="Ubah status menjadi Selesai">
                                                <i class="fas fa-check"></i> Selesai
                                            </button>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td style="text-align: right; font-weight: 600; color: #15803d;">
                                Rp <?php echo e(number_format($item->total_persembahan, 0, ',', '.')); ?>

                            </td>
                            <td class="action-cell" style="text-align: center;">
                                <button type="button" class="btn-sm btn-read"
                                    onclick="openModal('modalShowKebaktian<?php echo e($item->id); ?>')" title="Detail Kebaktian">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Auth::user()->role->nama_role === 'Sekretaris'): ?>
                                    <button type="button" class="btn-sm btn-edit"
                                        onclick="openModal('modalEditKebaktian<?php echo e($item->id); ?>')" title="Edit Kebaktian">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <form action="<?php echo e(route('admin.kebaktian.destroy', $item)); ?>" method="POST"
                                        style="display:inline;">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button type="button" class="btn-sm btn-delete"
                                            onclick="confirmDelete(this.closest('form'))" title="Hapus Kebaktian"><i class="fas fa-trash"></i></button>
                                    </form>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data kebaktian.</td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="pagination-wrapper">
            <?php echo e($kebaktian->links('livewire.custom-pagination')); ?>

        </div>
    </div>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $kebaktian; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
        <div <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'modal-edit-kebaktian-'.e($item->id).''; ?>wire:key="modal-edit-kebaktian-<?php echo e($item->id); ?>">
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
                                <label>Nama Kebaktian <span class="required">*</span></label>
                                <input type="text" name="nama_kebaktian" class="form-control"
                                    value="<?php echo e(old('nama_kebaktian', $item->nama_kebaktian ?: ($item->jenis_kebaktian ?: ''))); ?>"
                                    placeholder="cth: Kebaktian Minggu Pagi / HUT PW" required>
                            </div>
                            <div class="form-group">
                                <label>Status Kebaktian <span class="required">*</span></label>
                                <select name="status" class="form-control" required>
                                    <option value="Terjadwal" <?php echo e(old('status', $item->status ?? 'Terjadwal') == 'Terjadwal' ? 'selected' : ''); ?>>Terjadwal</option>
                                    <option value="Selesai" <?php echo e(old('status', $item->status) == 'Selesai' ? 'selected' : ''); ?>>Selesai</option>
                                </select>
                            </div>
                        </div>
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
                        <?php
                            $currentJemaatName = $item->jemaatTuanRumah ? ($item->jemaatTuanRumah->nama . ' (' . ($item->jemaatTuanRumah->sektor?->nama_wilayah ?? '-') . ')') : '';
                        ?>
                        <div class="form-group">
                            <label>Jemaat Tuan Rumah (Opsional)</label>
                            <div class="gki-autocomplete" data-type="jemaat">
                                <div class="gki-autocomplete-wrap">
                                    <i class="fas fa-search gki-autocomplete-icon"></i>
                                    <input type="text" 
                                           class="form-control gki-autocomplete-input" 
                                           placeholder="Ketik nama jemaat atau sektor (cth: Edwin / Galilea)..." 
                                           autocomplete="off"
                                           value="<?php echo e($currentJemaatName); ?>">
                                    <button type="button" class="gki-autocomplete-clear" title="Hapus pilihan" style="<?php echo e($currentJemaatName ? 'display:flex;' : 'display:none;'); ?>"><i class="fas fa-times"></i></button>
                                </div>
                                <input type="hidden" name="id_jemaat" class="gki-autocomplete-hidden-id" value="<?php echo e(old('id_jemaat', $item->id_jemaat)); ?>">
                                <div class="gki-autocomplete-dropdown"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Jenis Kebaktian</label>
                            <input type="text" name="jenis_kebaktian" class="form-control"
                                value="<?php echo e(old('jenis_kebaktian', $item->jenis_kebaktian)); ?>"
                                placeholder="cth: Kebaktian Minggu, Kebaktian Pemuda, Kebaktian Anak">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Tempat Kebaktian <span class="required">*</span></label>
                                <input type="text" name="tempat_kebaktian" class="form-control"
                                    value="<?php echo e(old('tempat_kebaktian', $item->tempat_kebaktian)); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Sektor</label>
                                <select name="id_sektor" class="form-control">
                                    <option value="">-- Pilih Sektor --</option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $sektorList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <option value="<?php echo e($s->id); ?>"
                                            <?php echo e(old('id_sektor', $item->id_sektor) == $s->id ? 'selected' : ''); ?>>
                                            <?php echo e($s->nama_wilayah); ?>

                                        </option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </select>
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
                                <?php echo $__env->make('admin.kebaktian.partials.petugas-row', [
                                    'idx' => $idx,
                                    'pt' => $pt,
                                    'showRemoveButton' => $idx > 0
                                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->petugasKebaktian->count() == 0): ?>
                                <?php echo $__env->make('admin.kebaktian.partials.petugas-row', [
                                    'idx' => 0,
                                    'showRemoveButton' => false
                                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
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
        </div>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $kebaktian; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
        <div <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'modal-show-kebaktian-'.e($item->id).''; ?>wire:key="modal-show-kebaktian-<?php echo e($item->id); ?>">
            <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['id' => 'modalShowKebaktian'.e($item->id).'','title' => 'Detail Jadwal Kebaktian','icon' => 'fas fa-info-circle','maxWidth' => '600px']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'modalShowKebaktian'.e($item->id).'','title' => 'Detail Jadwal Kebaktian','icon' => 'fas fa-info-circle','maxWidth' => '600px']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

                <div class="modal-body" style="padding: 24px; color: #1e293b; text-align: left;">
                    
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                        <div>
                            <span style="display:block; font-size:0.75rem; font-weight:600; text-transform:uppercase; color:#64748b; margin-bottom:6px; letter-spacing:0.5px;">Nama Kebaktian</span>
                            <span style="font-size:0.95rem; font-weight:700; color:#1e293b;">
                                <?php echo e($item->nama_kebaktian ?: ($item->jenis_kebaktian ?: 'Kebaktian Jemaat')); ?>

                            </span>
                        </div>
                        <div>
                            <span style="display:block; font-size:0.75rem; font-weight:600; text-transform:uppercase; color:#64748b; margin-bottom:6px; letter-spacing:0.5px;">Status Kebaktian</span>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($item->status ?? 'Terjadwal') === 'Selesai'): ?>
                                <span style="display:inline-block; padding:3px 8px; border-radius:4px; font-size:0.75rem; font-weight:600; background:#dcfce7; color:#15803d;">
                                    Selesai
                                </span>
                            <?php else: ?>
                                <span style="display:inline-block; padding:3px 8px; border-radius:4px; font-size:0.75rem; font-weight:600; background:#fef3c7; color:#b45309;">
                                    Terjadwal
                                </span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; border-top: 1px solid #f1f5f9; padding-top: 16px;">
                        <div>
                            <span style="display:block; font-size:0.75rem; font-weight:600; text-transform:uppercase; color:#64748b; margin-bottom:6px; letter-spacing:0.5px;">Tanggal Kebaktian</span>
                            <span style="font-size:0.925rem; font-weight:600; color:#1e293b;">
                                <?php echo e(\Carbon\Carbon::parse($item->tanggal_kebaktian)->format('d M Y, H:i')); ?> WIT
                            </span>
                        </div>
                        <div>
                            <span style="display:block; font-size:0.75rem; font-weight:600; text-transform:uppercase; color:#64748b; margin-bottom:6px; letter-spacing:0.5px;">Kategorial / Unsur</span>
                            <span style="font-size:0.925rem; font-weight:600; color:#1e293b;">
                                <?php echo e($item->kategorial->nama_kategorial ?? '-'); ?>

                            </span>
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; border-top: 1px solid #f1f5f9; padding-top: 16px;">
                        <div>
                            <span style="display:block; font-size:0.75rem; font-weight:600; text-transform:uppercase; color:#64748b; margin-bottom:6px; letter-spacing:0.5px;">Jenis Kebaktian</span>
                            <span style="font-size:0.925rem; font-weight:600; color:#1e293b;">
                                <?php echo e($item->jenis_kebaktian ?? '-'); ?>

                            </span>
                        </div>
                        <div>
                            <span style="display:block; font-size:0.75rem; font-weight:600; text-transform:uppercase; color:#64748b; margin-bottom:6px; letter-spacing:0.5px;">Tuan Rumah</span>
                            <span style="font-size:0.925rem; font-weight:600; color:#1e293b;">
                                <?php echo e($item->jemaatTuanRumah->nama ?? '-'); ?>

                            </span>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; border-top: 1px solid #f1f5f9; padding-top: 16px;">
                        <div>
                            <span style="display:block; font-size:0.75rem; font-weight:600; text-transform:uppercase; color:#64748b; margin-bottom:6px; letter-spacing:0.5px;">Tempat Kebaktian</span>
                            <span style="font-size:0.925rem; font-weight:600; color:#1e293b;">
                                <?php echo e($item->tempat_kebaktian); ?>

                            </span>
                        </div>
                        <div>
                            <span style="display:block; font-size:0.75rem; font-weight:600; text-transform:uppercase; color:#64748b; margin-bottom:6px; letter-spacing:0.5px;">Sektor Pelayanan</span>
                            <span style="font-size:0.925rem; font-weight:600; color:#1e293b;">
                                <?php echo e($item->sektor?->nama_wilayah ? 'Sektor ' . $item->sektor->nama_wilayah : '-'); ?>

                            </span>
                        </div>
                    </div>

                    <div style="margin-bottom: 24px; border-top: 1px solid #f1f5f9; padding-top: 16px;">
                        <span style="display:block; font-size:0.75rem; font-weight:600; text-transform:uppercase; color:#64748b; margin-bottom:6px; letter-spacing:0.5px;">Deskripsi / Keterangan</span>
                        <div style="font-size:0.875rem; line-height:1.6; color:#334155; border-left:3px solid var(--admin-primary); padding-left:12px; margin:0; background:#fdfbf9; padding-top:6px; padding-bottom:6px; padding-right:12px; border-radius:0 6px 6px 0;">
                            <?php echo e($item->deskripsi ?? 'Tidak ada keterangan tambahan.'); ?>

                        </div>
                    </div>

                    
                    <div style="border-top: 1px solid #f1f5f9; padding-top: 20px; margin-bottom: 24px;">
                        <h4 style="margin:0 0 12px 0; font-size:0.8rem; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Kehadiran &amp; Persembahan</h4>
                        
                        <?php $detail = $item->detail; ?>
                        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; text-align: center; margin-bottom: 16px;">
                            <div style="background:#ffffff; padding:10px; border-radius:8px; border:1px solid #e2e8f0;">
                                <span style="display:block; font-size:0.7rem; font-weight:600; color:#64748b; text-transform:uppercase; margin-bottom:4px;">Pria</span>
                                <span style="font-size:1.1rem; font-weight:700; color:#1e293b;"><?php echo e($detail->jumlah_pria ?? 0); ?></span>
                            </div>
                            <div style="background:#ffffff; padding:10px; border-radius:8px; border:1px solid #e2e8f0;">
                                <span style="display:block; font-size:0.7rem; font-weight:600; color:#64748b; text-transform:uppercase; margin-bottom:4px;">Wanita</span>
                                <span style="font-size:1.1rem; font-weight:700; color:#1e293b;"><?php echo e($detail->jumlah_wanita ?? 0); ?></span>
                            </div>
                            <div style="background:#ffffff; padding:10px; border-radius:8px; border:1px solid #e2e8f0;">
                                <span style="display:block; font-size:0.7rem; font-weight:600; color:#64748b; text-transform:uppercase; margin-bottom:4px;">Anak</span>
                                <span style="font-size:1.1rem; font-weight:700; color:#1e293b;"><?php echo e($detail->jumlah_anak ?? 0); ?></span>
                            </div>
                            <div style="background:#f8fafc; padding:10px; border-radius:8px; border:1px solid #e2e8f0;">
                                <span style="display:block; font-size:0.7rem; font-weight:700; color:#475569; text-transform:uppercase; margin-bottom:4px;">Total</span>
                                <span style="font-size:1.1rem; font-weight:700; color:#0f172a;"><?php echo e($detail->total_jemaat ?? 0); ?></span>
                            </div>
                        </div>

                        <div style="background:#f8fafc; border:1px solid #e2e8f0; padding:12px 18px; border-radius:8px;">
                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                <span style="font-size:0.875rem; font-weight:600; color:#475569;">
                                    <i class="fas fa-money-bill-wave" style="margin-right:8px; color:#94a3b8;"></i>Total Persembahan
                                </span>
                                <span style="font-size:1.1rem; font-weight:700; color:var(--admin-primary);">
                                    Rp <?php echo e(number_format($item->total_persembahan, 0, ',', '.')); ?>

                                </span>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->keuangan && $item->keuangan->count() > 0): ?>
                                <div style="margin-top:10px; padding-top:8px; border-top:1px dashed #cbd5e1; font-size:0.8rem;">
                                    <span style="font-weight:600; color:#64748b; display:block; margin-bottom:4px;">Catatan Bendahara:</span>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $item->keuangan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kTrx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <div style="display:flex; justify-content:space-between; color:#334155; padding:2px 0;">
                                            <span><?php echo e($kTrx->kategoriKeuangan->nama_kategori ?? 'Persembahan'); ?></span>
                                            <span style="font-weight:600;">Rp <?php echo e(number_format($kTrx->jumlah, 0, ',', '.')); ?></span>
                                        </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>

                    
                    <div style="border-top: 1px solid #f1f5f9; padding-top: 20px;">
                        <h4 style="margin:0 0 12px 0; font-size:0.8rem; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Petugas Pelayanan</h4>
                        
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->petugasKebaktian && $item->petugasKebaktian->count() > 0): ?>
                            <div style="display:flex; flex-direction:column; gap:4px;">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $item->petugasKebaktian; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #f1f5f9; padding:8px 0;">
                                        <span style="font-size:0.875rem; font-weight:500; color:#334155;">
                                            <?php echo e($pt->id_phmj ? ($pt->phmj->nama ?? '-') : $pt->nama_petugas); ?>

                                            <small style="color:#94a3b8; margin-left:6px; font-weight:400;">
                                                (<?php echo e($pt->id_phmj ? 'PHMJ' : 'Non-PHMJ'); ?>)
                                            </small>
                                        </span>
                                        <span style="font-size:0.75rem; font-weight:600; color:var(--admin-primary); background:#fdfbf9; border:1px solid rgba(140, 100, 62, 0.1); padding:4px 10px; border-radius:6px; text-transform:uppercase;">
                                            <?php echo e($pt->pelayanan); ?>

                                        </span>
                                    </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>
                        <?php else: ?>
                            <div style="text-align:center; padding:16px; background:#f8fafc; border-radius:8px; color:#94a3b8; font-size:0.85rem;">
                                Belum ada data petugas pelayanan.
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                </div>
                <div class="modal-footer" style="background:#fafafa; border-top:1px solid #f1f5f9; padding:12px 24px;">
                    <button type="button" class="btn-admin-secondary" onclick="closeModal('modalShowKebaktian<?php echo e($item->id); ?>')" style="margin:0;">
                        Tutup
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

    <?php
        $gkiJemaatJson = ($jemaatList ?? collect())->map(function ($j) {
            return [
                'id' => $j->id,
                'nama' => $j->nama,
                'sektor' => $j->sektor?->nama_wilayah ?? 'Tanpa Sektor',
            ];
        })->values();

        $gkiPhmjJson = ($phmjList ?? collect())->map(function ($p) {
            return [
                'id' => $p->id,
                'nama' => $p->nama,
                'jabatan' => $p->jabatan?->nama_jabatan ?? 'PHMJ',
            ];
        })->values();
    ?>

    <script>
        window.GKI_DATA = {
            jemaat: <?php echo json_encode($gkiJemaatJson); ?>,
            phmj: <?php echo json_encode($gkiPhmjJson); ?>

        };
        if (typeof window.initGkiAutocompletes === 'function') {
            window.initGkiAutocompletes();
        }
    </script>
</div>
<?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/livewire/kebaktian-list.blade.php ENDPATH**/ ?>