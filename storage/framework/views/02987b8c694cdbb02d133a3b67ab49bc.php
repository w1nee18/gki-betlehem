<?php $__env->startSection('title', 'Manajemen Keuangan'); ?>
<?php $__env->startSection('content'); ?>
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 class="page-greeting" style="margin-bottom: 4px;">Manajemen Keuangan Gereja</h2>
        <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Pencatatan transaksi keuangan pemasukan dan pengeluaran jemaat</p>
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
        <div style="font-size: 0.85rem; color: #64748b; font-weight: 500; margin-bottom: 6px;">Total Pemasukan (Periode Ini)</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #059669;">
            Rp <?php echo e(number_format($totalPemasukan, 0, ',', '.')); ?>

        </div>
    </div>
    <div style="background: #ffffff; padding: 20px; border-radius: 12px; border-left: 4px solid #ef4444; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.85rem; color: #64748b; font-weight: 500; margin-bottom: 6px;">Total Pengeluaran (Periode Ini)</div>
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


<div class="admin-card" style="margin-bottom: 20px; padding: 16px 20px;">
    <form method="GET" action="<?php echo e(route('admin.keuangan.index')); ?>" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Bulan:</label>
            <select name="bulan" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem;" onchange="this.form.submit()">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = range(1, 12); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <option value="<?php echo e(sprintf('%02d', $m)); ?>" <?php echo e($bulan == sprintf('%02d', $m) ? 'selected' : ''); ?>>
                        <?php echo e(\Carbon\Carbon::create(2026, $m, 1)->translatedFormat('F')); ?>

                    </option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </select>
        </div>

        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Tahun:</label>
            <select name="tahun" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem;" onchange="this.form.submit()">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $tahunList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $y): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <option value="<?php echo e($y); ?>" <?php echo e($tahun == $y ? 'selected' : ''); ?>><?php echo e($y); ?></option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </select>
        </div>

        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Jenis:</label>
            <select name="jenis" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem;" onchange="this.form.submit()">
                <option value="">Semua Jenis</option>
                <option value="Pemasukan" <?php echo e($jenis == 'Pemasukan' ? 'selected' : ''); ?>>Pemasukan</option>
                <option value="Pengeluaran" <?php echo e($jenis == 'Pengeluaran' ? 'selected' : ''); ?>>Pengeluaran</option>
            </select>
        </div>

        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Kategori:</label>
            <select name="id_kategori" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem; max-width: 200px;" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $kategoriList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <option value="<?php echo e($k->id); ?>" <?php echo e($kategoriId == $k->id ? 'selected' : ''); ?>>
                        [<?php echo e($k->jenis); ?>] <?php echo e($k->nama_kategori); ?>

                    </option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </select>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($bulan || $tahun || $jenis || $kategoriId): ?>
            <a href="<?php echo e(route('admin.keuangan.index')); ?>" style="color: #64748b; font-size: 0.85rem; text-decoration: none; padding: 6px 12px; background: #f1f5f9; border-radius: 6px;">
                <i class="fas fa-undo"></i> Reset Filter
            </a>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </form>
</div>


