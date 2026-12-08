<?php $__env->startSection('title', 'Manajemen Keuangan'); ?>
<?php $__env->startSection('content'); ?>
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 class="page-greeting" style="margin-bottom: 4px;">Manajemen Keuangan Gereja</h2>
        <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Pencatatan dan pemantauan transaksi kas pemasukan dan pengeluaran gereja</p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="<?php echo e(route('admin.kategori-keuangan.index')); ?>" class="btn-admin-secondary" style="padding: 9px 16px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; color: #334155; background: #fff;">
            <i class="fas fa-tags"></i> Kategori Keuangan
        </a>
        <button type="button" class="btn-admin-primary" onclick="openModal('modalTambahTransaksi')" style="padding: 9px 18px; font-size: 0.88rem; display: inline-flex; align-items: center; gap: 8px; border-radius: 8px; background: #8C643E; color: #fff; border: none; cursor: pointer;">
            <i class="fas fa-plus"></i> Catat Transaksi
        </button>
    </div>
</div>


<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div style="background: #ffffff; padding: 20px; border-radius: 12px; border-left: 4px solid #10b981; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.85rem; color: #64748b; font-weight: 500; margin-bottom: 6px;">Total Pemasukan (Filter Aktif)</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #059669;">
            Rp <?php echo e(number_format($totalPemasukan, 0, ',', '.')); ?>

        </div>
    </div>
    <div style="background: #ffffff; padding: 20px; border-radius: 12px; border-left: 4px solid #ef4444; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.85rem; color: #64748b; font-weight: 500; margin-bottom: 6px;">Total Pengeluaran (Filter Aktif)</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #dc2626;">
            Rp <?php echo e(number_format($totalPengeluaran, 0, ',', '.')); ?>

        </div>
    </div>
    <div style="background: #ffffff; padding: 20px; border-radius: 12px; border-left: 4px solid #8C643E; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.85rem; color: #64748b; font-weight: 500; margin-bottom: 6px;">Saldo Bersih</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: <?php echo e($saldo >= 0 ? '#8C643E' : '#dc2626'); ?>;">
            Rp <?php echo e(number_format($saldo, 0, ',', '.')); ?>

        </div>
    </div>
</div>


<div class="admin-card" style="margin-bottom: 20px; padding: 18px 20px;">
    <form method="GET" action="<?php echo e(route('admin.keuangan.index')); ?>" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end;">
        <div>
            <label style="display: block; font-size: 0.8rem; color: #64748b; font-weight: 600; margin-bottom: 4px;">Pencarian:</label>
            <input type="text" name="q" value="<?php echo e($search); ?>" class="form-control" placeholder="Cari keterangan..." style="height: 36px; padding: 4px 12px; font-size: 0.85rem; width: 180px;">
        </div>

        <div>
            <label style="display: block; font-size: 0.8rem; color: #64748b; font-weight: 600; margin-bottom: 4px;">Bulan:</label>
            <select name="bulan" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem;" onchange="this.form.submit()">
                <option value="">Semua Bulan</option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = range(1, 12); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <option value="<?php echo e(sprintf('%02d', $m)); ?>" <?php echo e($bulan == sprintf('%02d', $m) ? 'selected' : ''); ?>>
                        <?php echo e(\Carbon\Carbon::create(2026, $m, 1)->translatedFormat('F')); ?>

                    </option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </select>
        </div>

        <div>
            <label style="display: block; font-size: 0.8rem; color: #64748b; font-weight: 600; margin-bottom: 4px;">Tahun:</label>
            <select name="tahun" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem;" onchange="this.form.submit()">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $tahunList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $y): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <option value="<?php echo e($y); ?>" <?php echo e($tahun == $y ? 'selected' : ''); ?>><?php echo e($y); ?></option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </select>
        </div>

        <div>
            <label style="display: block; font-size: 0.8rem; color: #64748b; font-weight: 600; margin-bottom: 4px;">Jenis:</label>
            <select name="jenis" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem;" onchange="this.form.submit()">
                <option value="">Semua Jenis</option>
                <option value="Pemasukan" <?php echo e($jenis == 'Pemasukan' ? 'selected' : ''); ?>>Pemasukan</option>
                <option value="Pengeluaran" <?php echo e($jenis == 'Pengeluaran' ? 'selected' : ''); ?>>Pengeluaran</option>
            </select>
        </div>

        <div>
            <label style="display: block; font-size: 0.8rem; color: #64748b; font-weight: 600; margin-bottom: 4px;">Kategori:</label>
            <select name="id_kategori" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem; max-width: 180px;" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $kategoriList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <option value="<?php echo e($k->id); ?>" <?php echo e($kategoriId == $k->id ? 'selected' : ''); ?>>
                        [<?php echo e($k->jenis); ?>] <?php echo e($k->nama_kategori); ?>

                    </option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </select>
        </div>

        <div>
            <label style="display: block; font-size: 0.8rem; color: #64748b; font-weight: 600; margin-bottom: 4px;">Kebaktian:</label>
            <select name="id_kebaktian" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem; max-width: 190px;" onchange="this.form.submit()">
                <option value="">Semua Kebaktian</option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $kebaktianList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <option value="<?php echo e($kb->id); ?>" <?php echo e($kebaktianId == $kb->id ? 'selected' : ''); ?>>
                        <?php echo e($kb->tanggal_kebaktian->format('d/m/Y')); ?> &bull; <?php echo e($kb->judul); ?>

                    </option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </select>
        </div>

        <div>
            <button type="submit" class="btn-admin-primary" style="height: 36px; padding: 0 14px; font-size: 0.85rem; border-radius: 6px;">
                <i class="fas fa-filter"></i> Filter
            </button>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($bulan || $tahun || $jenis || $kategoriId || $kebaktianId || $search): ?>
                <a href="<?php echo e(route('admin.keuangan.index')); ?>" style="color: #64748b; font-size: 0.85rem; text-decoration: none; padding: 7px 12px; background: #f1f5f9; border-radius: 6px; margin-left: 6px; display: inline-block;">
                    Reset
                </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </form>
