<div>

    
    <div class="admin-card" style="margin-bottom: 24px; padding: 24px;">

        
        <div style="margin-bottom: 18px;">
            <p style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.7px; color: var(--admin-text-muted); margin: 0;">
                Filter Laporan
            </p>
        </div>

        
        <div style="display: flex; flex-wrap: wrap; gap: 14px; align-items: flex-end;">

            
            <div style="flex: 1; min-width: 170px;" wire:ignore>
                <label style="display:block; margin-bottom:5px; font-size:0.78rem; font-weight:600; color:var(--admin-text-dark);">
                    Tanggal Mulai
                </label>
                <div style="position:relative;">
                    <input
                        id="laporan-date-start"
                        type="text"
                        readonly
                        placeholder="Pilih tanggal mulai..."
                        autocomplete="off"
                        class="search-input-konten"
                        style="padding-left: 36px; padding-right: 34px; cursor: pointer; background: #ffffff; width: 100%; box-sizing: border-box; height: 38px; font-size: 0.82rem;"
                    >
                    
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        style="position:absolute; left:11px; top:50%; transform:translateY(-50%); color:var(--admin-text-muted); pointer-events:none;">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                    
                    <button id="clear-date-start" type="button" onclick="clearDateStart()"
                        style="display:none; position:absolute; right:10px; top:50%; transform:translateY(-50%); background:none; border:none; cursor:pointer; color:var(--admin-text-muted); padding:2px; line-height:1; border-radius:4px; transition:color 0.15s;"
                        onmouseenter="this.style.color='var(--admin-primary)'" onmouseleave="this.style.color='var(--admin-text-muted)'">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>
                </div>
            </div>

            
            <div style="flex-shrink:0; padding-bottom:8px; font-size:0.8rem; font-weight:600; color:var(--admin-text-muted);">
                s.d
            </div>

            
            <div style="flex: 1; min-width: 170px;" wire:ignore>
                <label style="display:block; margin-bottom:5px; font-size:0.78rem; font-weight:600; color:var(--admin-text-dark);">
                    Tanggal Selesai
                </label>
                <div style="position:relative;">
                    <input
                        id="laporan-date-end"
                        type="text"
                        readonly
                        placeholder="Pilih tanggal selesai..."
                        autocomplete="off"
                        class="search-input-konten"
                        style="padding-left: 36px; padding-right: 34px; cursor: pointer; background: #ffffff; width: 100%; box-sizing: border-box; height: 38px; font-size: 0.82rem;"
                    >
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        style="position:absolute; left:11px; top:50%; transform:translateY(-50%); color:var(--admin-text-muted); pointer-events:none;">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                    <button id="clear-date-end" type="button" onclick="clearDateEnd()"
                        style="display:none; position:absolute; right:10px; top:50%; transform:translateY(-50%); background:none; border:none; cursor:pointer; color:var(--admin-text-muted); padding:2px; line-height:1; border-radius:4px; transition:color 0.15s;"
                        onmouseenter="this.style.color='var(--admin-primary)'" onmouseleave="this.style.color='var(--admin-text-muted)'">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>
                </div>
            </div>

            
            <div style="min-width: 150px; flex-shrink: 0;">
                <label style="display:block; margin-bottom:5px; font-size:0.78rem; font-weight:600; color:var(--admin-text-dark);">
                    Sektor
                </label>
                <select
                    wire:model.live="sektorFilter"
                    class="form-select-custom"
                >
                    <option value="ALL">Semua Sektor</option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $this->sektorList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sek): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <option value="<?php echo e($sek['id']); ?>"><?php echo e($sek['nama_wilayah']); ?></option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </select>
            </div>

            
            <div style="flex-shrink: 0;">
                <label style="display:block; margin-bottom:5px; font-size:0.78rem; font-weight:600; color:transparent; user-select:none;">
                    &nbsp;
                </label>
                <a
                    id="btn-cetak-laporan"
                    href="<?php echo e($pdfUrl); ?>"
                    onclick="return confirmCetakPdf(this.href)"
                    class="btn-admin-primary"
                    style="height: 38px; padding: 0 16px; font-size: 0.82rem; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; white-space: nowrap; <?php echo e(!$hasFilter ? 'opacity: 0.5; pointer-events: none; cursor: not-allowed;' : ''); ?>"
                    title="<?php echo e(!$hasFilter ? 'Pilih filter terlebih dahulu' : 'Cetak laporan sesuai filter aktif'); ?>"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 6 2 18 2 18 9"/>
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                        <rect x="6" y="14" width="12" height="8"/>
                    </svg>
                    Cetak
                </a>
            </div>
        </div>

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hasFilter): ?>
            <div style="display:flex; align-items:center; gap:8px; margin-top:16px; padding-top:14px; border-top:1px solid var(--admin-border); flex-wrap:wrap;">
                <span style="font-size:0.72rem; font-weight:700; color:var(--admin-text-muted); text-transform:uppercase; letter-spacing:0.5px; flex-shrink:0;">
                    Filter aktif:
                </span>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dateStart): ?>
                    <span style="background:var(--admin-active-bg); color:var(--admin-primary); padding:3px 10px; border-radius:20px; font-size:0.75rem; font-weight:600; border:1px solid rgba(140,100,62,0.15); display:inline-flex; align-items:center; gap:5px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        Mulai: <?php echo e(\Carbon\Carbon::createFromFormat('Y-m-d', $dateStart)->locale('id')->translatedFormat('d M Y')); ?>

                    </span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dateEnd): ?>
                    <span style="background:var(--admin-active-bg); color:var(--admin-primary); padding:3px 10px; border-radius:20px; font-size:0.75rem; font-weight:600; border:1px solid rgba(140,100,62,0.15); display:inline-flex; align-items:center; gap:5px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        Selesai: <?php echo e(\Carbon\Carbon::createFromFormat('Y-m-d', $dateEnd)->locale('id')->translatedFormat('d M Y')); ?>

                    </span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sektorFilter && $sektorFilter !== ''): ?>
                    <span style="background:#eff6ff; color:#2563eb; padding:3px 10px; border-radius:20px; font-size:0.75rem; font-weight:600; border:1px solid rgba(37,99,235,0.15); display:inline-flex; align-items:center; gap:5px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
                        <?php
                            $sektorLabel = 'Semua Sektor';
                            if ($sektorFilter && $sektorFilter !== 'ALL') {
                                $found = collect($this->sektorList)->firstWhere('id', (int) $sektorFilter);
                                $sektorLabel = $found['nama_wilayah'] ?? $sektorFilter;
                            }
                        ?>
                        <?php echo e($sektorFilter === 'ALL' ? 'Semua Sektor' : $sektorLabel); ?>

                    </span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

        <div style="position: relative; min-height: 250px;">
            
            <div wire:loading.flex class="laporan-loading-overlay">
                <div style="display:flex; flex-direction:column; align-items:center; gap:12px; background:#ffffff; padding:20px 32px; border-radius:14px; border:1px solid var(--admin-border); box-shadow:0 8px 24px rgba(0,0,0,0.06);">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none"
                        stroke="var(--admin-primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        style="animation: laporan-spin 0.8s linear infinite;">
                        <path d="M21 12a9 9 0 1 1-6.219-8.56"/>
                    </svg>
                    <span style="font-size:0.85rem; font-weight:600; color:var(--admin-primary);">Memuat laporan...</span>
                </div>
            </div>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$hasFilter): ?>
        <div class="admin-card">
            <div style="padding: 72px 24px; text-align: center;">
                
                <div style="width: 80px; height: 80px; background: var(--admin-active-bg); border-radius: 20px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 20px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="none"
                        stroke="var(--admin-primary)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                        style="opacity: 0.7;">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <line x1="16" y1="13" x2="8" y2="13"/>
                        <line x1="16" y1="17" x2="8" y2="17"/>
                        <polyline points="10 9 9 9 8 9"/>
                    </svg>
                </div>

                <h3 style="font-size: 1rem; font-weight: 700; color: var(--admin-text-dark); margin: 0 0 8px;">
                    Belum ada laporan ditampilkan
                </h3>
                <p style="font-size: 0.875rem; color: var(--admin-text-muted); margin: 0; max-width: 380px; margin: 0 auto; line-height: 1.6;">
                    Silakan pilih tanggal atau sektor untuk menampilkan laporan kebaktian
                </p>

                
                <div style="display: flex; align-items: center; justify-content: center; gap: 12px; margin-top: 24px; flex-wrap: wrap;">
                    <div style="background: #f8f9fa; border: 1px solid var(--admin-border); border-radius: 10px; padding: 10px 16px; display: inline-flex; align-items: center; gap: 8px; font-size: 0.8rem; color: var(--admin-text-muted);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--admin-primary);"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        Pilih rentang tanggal
                    </div>
                    <span style="color: var(--admin-text-muted); font-size: 0.75rem;">atau</span>
                    <div style="background: #f8f9fa; border: 1px solid var(--admin-border); border-radius: 10px; padding: 10px 16px; display: inline-flex; align-items: center; gap: 8px; font-size: 0.8rem; color: var(--admin-text-muted);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #2563eb;"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
                        Pilih sektor
                    </div>
                </div>
            </div>
        </div>

    
    <?php else: ?>

        
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 24px;" class="laporan-stats-grid">

            
            <div class="saas-stat-card">
                <div class="saas-icon-box kebaktian-bg">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/>
                        <line x1="8" y1="2" x2="8" y2="6"/>
                        <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                </div>
                <div class="saas-stat-info">
                    <div class="saas-stat-label">Total Kebaktian</div>
                    <div class="saas-stat-value" wire:loading.class="stat-blurred">
                        <?php echo e(number_format($stats['total_kebaktian'], 0, ',', '.')); ?>

                    </div>
                </div>
            </div>

            
            <div class="saas-stat-card">
                <div class="saas-icon-box users-bg">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>
                <div class="saas-stat-info">
                    <div class="saas-stat-label">Total Jemaat</div>
                    <div class="saas-stat-value">
                        <?php echo e(number_format($stats['total_jemaat'], 0, ',', '.')); ?>

                    </div>
                </div>
            </div>

            
            <div class="saas-stat-card">
                <div class="saas-icon-box konten-bg">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-banknote">
                        <rect width="20" height="12" x="2" y="6" rx="2"/>
                        <circle cx="12" cy="12" r="2"/>
                        <path d="M6 12h.01M18 12h.01"/>
                    </svg>
                </div>
                <div class="saas-stat-info">
                    <div class="saas-stat-label">Total Persembahan</div>
                    <div class="saas-stat-value" style="font-size: 1.35rem; color: #16a34a;">
                        Rp <?php echo e(number_format($stats['total_persembahan'], 0, ',', '.')); ?>

                    </div>
                </div>
            </div>
        </div>

        
        <div class="admin-card" style="position: relative; overflow: visible;">

            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th style="width:50px; text-align:center;">No</th>
                            <th style="width:155px; text-align:center; white-space:nowrap;">Tanggal</th>
                            <th style="text-align:left;">Kategorial</th>
                            <th style="text-align:left;">Tempat</th>
                            <th style="width:105px; text-align:center;">Sektor</th>
                            <th style="width:85px; text-align:center;">Jemaat</th>
                            <th style="width:175px; text-align:right; padding-right:28px;">Total Persembahan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $kebaktian; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <tr <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'laporan-row-'.e($item->id).''; ?>wire:key="laporan-row-<?php echo e($item->id); ?>">
                                <td style="text-align:center; color:var(--admin-text-muted); font-size:0.82rem;">
                                    <?php echo e($kebaktian->firstItem() + $i); ?>

                                </td>
                                <td style="text-align:center; white-space:nowrap;">
                                    <span style="display:block; font-weight:600; font-size:0.875rem;">
                                        <?php echo e(\Carbon\Carbon::parse($item->tanggal_kebaktian)->locale('id')->translatedFormat('d M Y')); ?>

                                    </span>
                                    <span style="display:block; font-size:0.74rem; color:var(--admin-text-muted); font-weight:400; margin-top:1px;">
                                        <?php echo e(\Carbon\Carbon::parse($item->tanggal_kebaktian)->format('H:i')); ?> WIT
                                    </span>
                                </td>
                                <td style="text-align:left; font-weight:500;">
                                    <?php echo e($item->kategorial?->nama_kategorial ?? '-'); ?>

                                </td>
                                <td style="text-align:left; color:var(--admin-text-muted); font-size:0.875rem;">
                                    <?php echo e($item->tempat_kebaktian ?? '-'); ?>

                                </td>
                                <td style="text-align:center;">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->sektor): ?>
                                        <span style="background:var(--admin-active-bg); color:var(--admin-primary); padding:3px 10px; border-radius:20px; font-size:0.73rem; font-weight:600; white-space:nowrap; border:1px solid rgba(140,100,62,0.15); display:inline-block;">
                                            <?php echo e(is_object($item->sektor) ? ($item->sektor->nama_wilayah ?? '-') : $item->sektor); ?>

                                        </span>
                                    <?php else: ?>
                                        <span style="color:var(--admin-text-muted);">—</span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                                <td style="text-align:center; font-weight:700; font-size:0.9rem;">
                                    <?php echo e(number_format($item->detail?->total_jemaat ?? 0, 0, ',', '.')); ?>

                                </td>
                                <td style="text-align:right; padding-right:28px; font-weight:600; color:#16a34a; font-size:0.875rem;">
                                    Rp <?php echo e(number_format($item->detail?->persembahan ?? 0, 0, ',', '.')); ?>

                                </td>
                            </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <tr>
                                <td colspan="7" style="padding:0;">
                                    <div style="padding:56px 24px; text-align:center;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none"
                                            stroke="#dcd5cc" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                                            style="display:block; margin:0 auto 14px;">
                                            <circle cx="11" cy="11" r="8"/>
                                            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                                        </svg>
                                        <p style="font-size:0.95rem; font-weight:600; color:var(--admin-text-dark); margin:0 0 6px;">
                                            Tidak ada data ditemukan
                                        </p>
                                        <p style="font-size:0.82rem; color:var(--admin-text-muted); margin:0;">
                                            Coba ubah filter tanggal atau sektor
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($kebaktian && $kebaktian->hasPages()): ?>
                <div class="pagination-wrapper">
                    <?php echo e($kebaktian->links('livewire.custom-pagination')); ?>

                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

    
    <style>
        @keyframes laporan-spin {
            from { transform: rotate(0deg); }
            to   { transform: rotate(360deg); }
        }
        .laporan-loading-overlay {
            position: absolute;
            inset: -6px;
            background: rgba(252, 250, 246, 0.72);
            z-index: 100;
            display: none;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
        }
        @media (max-width: 768px) {
            .laporan-stats-grid {
                grid-template-columns: 1fr !important;
            }
        }
        @media (max-width: 640px) {
            .laporan-stats-grid {
                grid-template-columns: 1fr 1fr !important;
            }
        }
    </style>

    
        <?php
        $__scriptKey = '478361328-2';
        ob_start();
    ?>
    <script>
    (function initLaporanPickers() {
        // Cek apakah Flatpickr sudah tersedia
        if (typeof flatpickr === 'undefined') {
            setTimeout(initLaporanPickers, 100);
            return;
        }

        // ── Indonesian locale ──
        const monthsId = [
            'Januari','Februari','Maret','April','Mei','Juni',
            'Juli','Agustus','September','Oktober','November','Desember'
        ];
        const fpLocale = {
            months: {
                shorthand: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agt','Sep','Okt','Nov','Des'],
                longhand:  monthsId,
            },
            weekdays: {
                shorthand: ['Min','Sen','Sel','Rab','Kam','Jum','Sab'],
                longhand:  ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'],
            },
            firstDayOfWeek: 1,
        };

        // ── Format tanggal ke Y-m-d untuk Livewire ──
        function toYmd(date) {
            const y = date.getFullYear();
            const m = String(date.getMonth() + 1).padStart(2, '0');
            const d = String(date.getDate()).padStart(2, '0');
            return `${y}-${m}-${d}`;
        }

        // ── Format tanggal ke display (j F Y) ──
        function toDisplay(date) {
            return `${date.getDate()} ${monthsId[date.getMonth()]} ${date.getFullYear()}`;
        }

        let fpStart, fpEnd;

        // ── Flatpickr: Tanggal Mulai ──
        fpStart = flatpickr('#laporan-date-start', {
            dateFormat: 'j F Y',
            locale: fpLocale,
            disableMobile: true,
            allowInput: false,
            monthSelectorType: 'dropdown',
            onChange(selectedDates, dateStr) {
                const clearBtn = document.getElementById('clear-date-start');
                if (selectedDates.length > 0) {
                    const date = selectedDates[0];
                    $wire.set('dateStart', toYmd(date));
                    if (fpEnd) fpEnd.set('minDate', date);
                    if (clearBtn) clearBtn.style.display = 'flex';
                } else {
                    $wire.set('dateStart', '');
                    if (fpEnd) fpEnd.set('minDate', null);
                    if (clearBtn) clearBtn.style.display = 'none';
                }
            },
        });

        // ── Flatpickr: Tanggal Selesai ──
        fpEnd = flatpickr('#laporan-date-end', {
            dateFormat: 'j F Y',
            locale: fpLocale,
            disableMobile: true,
            allowInput: false,
            monthSelectorType: 'dropdown',
            onChange(selectedDates, dateStr) {
                const clearBtn = document.getElementById('clear-date-end');
                if (selectedDates.length > 0) {
                    const date = selectedDates[0];
                    $wire.set('dateEnd', toYmd(date));
                    if (fpStart) fpStart.set('maxDate', date);
                    if (clearBtn) clearBtn.style.display = 'flex';
                } else {
                    $wire.set('dateEnd', '');
                    if (fpStart) fpStart.set('maxDate', null);
                    if (clearBtn) clearBtn.style.display = 'none';
                }
            },
        });

        // ── Global clear functions ──
        window.clearDateStart = function () {
            if (fpStart) fpStart.clear();
            $wire.set('dateStart', '');
            if (fpEnd) fpEnd.set('minDate', null);
            const btn = document.getElementById('clear-date-start');
            if (btn) btn.style.display = 'none';
        };

        window.clearDateEnd = function () {
            if (fpEnd) fpEnd.clear();
            $wire.set('dateEnd', '');
            if (fpStart) fpStart.set('maxDate', null);
            const btn = document.getElementById('clear-date-end');
            if (btn) btn.style.display = 'none';
        };

    })();
    </script>
        <?php
        $__output = ob_get_clean();

        \Livewire\store($this)->push('scripts', $__output, $__scriptKey)
    ?>

</div>
<?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/livewire/laporan-kebaktian.blade.php ENDPATH**/ ?>