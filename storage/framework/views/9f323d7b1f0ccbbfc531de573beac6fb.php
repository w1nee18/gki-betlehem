<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>

    
    <div class="dash-header-row">
        <div>
            <h2 class="dash-greeting-title"><span>Welcome,</span> <?php echo e(auth()->user()->nama); ?>!</h2>
        </div>
        <div class="dash-header-meta">
            <div class="dash-date-pill-modern">
                <i data-lucide="calendar-days"></i>
                <span><?php echo e(\Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y')); ?></span>
            </div>
        </div>
    </div>

    
    <div class="saas-stats-grid">

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($userRole === 'Admin'): ?>
            <div class="saas-stat-card">
                <div class="saas-icon-box users-bg">
                    <i data-lucide="users"></i>
                </div>
                <div class="saas-stat-info">
                    <span class="saas-stat-label">Total Akun Pengguna</span>
                    <span class="saas-stat-value"><?php echo e(number_format($statistik['total_users'])); ?></span>
                </div>
            </div>
            <div class="saas-stat-card">
                <div class="saas-icon-box" style="background: #e0e7ff; color: #4338ca;">
                    <i data-lucide="shield"></i>
                </div>
                <div class="saas-stat-info">
                    <span class="saas-stat-label">Role Akses Sistem</span>
                    <span class="saas-stat-value"><?php echo e(\App\Models\Role::count()); ?> Role</span>
                </div>
            </div>
            <div class="saas-stat-card">
                <div class="saas-icon-box" style="background: #fef3c7; color: #8C643E;">
                    <i data-lucide="package"></i>
                </div>
                <div class="saas-stat-info">
                    <span class="saas-stat-label">Inventaris Barang</span>
                    <span class="saas-stat-value"><?php echo e(number_format($statistik['total_inventaris'])); ?> Unit</span>
                </div>
            </div>
            <div class="saas-stat-card">
                <div class="saas-icon-box" style="background: #dbeafe; color: #2563eb;">
                    <i data-lucide="boxes"></i>
                </div>
                <div class="saas-stat-info">
                    <span class="saas-stat-label">Kategori Inventaris</span>
                    <span class="saas-stat-value"><?php echo e(\App\Models\KategoriInventaris::count()); ?> Kategori</span>
                </div>
            </div>

        <?php elseif($userRole === 'Bendahara'): ?>
            <div class="saas-stat-card">
                <div class="saas-icon-box" style="background: #d1fae5; color: #059669;">
                    <i data-lucide="wallet"></i>
                </div>
                <div class="saas-stat-info">
                    <span class="saas-stat-label">Saldo Kas Gereja</span>
                    <span class="saas-stat-value" style="color: #059669; font-size: 1.15rem;">Rp <?php echo e(number_format($statistik['saldo_kas'], 0, ',', '.')); ?></span>
                </div>
            </div>
            <div class="saas-stat-card">
                <div class="saas-icon-box" style="background: #dbeafe; color: #2563eb;">
                    <i data-lucide="arrow-down-left"></i>
                </div>
                <div class="saas-stat-info">
                    <span class="saas-stat-label">Total Pemasukan</span>
                    <span class="saas-stat-value" style="color: #2563eb; font-size: 1.15rem;">Rp <?php echo e(number_format($statistik['total_pemasukan'], 0, ',', '.')); ?></span>
                </div>
            </div>
            <div class="saas-stat-card">
                <div class="saas-icon-box" style="background: #fee2e2; color: #dc2626;">
                    <i data-lucide="arrow-up-right"></i>
                </div>
                <div class="saas-stat-info">
                    <span class="saas-stat-label">Total Pengeluaran</span>
                    <span class="saas-stat-value" style="color: #dc2626; font-size: 1.15rem;">Rp <?php echo e(number_format($statistik['total_pengeluaran'], 0, ',', '.')); ?></span>
                </div>
            </div>
            <div class="saas-stat-card">
                <div class="saas-icon-box" style="background: #fef3c7; color: #d97706;">
                    <i data-lucide="tags"></i>
                </div>
                <div class="saas-stat-info">
                    <span class="saas-stat-label">Pos Kategori Kas</span>
                    <span class="saas-stat-value"><?php echo e(\App\Models\KategoriKeuangan::count()); ?> Kategori</span>
                </div>
            </div>

        <?php elseif($userRole === 'Jemaat'): ?>
            <div class="saas-stat-card">
                <div class="saas-icon-box" style="background: #d1fae5; color: #059669;">
                    <i data-lucide="badge-check"></i>
                </div>
                <div class="saas-stat-info">
                    <span class="saas-stat-label">Status Keanggotaan</span>
                    <span class="saas-stat-value" style="font-size: 1rem; color: #059669;"><?php echo e(Auth::user()->jemaat?->status_keanggotaan ?? 'Aktif'); ?></span>
                </div>
            </div>
            <div class="saas-stat-card">
                <div class="saas-icon-box" style="background: #fef3c7; color: #8C643E;">
                    <i data-lucide="file-check-2"></i>
                </div>
                <div class="saas-stat-info">
                    <span class="saas-stat-label">Pengajuan Sakramen</span>
                    <span class="saas-stat-value"><?php echo e($statistik['jemaat_sakramen'] ?? 0); ?> Berkas</span>
                </div>
            </div>
            <div class="saas-stat-card">
                <div class="saas-icon-box" style="background: #ede9fe; color: #7c3aed;">
                    <i data-lucide="file-text"></i>
                </div>
                <div class="saas-stat-info">
                    <span class="saas-stat-label">Surat Keterangan</span>
                    <span class="saas-stat-value"><?php echo e($statistik['jemaat_surat'] ?? 0); ?> Pengajuan</span>
                </div>
            </div>
            <div class="saas-stat-card">
                <div class="saas-icon-box" style="background: #dbeafe; color: #2563eb;">
                    <i data-lucide="calendar-check"></i>
                </div>
                <div class="saas-stat-info">
                    <span class="saas-stat-label">Kegiatan Diikuti</span>
                    <span class="saas-stat-value"><?php echo e($statistik['jemaat_kegiatan'] ?? 0); ?> Kegiatan</span>
                </div>
            </div>

        <?php else: ?> 
            <div class="saas-stat-card">
                <div class="saas-icon-box users-bg">
                    <i data-lucide="user-check"></i>
                </div>
                <div class="saas-stat-info">
                    <span class="saas-stat-label">Total Data Jemaat</span>
                    <span class="saas-stat-value"><?php echo e(number_format($statistik['total_jemaat'])); ?></span>
                </div>
            </div>
            <div class="saas-stat-card">
                <div class="saas-icon-box" style="background: #fef3c7; color: #d97706;">
                    <i data-lucide="file-check-2"></i>
                </div>
                <div class="saas-stat-info">
                    <span class="saas-stat-label">Sakramen Menunggu</span>
                    <span class="saas-stat-value"><?php echo e(number_format($statistik['total_sakramen'])); ?></span>
                </div>
            </div>
            <div class="saas-stat-card">
                <div class="saas-icon-box" style="background: #dbeafe; color: #2563eb;">
                    <i data-lucide="calendar-days"></i>
                </div>
                <div class="saas-stat-info">
                    <span class="saas-stat-label">Jadwal Kebaktian</span>
                    <span class="saas-stat-value"><?php echo e(number_format($statistik['total_kebaktian'])); ?></span>
                </div>
            </div>
            <div class="saas-stat-card">
                <div class="saas-icon-box" style="background: #ede9fe; color: #7c3aed;">
                    <i data-lucide="file-text"></i>
                </div>
                <div class="saas-stat-info">
                    <span class="saas-stat-label">Surat Ket. Menunggu</span>
                    <span class="saas-stat-value"><?php echo e(number_format($statistik['total_surat_pending'])); ?></span>
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($userRole === 'Bendahara'): ?>
    <div class="saas-main-grid">
        
        <div class="saas-panel-card">
            <div class="saas-panel-header">
                <div class="saas-panel-title-wrapper">
                    <div class="saas-panel-header-icon" style="background: #d1fae5; color: #059669;">
                        <i data-lucide="wallet"></i>
                    </div>
                    <div>
                        <h3 class="saas-panel-title">Transaksi Kas Terbaru</h3>
                        <p class="saas-panel-subtitle">5 pencatatan keuangan terakhir</p>
                    </div>
                </div>
                <a href="<?php echo e(route('admin.keuangan.index')); ?>" class="saas-panel-action-btn">
                    Kelola Kas <i data-lucide="arrow-right"></i>
                </a>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($transaksiTerbaru) && $transaksiTerbaru->count() > 0): ?>
                <div class="saas-list-container">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $transaksiTerbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div class="saas-list-row">
                            <div class="saas-dot-wrapper">
                                <div class="saas-list-dot" style="background-color: <?php echo e($trx->jenis_transaksi === 'Pemasukan' ? '#10B981' : '#EF4444'); ?>;"></div>
                            </div>
                            <div class="saas-list-content-wrapper">
                                <div class="saas-list-title" title="<?php echo e($trx->keterangan); ?>"><?php echo e($trx->keterangan); ?></div>
                                <div class="saas-list-meta-info">
                                    <span class="saas-chip-pill"><?php echo e($trx->kategoriKeuangan->nama_kategori ?? 'Umum'); ?></span>
                                    <span>
                                        <i data-lucide="calendar-days"></i>
                                        <?php echo e(\Carbon\Carbon::parse($trx->tanggal_transaksi)->format('d M Y')); ?>

                                    </span>
                                </div>
                            </div>
                            <div style="font-weight: 700; font-size: 0.92rem; color: <?php echo e($trx->jenis_transaksi === 'Pemasukan' ? '#059669' : '#DC2626'); ?>;">
                                <?php echo e($trx->jenis_transaksi === 'Pemasukan' ? '+' : '-'); ?> Rp <?php echo e(number_format($trx->jumlah, 0, ',', '.')); ?>

                            </div>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            <?php else: ?>
                <div class="saas-empty-state">
                    <i data-lucide="inbox"></i>
                    <p>Belum ada catatan transaksi kas.</p>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        
        <div class="saas-panel-card">
            <div class="saas-panel-header">
                <div class="saas-panel-title-wrapper">
                    <div class="saas-panel-header-icon" style="background: #e0e7ff; color: #4338ca;">
                        <i data-lucide="file-spreadsheet"></i>
                    </div>
                    <div>
                        <h3 class="saas-panel-title">Ringkasan Laporan Kas</h3>
                        <p class="saas-panel-subtitle">Akses cepat laporan dan ekspor</p>
                    </div>
                </div>
                <a href="<?php echo e(route('admin.laporan.keuangan')); ?>" class="saas-panel-action-btn">
                    Lihat Laporan <i data-lucide="arrow-right"></i>
                </a>
            </div>

            <div style="padding: 20px; display: flex; flex-direction: column; gap: 16px;">
                <div style="background: #f8fafc; border-radius: 12px; padding: 18px; border: 1px solid #e2e8f0;">
                    <div style="font-size: 0.82rem; color: #64748b; margin-bottom: 6px;">Posisi Saldo Kas Bersih</div>
                    <div style="font-size: 1.5rem; font-weight: 800; color: #059669;">
                        Rp <?php echo e(number_format($statistik['saldo_kas'], 0, ',', '.')); ?>

                    </div>
                </div>

                <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                    <a href="<?php echo e(route('admin.keuangan.index')); ?>" style="flex: 1; min-width: 160px; display: inline-flex; align-items: center; justify-content: center; gap: 8px; background: #8C643E; color: #fff; padding: 12px 18px; border-radius: 10px; text-decoration: none; font-weight: 600; font-size: 0.88rem;">
                        <i data-lucide="plus-circle"></i> Catat Transaksi
                    </a>
                    <a href="<?php echo e(route('admin.laporan.keuangan.pdf')); ?>" target="_blank" style="flex: 1; min-width: 160px; display: inline-flex; align-items: center; justify-content: center; gap: 8px; background: #dc2626; color: #fff; padding: 12px 18px; border-radius: 10px; text-decoration: none; font-weight: 600; font-size: 0.88rem;">
                        <i data-lucide="file-text"></i> Unduh PDF Laporan
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php else: ?>
    <div class="saas-main-grid">
        
        
        <div class="saas-panel-card">
            <div class="saas-panel-header">
                <div class="saas-panel-title-wrapper">
                    <div class="saas-panel-header-icon">
                        <i data-lucide="newspaper"></i>
                    </div>
                    <div>
                        <h3 class="saas-panel-title">Konten Terbaru</h3>
                        <p class="saas-panel-subtitle">5 publikasi terakhir yang ditambahkan</p>
                    </div>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->role->nama_role === 'Sekretaris'): ?>
                    <a href="<?php echo e(route('admin.konten.index')); ?>" class="saas-panel-action-btn">
                        Lihat Semua <i data-lucide="arrow-right"></i>
                    </a>
                <?php else: ?>
                    <a href="<?php echo e(route('informations.news')); ?>" class="saas-panel-action-btn">
                        Lihat Berita <i data-lucide="arrow-right"></i>
                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($kontenTerbaru->count() > 0): ?>
                <div class="saas-list-container">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $kontenTerbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $konten): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div class="saas-list-row">
                            <div class="saas-dot-wrapper">
                                <div class="saas-list-dot" id="dot-konten-<?php echo e($konten->id); ?>"
                                    style="<?php echo e($konten->status == 'aktif' || $konten->status == 'publish' ? 'background-color:#10B981;' : 'background-color:#F59E0B;'); ?>">
                                </div>
                            </div>
                            
                            <div class="saas-list-content-wrapper">
                                <div class="saas-list-title" title="<?php echo e($konten->judul_konten); ?>"><?php echo e($konten->judul_konten); ?></div>
                                <div class="saas-list-meta-info">
                                    <span class="saas-chip-pill"><?php echo e($konten->jenis_konten); ?></span>
                                    <span>
                                        <i data-lucide="calendar-days"></i>
                                        <?php echo e(\Carbon\Carbon::parse($konten->tanggal_konten)->format('d M Y')); ?>

                                    </span>
                                </div>
                            </div>
                            
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->role->nama_role === 'Sekretaris'): ?>
                                <select class="dash-status-select <?php echo e($konten->status == 'aktif' || $konten->status == 'publish' ? 'published' : 'draft'); ?>" 
                                        onchange="window.updateDashboardKontenStatus(this, <?php echo e($konten->id); ?>)"
                                        data-url="<?php echo e(route('admin.konten.updateStatus', $konten->id)); ?>"
                                        data-original-val="<?php echo e($konten->status == 'aktif' || $konten->status == 'publish' ? 'publish' : 'draft'); ?>">
                                    <option value="draft" <?php echo e($konten->status == 'draft' ? 'selected' : ''); ?>>Draft</option>
                                    <option value="publish" <?php echo e($konten->status == 'publish' || $konten->status == 'aktif' ? 'selected' : ''); ?>>Publish</option>
                                </select>
                            <?php else: ?>
                                <span class="dash-status-badge <?php echo e($konten->status == 'aktif' || $konten->status == 'publish' ? 'published' : 'draft'); ?>">
                                    <?php echo e($konten->status == 'aktif' || $konten->status == 'publish' ? 'Published' : 'Draft'); ?>

                                </span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            <?php else: ?>
                <div class="saas-empty-state">
                    <i data-lucide="inbox"></i>
                    <p>Belum ada konten publikasi.</p>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        
        <div class="saas-panel-card">
            
            
            <div class="saas-panel-header">
                <div class="saas-panel-title-wrapper">
                    <div class="saas-panel-header-icon">
                        <i data-lucide="calendar-days"></i>
                    </div>
                    <div>
                        <h3 class="saas-panel-title">Kebaktian Terbaru</h3>
                        <p class="saas-panel-subtitle">Jadwal kebaktian terdekat</p>
                    </div>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->role->nama_role === 'Sekretaris'): ?>
                    <a href="<?php echo e(route('admin.kebaktian.index')); ?>" class="saas-panel-action-btn">
                        Kelola <i data-lucide="arrow-right"></i>
                    </a>
                <?php else: ?>
                    <a href="<?php echo e(route('informations.schedule')); ?>" class="saas-panel-action-btn">
                        Jadwal Lengkap <i data-lucide="arrow-right"></i>
                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($kebaktianTerdekat->count() > 0): ?>
                <div class="saas-list-container">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $kebaktianTerdekat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ibadah): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div class="saas-list-row">
                            <div class="saas-date-badge-pill">
                                <span class="saas-date-day"><?php echo e(\Carbon\Carbon::parse($ibadah->tanggal_kebaktian)->format('d')); ?></span>
                                <span class="saas-date-month"><?php echo e(\Carbon\Carbon::parse($ibadah->tanggal_kebaktian)->format('M')); ?></span>
                            </div>
                            
                            <div class="saas-list-content-wrapper">
                                <div class="saas-list-title" style="font-size: 0.9rem; margin-bottom: 4px;">
                                    <?php echo e($ibadah->kategorial->nama_kategorial ?? 'Ibadah Umum'); ?>

                                </div>
                                <div class="saas-list-meta-info" style="font-size: 0.74rem; gap: 12px;">
                                    <span>
                                        <i data-lucide="map-pin"></i> 
                                        <?php echo e(Str::limit($ibadah->tempat_kebaktian, 20)); ?>

                                    </span>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($ibadah->sektor): ?>
                                        <span class="saas-chip-pill" style="font-size: 0.65rem; padding: 2px 8px;">
                                            <?php echo e(is_object($ibadah->sektor) ? ($ibadah->sektor->nama_wilayah ?? '-') : $ibadah->sektor); ?>

                                        </span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            <?php else: ?>
                <div class="saas-empty-state">
                    <i data-lucide="calendar-x"></i>
                    <p>Belum ada jadwal kebaktian.</p>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        
    </div>

    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?> 

    <?php $__env->startPush('scripts'); ?>
        <script src="<?php echo e(asset('js/admin/dashboard.js')); ?>?v=<?php echo e(time()); ?>"></script>
    <?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/admin/dashboard.blade.php ENDPATH**/ ?>