</div>


<div class="admin-card">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 45px; text-align: center;">No</th>
                    <th style="width: 95px;">Tanggal</th>
                    <th style="width: 100px; text-align: center;">Jenis</th>
                    <th style="width: 160px;">Kategori</th>
                    <th style="width: 180px;">Kebaktian Terkait</th>
                    <th>Keterangan</th>
                    <th style="width: 130px; text-align: right;">Jumlah</th>
                    <th style="width: 70px; text-align: center;">Bukti</th>
                    <th style="width: 110px;">Pencatat</th>
                    <th style="width: 85px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $transaksi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr>
                        <td style="text-align: center;"><?php echo e($transaksi->firstItem() + $i); ?></td>
                        <td style="font-size: 0.86rem; color: #334155;">
                            <?php echo e(\Carbon\Carbon::parse($item->tanggal_transaksi)->format('d/m/Y')); ?>

                        </td>
                        <td style="text-align: center;">
                            <span class="badge <?php echo e($item->jenis_transaksi == 'Pemasukan' ? 'green' : 'red'); ?>">
                                <?php echo e($item->jenis_transaksi); ?>

                            </span>
                        </td>
                        <td style="font-weight: 500; font-size: 0.88rem; color: #1e293b;">
                            <?php echo e($item->kategoriKeuangan->nama_kategori ?? '-'); ?>

                        </td>
                        <td style="font-size: 0.84rem; color: #475569;">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->kebaktian): ?>
                                <div style="font-weight: 600; color: #0f172a;"><?php echo e($item->kebaktian->judul); ?></div>
                                <div style="font-size: 0.78rem; color: #64748b;">
                                    <?php echo e($item->kebaktian->tanggal_kebaktian->translatedFormat('d M Y')); ?>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->kebaktian->sektor): ?>
                                        &bull; Sektor <?php echo e($item->kebaktian->sektor->nama_wilayah); ?>

                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            <?php else: ?>
                                <span style="color: #94a3b8;">-</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                        <td style="font-size: 0.86rem; color: #475569;">
                            <?php echo e($item->keterangan ?? '-'); ?>

                        </td>
                        <td style="text-align: right; font-weight: 600; font-size: 0.9rem; color: <?php echo e($item->jenis_transaksi == 'Pemasukan' ? '#059669' : '#dc2626'); ?>;">
                            <?php echo e($item->jenis_transaksi == 'Pemasukan' ? '+' : '-'); ?> Rp <?php echo e(number_format($item->jumlah, 0, ',', '.')); ?>

                        </td>
                        <td style="text-align: center;">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->bukti_transaksi): ?>
                                <a href="<?php echo e(asset('storage/' . $item->bukti_transaksi)); ?>" target="_blank" style="color: #8C643E; font-size: 0.88rem;" title="Lihat Bukti Transaksi">
                                    <i class="fas fa-file-invoice"></i>
                                </a>
                            <?php else: ?>
                                <span style="color: #cbd5e1;">-</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                        <td style="font-size: 0.82rem; color: #64748b;">
                            <?php echo e($item->user->nama ?? ($item->user->username ?? '-')); ?>

                        </td>
                        <td class="action-cell" style="text-align: center;">
                            <button type="button" class="btn-sm btn-edit" onclick="openModal('modalEditTransaksi<?php echo e($item->id); ?>')" title="Ubah Transaksi">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="<?php echo e(route('admin.keuangan.destroy', $item)); ?>" method="POST" style="display: inline;">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="button" class="btn-sm btn-delete" onclick="confirmDelete(this.closest('form'))" title="Hapus Transaksi">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <tr>
                        <td colspan="10" style="text-align: center; padding: 40px; color: #94a3b8;">
                            <i class="fas fa-receipt" style="font-size: 2rem; display: block; margin-bottom: 8px; opacity: 0.4;"></i>
                            Tidak ada data transaksi keuangan yang sesuai dengan filter.
                        </td>
                    </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($transaksi->hasPages()): ?>
        <div class="pagination-wrapper" style="padding: 16px;">
            <?php echo e($transaksi->links()); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>


