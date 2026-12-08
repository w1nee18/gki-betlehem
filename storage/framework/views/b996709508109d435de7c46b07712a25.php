<?php $__env->startSection('title', 'Laporan Keuangan Gereja'); ?>
<?php $__env->startSection('content'); ?>


<div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 class="page-greeting" style="margin-bottom: 4px;">Laporan Keuangan Gereja</h2>
        <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Rekapitulasi kas gereja dan persembahan kebaktian per periode</p>
    </div>
    <div>
        <a href="<?php echo e(route('admin.laporan.keuangan.pdf', ['bulan' => $bulan, 'tahun' => $tahun, 'jenis' => $jenis, 'id_kategori' => $kategoriId, 'tab' => $tab])); ?>"
            target="_blank"
            class="btn-admin-primary"
            style="background: #dc2626; color: #fff; text-decoration: none; padding: 9px 18px; font-size: 0.88rem; display: inline-flex; align-items: center; gap: 8px; border-radius: 8px;">
            <i class="fas fa-file-pdf"></i> Cetak Laporan PDF
        </a>
    </div>
</div>


<div style="display: flex; gap: 8px; margin-bottom: 20px; border-bottom: 1px solid #e2e8f0; padding-bottom: 2px;">
    <a href="<?php echo e(route('admin.laporan.keuangan', array_merge(request()->query(), ['tab' => 'transaksi']))); ?>"
        style="padding: 10px 18px; font-size: 0.9rem; font-weight: 600; text-decoration: none; border-bottom: 2px solid <?php echo e($tab === 'transaksi' ? '#8C643E' : 'transparent'); ?>; color: <?php echo e($tab === 'transaksi' ? '#8C643E' : '#64748b'); ?>;">
        <i class="fas fa-list-alt" style="margin-right: 6px;"></i> Rekap Transaksi Kas
    </a>
    <a href="<?php echo e(route('admin.laporan.keuangan', array_merge(request()->query(), ['tab' => 'persembahan']))); ?>"
        style="padding: 10px 18px; font-size: 0.9rem; font-weight: 600; text-decoration: none; border-bottom: 2px solid <?php echo e($tab === 'persembahan' ? '#8C643E' : 'transparent'); ?>; color: <?php echo e($tab === 'persembahan' ? '#8C643E' : '#64748b'); ?>;">
        <i class="fas fa-hand-holding-heart" style="margin-right: 6px;"></i> Laporan Persembahan per Kebaktian
    </a>
</div>


<div class="admin-card" style="margin-bottom: 20px; padding: 16px 20px;">
    <form method="GET" action="<?php echo e(route('admin.laporan.keuangan')); ?>"
        style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
        <input type="hidden" name="tab" value="<?php echo e($tab); ?>">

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

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tab === 'transaksi'): ?>
            <div style="display: flex; align-items: center; gap: 6px;">
                <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Jenis:</label>
                <select name="jenis" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem;" onchange="this.form.submit()">
                    <option value="">Semua</option>
                    <option value="Pemasukan"   <?php echo e($jenis == 'Pemasukan'   ? 'selected' : ''); ?>>Pemasukan</option>
                    <option value="Pengeluaran" <?php echo e($jenis == 'Pengeluaran' ? 'selected' : ''); ?>>Pengeluaran</option>
                </select>
            </div>

            <div style="display: flex; align-items: center; gap: 6px;">
                <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Kategori:</label>
                <select name="id_kategori" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem; max-width: 200px;" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $kategoriList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <option value="<?php echo e($k->id); ?>" <?php echo e($kategoriId == $k->id ? 'selected' : ''); ?>>
                            <?php echo e($k->nama_kategori); ?>

                        </option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </select>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($jenis || $kategoriId): ?>
            <a href="<?php echo e(route('admin.laporan.keuangan', ['bulan' => $bulan, 'tahun' => $tahun, 'tab' => $tab])); ?>"
                style="color: #64748b; font-size: 0.85rem; text-decoration: none; padding: 6px 12px; background: #f1f5f9; border-radius: 6px;">
                Reset Filter
            </a>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </form>
