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
        
        <div class="saas-stat-card">
            <div class="saas-icon-box users-bg">
                <i data-lucide="users"></i>
            </div>
            <div class="saas-stat-info">
                <span class="saas-stat-label">Total Pengguna</span>
                <span class="saas-stat-value"><?php echo e(number_format($statistik['total_users'])); ?></span>
            </div>
        </div>

        
        <div class="saas-stat-card">
            <div class="saas-icon-box konten-bg">
                <i data-lucide="newspaper"></i>
            </div>
            <div class="saas-stat-info">
                <span class="saas-stat-label">Publikasi Konten</span>
                <span class="saas-stat-value"><?php echo e(number_format($statistik['total_konten'])); ?></span>
            </div>
        </div>

        
        <div class="saas-stat-card">
            <div class="saas-icon-box kebaktian-bg">
                <i data-lucide="calendar-days"></i>
            </div>
            <div class="saas-stat-info">
                <span class="saas-stat-label">Jadwal Kebaktian</span>
                <span class="saas-stat-value"><?php echo e(number_format($statistik['total_kebaktian'])); ?></span>
            </div>
        </div>

        
        <div class="saas-stat-card">
            <div class="saas-icon-box phmj-bg">
                <i data-lucide="contact"></i>
            </div>
            <div class="saas-stat-info">
                <span class="saas-stat-label">Anggota PHMJ</span>
                <span class="saas-stat-value"><?php echo e(number_format($statistik['total_phmj'])); ?></span>
            </div>
        </div>
    </div>

    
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
                <a href="<?php echo e(route('admin.konten.index')); ?>" class="saas-panel-action-btn">
                    Lihat Semua <i data-lucide="arrow-right"></i>
                </a>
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
                                        onchange="updateDashboardKontenStatus(this, <?php echo e($konten->id); ?>)"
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
                <a href="<?php echo e(route('admin.kebaktian.index')); ?>" class="saas-panel-action-btn">
                    Kelola <i data-lucide="arrow-right"></i>
                </a>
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
                                            <?php echo e($ibadah->sektor); ?>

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

    <script>
        function updateDashboardKontenStatus(selectElement, id) {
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
                    selectElement.classList.remove('published', 'draft');
                    const dotElement = document.getElementById(`dot-konten-${id}`);
                    
                    if (data.status === 'publish') {
                        selectElement.classList.add('published');
                        if (dotElement) {
                            dotElement.style.backgroundColor = '#10B981';
                        }
                    } else {
                        selectElement.classList.add('draft');
                        if (dotElement) {
                            dotElement.style.backgroundColor = '#F59E0B';
                        }
                    }
                    
                    selectElement.setAttribute('data-original-val', data.status);
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: data.message,
                        confirmButtonColor: '#8C643E',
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
                    confirmButtonColor: '#8C643E'
                });
            });
        }
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>