<div class="admin-card">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">No</th>
                    <th style="width: 100px;">Tanggal</th>
                    <th style="width: 110px; text-align: center;">Jenis</th>
                    <th style="width: 180px;">Kategori</th>
                    <th>Keterangan</th>
                    <th style="width: 140px; text-align: right;">Jumlah</th>
                    <th style="width: 90px; text-align: center;">Bukti</th>
                    <th style="width: 90px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $transaksi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr>
                        <td style="text-align: center;"><?php echo e($transaksi->firstItem() + $i); ?></td>
                        <td style="font-size: 0.88rem; color: #334155;">
                            <?php echo e(\Carbon\Carbon::parse($item->tanggal_transaksi)->format('d/m/Y')); ?>

                        </td>
                        <td style="text-align: center;">
                            <span class="badge <?php echo e($item->jenis_transaksi == 'Pemasukan' ? 'green' : 'red'); ?>">
                                <?php echo e($item->jenis_transaksi); ?>

                            </span>
                        </td>
                        <td style="font-weight: 500; font-size: 0.9rem;">
                            <?php echo e($item->kategoriKeuangan->nama_kategori ?? '-'); ?>

                        </td>
                        <td style="font-size: 0.88rem; color: #475569;">
                            <?php echo e($item->keterangan ?? '-'); ?>

                        </td>
                        <td style="text-align: right; font-weight: 600; font-size: 0.92rem; color: <?php echo e($item->jenis_transaksi == 'Pemasukan' ? '#059669' : '#dc2626'); ?>;">
                            <?php echo e($item->jenis_transaksi == 'Pemasukan' ? '+' : '-'); ?> Rp <?php echo e(number_format($item->jumlah, 0, ',', '.')); ?>

                        </td>
                        <td style="text-align: center;">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->bukti_transaksi): ?>
                                <a href="<?php echo e(asset('storage/' . $item->bukti_transaksi)); ?>" target="_blank" style="color: #8C643E; font-size: 0.9rem;" title="Lihat Bukti">
                                    <i class="fas fa-file-invoice"></i>
                                </a>
                            <?php else: ?>
                                <span style="color: #cbd5e1;">-</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                        <td class="action-cell" style="text-align: center;">
                            <button type="button" class="btn-sm btn-edit" onclick="openModal('modalEditTransaksi<?php echo e($item->id); ?>')">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="<?php echo e(route('admin.keuangan.destroy', $item)); ?>" method="POST" style="display: inline;">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="button" class="btn-sm btn-delete" onclick="confirmDelete(this.closest('form'))">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px; color: #94a3b8;">
                            <i class="fas fa-receipt" style="font-size: 2rem; display: block; margin-bottom: 8px; opacity: 0.4;"></i>
                            Tidak ada transaksi keuangan pada periode ini.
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['id' => 'modalTambahTransaksi','title' => 'Catat Transaksi Keuangan','icon' => 'fas fa-plus-circle','maxWidth' => '650px']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'modalTambahTransaksi','title' => 'Catat Transaksi Keuangan','icon' => 'fas fa-plus-circle','maxWidth' => '650px']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <form action="<?php echo e(route('admin.keuangan.store')); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <div class="modal-body">
            <div class="form-row">
                <div class="form-group">
                    <label>Jenis Transaksi <span class="required">*</span></label>
                    <select name="jenis_transaksi" id="tambah_jenis_transaksi" class="form-control" required onchange="filterKategori('tambah')">
                        <option value="Pemasukan" <?php echo e(old('jenis_transaksi') == 'Pemasukan' ? 'selected' : ''); ?>>Pemasukan</option>
                        <option value="Pengeluaran" <?php echo e(old('jenis_transaksi') == 'Pengeluaran' ? 'selected' : ''); ?>>Pengeluaran</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Tanggal Transaksi <span class="required">*</span></label>
                    <input type="date" name="tanggal_transaksi" class="form-control" value="<?php echo e(old('tanggal_transaksi', date('Y-m-d'))); ?>" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Kategori Keuangan <span class="required">*</span></label>
                    <select name="id_kategori_keuangan" id="tambah_id_kategori" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $kategoriList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <option value="<?php echo e($k->id); ?>" data-jenis="<?php echo e($k->jenis); ?>" <?php echo e(old('id_kategori_keuangan') == $k->id ? 'selected' : ''); ?>>
                                <?php echo e($k->nama_kategori); ?>

                            </option>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Nominal Jumlah (Rp) <span class="required">*</span></label>
                    <input type="number" name="jumlah" class="form-control" placeholder="Contoh: 500000" min="1" step="any" value="<?php echo e(old('jumlah')); ?>" required>
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 14px;">
                <label>Keterangan / Rincian</label>
                <textarea name="keterangan" class="form-control" rows="2" placeholder="Catatan transaksi atau nama donatur/pembelian..."><?php echo e(old('keterangan')); ?></textarea>
            </div>

            <div class="form-group" style="margin-bottom: 14px;">
                <label>Bukti Transaksi (Kuitansi/Nota/Struk) <small style="color: #64748b;">(Opsional, Maks. 3MB)</small></label>
                <input type="file" name="bukti_transaksi" class="form-control" accept="image/jpeg,image/png,application/pdf">
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-cancel" onclick="closeModal('modalTambahTransaksi')">Batal</button>
            <button type="submit" class="btn-submit">Simpan Transaksi</button>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.modal','data' => ['id' => 'modalEditTransaksi'.e($item->id).'','title' => 'Edit Transaksi Keuangan','icon' => 'fas fa-edit','maxWidth' => '650px']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['id' => 'modalEditTransaksi'.e($item->id).'','title' => 'Edit Transaksi Keuangan','icon' => 'fas fa-edit','maxWidth' => '650px']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <form action="<?php echo e(route('admin.keuangan.update', $item)); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label>Jenis Transaksi <span class="required">*</span></label>
                        <select name="jenis_transaksi" id="edit_jenis_<?php echo e($item->id); ?>" class="form-control" required onchange="filterKategoriEdit('<?php echo e($item->id); ?>')">
                            <option value="Pemasukan" <?php echo e(old('jenis_transaksi', $item->jenis_transaksi) == 'Pemasukan' ? 'selected' : ''); ?>>Pemasukan</option>
                            <option value="Pengeluaran" <?php echo e(old('jenis_transaksi', $item->jenis_transaksi) == 'Pengeluaran' ? 'selected' : ''); ?>>Pengeluaran</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Transaksi <span class="required">*</span></label>
                        <input type="date" name="tanggal_transaksi" class="form-control" value="<?php echo e(old('tanggal_transaksi', \Carbon\Carbon::parse($item->tanggal_transaksi)->format('Y-m-d'))); ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Kategori Keuangan <span class="required">*</span></label>
                        <select name="id_kategori_keuangan" id="edit_kategori_<?php echo e($item->id); ?>" class="form-control" required>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $kategoriList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <option value="<?php echo e($k->id); ?>" data-jenis="<?php echo e($k->jenis); ?>" <?php echo e(old('id_kategori_keuangan', $item->id_kategori_keuangan) == $k->id ? 'selected' : ''); ?>>
                                    <?php echo e($k->nama_kategori); ?>

                                </option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Nominal Jumlah (Rp) <span class="required">*</span></label>
                        <input type="number" name="jumlah" class="form-control" min="1" step="any" value="<?php echo e(old('jumlah', $item->jumlah)); ?>" required>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 14px;">
                    <label>Keterangan / Rincian</label>
                    <textarea name="keterangan" class="form-control" rows="2"><?php echo e(old('keterangan', $item->keterangan)); ?></textarea>
                </div>

                <div class="form-group" style="margin-bottom: 14px;">
                    <label>Ganti Bukti Transaksi <small style="color: #64748b;">(Kosongkan jika tidak diubah)</small></label>
                    <input type="file" name="bukti_transaksi" class="form-control" accept="image/jpeg,image/png,application/pdf">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->bukti_transaksi): ?>
                        <div style="margin-top: 6px; font-size: 0.82rem; color: #64748b;">
                            File saat ini: <a href="<?php echo e(asset('storage/' . $item->bukti_transaksi)); ?>" target="_blank">Lihat Bukti</a>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('modalEditTransaksi<?php echo e($item->id); ?>')">Batal</button>
                <button type="submit" class="btn-submit">Simpan Perubahan</button>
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
    function filterKategori(prefix) {
        const jenis = document.getElementById(prefix + '_jenis_transaksi').value;
        const kategoriSelect = document.getElementById(prefix + '_id_kategori');
        const options = kategoriSelect.querySelectorAll('option');

        options.forEach(opt => {
            if (!opt.value) return;
            if (opt.getAttribute('data-jenis') === jenis) {
                opt.style.display = '';
            } else {
                opt.style.display = 'none';
            }
        });

        // Reset if selected option doesn't match
        const selected = kategoriSelect.selectedOptions[0];
        if (selected && selected.value && selected.getAttribute('data-jenis') !== jenis) {
            kategoriSelect.value = '';
        }
    }

    function filterKategoriEdit(id) {
        const jenis = document.getElementById('edit_jenis_' + id).value;
        const select = document.getElementById('edit_kategori_' + id);
        select.querySelectorAll('option').forEach(opt => {
            if (opt.getAttribute('data-jenis') === jenis) {
                opt.style.display = '';
            } else {
                opt.style.display = 'none';
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        filterKategori('tambah');
    });
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views\admin\keuangan\index.blade.php ENDPATH**/ ?>