<?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['id' => 'modalTambahTransaksi','title' => 'Catat Transaksi Keuangan','maxWidth' => '620px']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'modalTambahTransaksi','title' => 'Catat Transaksi Keuangan','maxWidth' => '620px']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <form action="<?php echo e(route('admin.keuangan.store')); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <div class="modal-body" style="padding: 24px;">

            
            <div style="display: grid; grid-template-columns: 140px 1fr; gap: 14px; margin-bottom: 16px;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label style="display: block; font-size: 0.84rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                        Jenis <span class="required" style="color: #ef4444;">*</span>
                    </label>
                    <select name="jenis_transaksi" id="tambah_jenis_transaksi" class="form-control" required onchange="onJenisChange('tambah')">
                        <option value="Pemasukan" <?php echo e(old('jenis_transaksi', 'Pemasukan') == 'Pemasukan' ? 'selected' : ''); ?>>Pemasukan</option>
                        <option value="Pengeluaran" <?php echo e(old('jenis_transaksi') == 'Pengeluaran' ? 'selected' : ''); ?>>Pengeluaran</option>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label style="display: block; font-size: 0.84rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                        Kategori Keuangan <span class="required" style="color: #ef4444;">*</span>
                    </label>
                    <select name="id_kategori_keuangan" id="tambah_id_kategori" class="form-control" required onchange="onKategoriChange('tambah')">
                        <option value="">-- Pilih Kategori --</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $kategoriList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <option value="<?php echo e($k->id); ?>"
                                data-jenis="<?php echo e($k->jenis); ?>"
                                data-is-persembahan="<?php echo e($k->is_persembahan ? '1' : '0'); ?>"
                                <?php echo e(old('id_kategori_keuangan') == $k->id ? 'selected' : ''); ?>>
                                <?php echo e($k->nama_kategori); ?>

                            </option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </select>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['id_kategori_keuangan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span style="color: #ef4444; font-size: 0.8rem;"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            
            <div class="form-group" id="tambah_kebaktian_wrapper" style="margin-bottom: 16px; display: none; background: #fdfbf9; padding: 12px 14px; border: 1px solid #ebd9c8; border-radius: 8px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                    <label style="display: block; font-size: 0.84rem; font-weight: 600; color: #8C643E; margin: 0;">
                        Tautkan ke Jadwal Kebaktian
                    </label>
                    <span style="font-size: 0.72rem; color: #8C643E; background: #f7ede2; padding: 2px 7px; border-radius: 4px; font-weight: 600;">
                        Opsional • Khusus Persembahan
                    </span>
                </div>
                <select name="id_kebaktian" id="tambah_id_kebaktian" class="form-control" style="background: #ffffff;">
                    <option value="">-- Tanpa Tautan Kebaktian (Persembahan Umum / Lainnya) --</option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $kebaktianList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <option value="<?php echo e($kb->id); ?>" <?php echo e(old('id_kebaktian') == $kb->id ? 'selected' : ''); ?>>
                            <?php echo e($kb->tanggal_kebaktian->translatedFormat('d M Y')); ?> &bull; <?php echo e($kb->judul); ?> <?php echo e($kb->sektor ? '(' . $kb->sektor->nama_wilayah . ')' : ''); ?>

                        </option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </select>
                <div style="color: #64748b; font-size: 0.76rem; margin-top: 5px;">
                    Pilih kebaktian yang telah selesai jika persembahan ini berasal dari jadwal ibadah tertentu.
                </div>
            </div>

            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 16px;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label style="display: block; font-size: 0.84rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                        Tanggal Transaksi <span class="required" style="color: #ef4444;">*</span>
                    </label>
                    <input type="date" name="tanggal_transaksi" class="form-control"
                        value="<?php echo e(old('tanggal_transaksi', date('Y-m-d'))); ?>"
                        max="<?php echo e(date('Y-m-d')); ?>" required>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['tanggal_transaksi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span style="color: #ef4444; font-size: 0.8rem;"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label style="display: block; font-size: 0.84rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                        Nominal Jumlah <span class="required" style="color: #ef4444;">*</span>
                    </label>
                    <div style="display: flex; align-items: center;">
                        <span style="background: #f1f5f9; padding: 8px 12px; border: 1px solid #cbd5e1; border-right: none; border-radius: 6px 0 0 6px; font-weight: 600; color: #64748b; font-size: 0.86rem;">
                            Rp
                        </span>
                        <input type="number" name="jumlah" class="form-control"
                            style="border-radius: 0 6px 6px 0;"
                            placeholder="0" min="1" step="any"
                            value="<?php echo e(old('jumlah')); ?>" required>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['jumlah'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span style="color: #ef4444; font-size: 0.8rem;"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            
            <div class="form-group" style="margin-bottom: 16px;">
                <label style="display: block; font-size: 0.84rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                    Keterangan / Rincian <small style="color: #64748b; font-weight: normal;">(Opsional)</small>
                </label>
                <textarea name="keterangan" class="form-control" rows="2" placeholder="Tulis catatan transaksi atau nama donatur/tujuan pengeluaran..."><?php echo e(old('keterangan')); ?></textarea>
            </div>

            
            <div class="form-group" style="margin-bottom: 6px;">
                <label style="display: block; font-size: 0.84rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                    Bukti Transaksi (Kuitansi / Nota / Struk) <small style="color: #64748b; font-weight: normal;">(Opsional, maks. 3MB)</small>
                </label>
                <input type="file" name="bukti_transaksi" class="form-control" accept="image/jpeg,image/png,application/pdf" style="padding: 6px 10px;">
                <div style="font-size: 0.76rem; color: #64748b; margin-top: 4px;">
                    Format file: JPG, PNG, atau PDF.
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['bukti_transaksi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span style="color: #ef4444; font-size: 0.8rem;"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <div class="modal-footer" style="padding: 14px 24px; border-top: 1px solid #f1f5f9; display: flex; justify-content: flex-end; gap: 10px; background: #fafafa; border-radius: 0 0 12px 12px;">
            <button type="button" class="btn-admin-secondary" onclick="closeModal('modalTambahTransaksi')">
                Batal
            </button>
            <button type="submit" class="btn-admin-primary">
                Simpan Transaksi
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


<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $transaksi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
    <?php if (isset($component)) { $__componentOriginal9f64f32e90b9102968f2bc548315018c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9f64f32e90b9102968f2bc548315018c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['id' => 'modalEditTransaksi'.e($item->id).'','title' => 'Edit Transaksi Keuangan','maxWidth' => '620px']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'modalEditTransaksi'.e($item->id).'','title' => 'Edit Transaksi Keuangan','maxWidth' => '620px']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <form action="<?php echo e(route('admin.keuangan.update', $item)); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
            <div class="modal-body" style="padding: 24px;">

                
                <div style="display: grid; grid-template-columns: 140px 1fr; gap: 14px; margin-bottom: 16px;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label style="display: block; font-size: 0.84rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                            Jenis <span class="required" style="color: #ef4444;">*</span>
                        </label>
                        <select name="jenis_transaksi" id="edit_jenis_<?php echo e($item->id); ?>" class="form-control" required onchange="onJenisChangeEdit('<?php echo e($item->id); ?>')">
                            <option value="Pemasukan" <?php echo e(old('jenis_transaksi', $item->jenis_transaksi) == 'Pemasukan' ? 'selected' : ''); ?>>Pemasukan</option>
                            <option value="Pengeluaran" <?php echo e(old('jenis_transaksi', $item->jenis_transaksi) == 'Pengeluaran' ? 'selected' : ''); ?>>Pengeluaran</option>
                        </select>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label style="display: block; font-size: 0.84rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                            Kategori Keuangan <span class="required" style="color: #ef4444;">*</span>
                        </label>
                        <select name="id_kategori_keuangan" id="edit_kategori_<?php echo e($item->id); ?>" class="form-control" required onchange="onKategoriChangeEdit('<?php echo e($item->id); ?>')">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $kategoriList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <option value="<?php echo e($k->id); ?>"
                                    data-jenis="<?php echo e($k->jenis); ?>"
                                    data-is-persembahan="<?php echo e($k->is_persembahan ? '1' : '0'); ?>"
                                    <?php echo e(old('id_kategori_keuangan', $item->id_kategori_keuangan) == $k->id ? 'selected' : ''); ?>>
                                    <?php echo e($k->nama_kategori); ?>

                                </option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </select>
                    </div>
                </div>

                
                <div class="form-group" id="edit_kebaktian_wrapper_<?php echo e($item->id); ?>" style="margin-bottom: 16px; <?php echo e(($item->kategoriKeuangan?->is_persembahan) ? '' : 'display: none;'); ?> background: #fdfbf9; padding: 12px 14px; border: 1px solid #ebd9c8; border-radius: 8px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                        <label style="display: block; font-size: 0.84rem; font-weight: 600; color: #8C643E; margin: 0;">
                            Tautkan ke Jadwal Kebaktian
                        </label>
                        <span style="font-size: 0.72rem; color: #8C643E; background: #f7ede2; padding: 2px 7px; border-radius: 4px; font-weight: 600;">
                            Opsional • Khusus Persembahan
                        </span>
                    </div>
                    <select name="id_kebaktian" id="edit_kebaktian_<?php echo e($item->id); ?>" class="form-control" style="background: #ffffff;">
                        <option value="">-- Tanpa Tautan Kebaktian (Persembahan Umum / Lainnya) --</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $kebaktianList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <option value="<?php echo e($kb->id); ?>" <?php echo e(old('id_kebaktian', $item->id_kebaktian) == $kb->id ? 'selected' : ''); ?>>
                                <?php echo e($kb->tanggal_kebaktian->translatedFormat('d M Y')); ?> &bull; <?php echo e($kb->judul); ?> <?php echo e($kb->sektor ? '(' . $kb->sektor->nama_wilayah . ')' : ''); ?>

                            </option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </select>
                    <div style="color: #64748b; font-size: 0.76rem; margin-top: 5px;">
                        Pilih kebaktian yang telah selesai jika persembahan ini berasal dari jadwal ibadah tertentu.
                    </div>
                </div>

                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 16px;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label style="display: block; font-size: 0.84rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                            Tanggal Transaksi <span class="required" style="color: #ef4444;">*</span>
                        </label>
                        <input type="date" name="tanggal_transaksi" class="form-control"
                            value="<?php echo e(old('tanggal_transaksi', \Carbon\Carbon::parse($item->tanggal_transaksi)->format('Y-m-d'))); ?>"
                            max="<?php echo e(date('Y-m-d')); ?>" required>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label style="display: block; font-size: 0.84rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                            Nominal Jumlah <span class="required" style="color: #ef4444;">*</span>
                        </label>
                        <div style="display: flex; align-items: center;">
                            <span style="background: #f1f5f9; padding: 8px 12px; border: 1px solid #cbd5e1; border-right: none; border-radius: 6px 0 0 6px; font-weight: 600; color: #64748b; font-size: 0.86rem;">
                                Rp
                            </span>
                            <input type="number" name="jumlah" class="form-control"
                                style="border-radius: 0 6px 6px 0;"
                                min="1" step="any" value="<?php echo e(old('jumlah', $item->jumlah)); ?>" required>
                        </div>
                    </div>
                </div>

                
                <div class="form-group" style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 0.84rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                        Keterangan / Rincian <small style="color: #64748b; font-weight: normal;">(Opsional)</small>
                    </label>
                    <textarea name="keterangan" class="form-control" rows="2"><?php echo e(old('keterangan', $item->keterangan)); ?></textarea>
                </div>

                
                <div class="form-group" style="margin-bottom: 6px;">
                    <label style="display: block; font-size: 0.84rem; font-weight: 600; color: #334155; margin-bottom: 6px;">
                        Bukti Transaksi <small style="color: #64748b; font-weight: normal;">(Kosongkan jika tidak diubah, maks 3MB)</small>
                    </label>
                    <input type="file" name="bukti_transaksi" class="form-control" accept="image/jpeg,image/png,application/pdf" style="padding: 6px 10px;">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->bukti_transaksi): ?>
                        <div style="margin-top: 6px; font-size: 0.82rem; color: #64748b;">
                            File saat ini: <a href="<?php echo e(asset('storage/' . $item->bukti_transaksi)); ?>" target="_blank" style="color: #8C643E; font-weight: 600; text-decoration: underline;">Lihat Bukti Transaksi</a>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <div class="modal-footer" style="padding: 14px 24px; border-top: 1px solid #f1f5f9; display: flex; justify-content: flex-end; gap: 10px; background: #fafafa; border-radius: 0 0 12px 12px;">
                <button type="button" class="btn-admin-secondary" onclick="closeModal('modalEditTransaksi<?php echo e($item->id); ?>')">
                    Batal
                </button>
                <button type="submit" class="btn-admin-primary">
                    Simpan Perubahan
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

<?php $__env->startPush('scripts'); ?>
<script>
    function onJenisChange(prefix) {
        const jenis = document.getElementById(prefix + '_jenis_transaksi').value;
        const kategoriSelect = document.getElementById(prefix + '_id_kategori');
        const options = kategoriSelect.querySelectorAll('option');

        let firstMatch = '';
        options.forEach(opt => {
            if (!opt.value) return;
            if (opt.getAttribute('data-jenis') === jenis) {
                opt.style.display = '';
                if (!firstMatch) firstMatch = opt.value;
            } else {
                opt.style.display = 'none';
            }
        });

        const selected = kategoriSelect.selectedOptions[0];
        if (selected && selected.value && selected.getAttribute('data-jenis') !== jenis) {
            kategoriSelect.value = firstMatch;
        }

        onKategoriChange(prefix);
    }

    function onKategoriChange(prefix) {
        const kategoriSelect = document.getElementById(prefix + '_id_kategori');
        const selected = kategoriSelect.selectedOptions[0];
        const wrapper = document.getElementById(prefix + '_kebaktian_wrapper');
        const kebaktianSelect = document.getElementById(prefix + '_id_kebaktian');

        if (selected && selected.getAttribute('data-is-persembahan') === '1') {
            wrapper.style.display = 'block';
        } else {
            wrapper.style.display = 'none';
            if (kebaktianSelect) kebaktianSelect.value = '';
        }
    }

    function onJenisChangeEdit(id) {
        const jenis = document.getElementById('edit_jenis_' + id).value;
        const select = document.getElementById('edit_kategori_' + id);
        let firstMatch = '';

        select.querySelectorAll('option').forEach(opt => {
            if (opt.getAttribute('data-jenis') === jenis) {
                opt.style.display = '';
                if (!firstMatch) firstMatch = opt.value;
            } else {
                opt.style.display = 'none';
            }
        });

        const selected = select.selectedOptions[0];
        if (selected && selected.value && selected.getAttribute('data-jenis') !== jenis) {
            select.value = firstMatch;
        }

        onKategoriChangeEdit(id);
    }

    function onKategoriChangeEdit(id) {
        const select = document.getElementById('edit_kategori_' + id);
        const selected = select.selectedOptions[0];
        const wrapper = document.getElementById('edit_kebaktian_wrapper_' + id);
        const kebaktianSelect = document.getElementById('edit_kebaktian_' + id);

        if (selected && selected.getAttribute('data-is-persembahan') === '1') {
            wrapper.style.display = 'block';
        } else {
            wrapper.style.display = 'none';
            if (kebaktianSelect) kebaktianSelect.value = '';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        onJenisChange('tambah');
    });
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/admin/keuangan/index.blade.php ENDPATH**/ ?>