</div>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tab === 'transaksi'): ?>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; margin-bottom: 24px;">
        <div style="background: #ffffff; padding: 20px; border-radius: 12px; border-left: 4px solid #10b981; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
            <div style="font-size: 0.85rem; color: #64748b; font-weight: 500; margin-bottom: 6px;">Total Pemasukan</div>
            <div style="font-size: 1.4rem; font-weight: 700; color: #059669;">
                Rp <?php echo e(number_format($totalPemasukan, 0, ',', '.')); ?>

            </div>
        </div>
        <div style="background: #ffffff; padding: 20px; border-radius: 12px; border-left: 4px solid #ef4444; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
            <div style="font-size: 0.85rem; color: #64748b; font-weight: 500; margin-bottom: 6px;">Total Pengeluaran</div>
            <div style="font-size: 1.4rem; font-weight: 700; color: #dc2626;">
                Rp <?php echo e(number_format($totalPengeluaran, 0, ',', '.')); ?>

            </div>
        </div>
        <div style="background: #ffffff; padding: 20px; border-radius: 12px; border-left: 4px solid #8C643E; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
            <div style="font-size: 0.85rem; color: #64748b; font-weight: 500; margin-bottom: 6px;">Surplus / Defisit Kas</div>
            <div style="font-size: 1.4rem; font-weight: 700; color: <?php echo e($saldo >= 0 ? '#8C643E' : '#dc2626'); ?>;">
                Rp <?php echo e(number_format($saldo, 0, ',', '.')); ?>

            </div>
        </div>
    </div>

    
    <div class="admin-card">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 45px; text-align: center;">No</th>
                        <th style="width: 95px;">Tanggal</th>
                        <th style="width: 100px; text-align: center;">Jenis</th>
                        <th style="width: 170px;">Kategori</th>
                        <th style="width: 170px;">Terkait Kebaktian</th>
                        <th>Keterangan</th>
                        <th style="width: 140px; text-align: right;">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $transaksi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <tr>
                            <td style="text-align: center;"><?php echo e($i + 1); ?></td>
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
                                    <strong><?php echo e($item->kebaktian->judul); ?></strong>
                                    <div style="font-size: 0.78rem; color: #64748b;"><?php echo e($item->kebaktian->tanggal_kebaktian->format('d/m/Y')); ?></div>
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
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 40px; color: #94a3b8;">
                                Tidak ada transaksi pada periode dan filter yang dipilih.
                            </td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php else: ?>
    
    <?php
        $totalSemuaPersembahan = $laporanKebaktian->sum(fn($k) => $k->total_persembahan);
        $totalKebaktian = $laporanKebaktian->count();
    ?>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; margin-bottom: 24px;">
        <div style="background: #ffffff; padding: 20px; border-radius: 12px; border-left: 4px solid #8C643E; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
            <div style="font-size: 0.85rem; color: #64748b; font-weight: 500; margin-bottom: 6px;">Total Persembahan Terhimpun</div>
            <div style="font-size: 1.4rem; font-weight: 700; color: #8C643E;">
                Rp <?php echo e(number_format($totalSemuaPersembahan, 0, ',', '.')); ?>

            </div>
        </div>
        <div style="background: #ffffff; padding: 20px; border-radius: 12px; border-left: 4px solid #3b82f6; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
            <div style="font-size: 0.85rem; color: #64748b; font-weight: 500; margin-bottom: 6px;">Jumlah Kebaktian Terlaksana</div>
            <div style="font-size: 1.4rem; font-weight: 700; color: #1e40af;">
                <?php echo e($totalKebaktian); ?> Kebaktian
            </div>
        </div>
    </div>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 45px; text-align: center;">No</th>
                        <th style="width: 100px;">Tanggal</th>
                        <th>Nama / Jenis Kebaktian</th>
                        <th style="width: 150px;">Sektor / Wilayah</th>
                        <th style="width: 160px;">Tempat Pelaksanaan</th>
                        <th style="width: 110px; text-align: center;">Status</th>
                        <th style="width: 160px; text-align: right;">Total Persembahan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $laporanKebaktian; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <tr>
                            <td style="text-align: center;"><?php echo e($i + 1); ?></td>
                            <td style="font-size: 0.86rem; color: #334155;">
                                <?php echo e($item->tanggal_kebaktian->translatedFormat('d/m/Y')); ?>

                            </td>
                            <td style="font-weight: 600; font-size: 0.9rem; color: #1e293b;">
                                <?php echo e($item->judul); ?>

                            </td>
                            <td style="font-size: 0.86rem; color: #475569;">
                                <?php echo e($item->sektor?->nama_wilayah ?? 'Jemaat Induk'); ?>

                            </td>
                            <td style="font-size: 0.86rem; color: #475569;">
                                <?php echo e($item->tempat_kebaktian); ?>

                            </td>
                            <td style="text-align: center;">
                                <span class="badge <?php echo e($item->status === 'Selesai' ? 'green' : 'yellow'); ?>">
                                    <?php echo e($item->status ?: 'Terjadwal'); ?>

                                </span>
                            </td>
                            <td style="text-align: right; font-weight: 700; font-size: 0.92rem; color: #059669;">
                                Rp <?php echo e(number_format($item->total_persembahan, 0, ',', '.')); ?>

                            </td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 40px; color: #94a3b8;">
                                Tidak ada data kebaktian pada periode yang dipilih.
                            </td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/admin/laporan/keuangan.blade.php ENDPATH**/ ?>