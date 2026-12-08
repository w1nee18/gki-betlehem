<?php $__env->startSection('title', 'Kelola Pengajuan Sakramen'); ?>
<?php $__env->startSection('content'); ?>

<style>
    .adm-sakramen-wrap { max-width: 1280px; margin: 0 auto; }
    .adm-sakramen-hero {
        background: linear-gradient(135deg, #6F4E2E 0%, #8C643E 60%, #A67B52 100%);
        border-radius: 16px;
        padding: 22px 26px;
        color: #ffffff;
        margin-bottom: 22px;
        box-shadow: 0 10px 24px -8px rgba(140, 100, 62, 0.32);
    }
    .adm-sakramen-hero h2 { margin: 0 0 4px 0; font-size: 1.38rem; font-weight: 700; color: #fff; }
    .adm-sakramen-hero p { margin: 0; font-size: 0.88rem; color: rgba(255,255,255,0.88); }

    .adm-stat-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 20px;
    }
    .adm-stat-card {
        background: #ffffff;
        border: 1px solid #eadfd3;
        border-radius: 14px;
        padding: 18px 20px;
        box-shadow: 0 3px 10px rgba(30, 41, 59, 0.04);
    }
    .adm-filter-bar {
        background: #ffffff;
        border: 1px solid #eadfd3;
        border-radius: 14px;
        padding: 16px 20px;
        margin-bottom: 20px;
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: center;
        justify-content: space-between;
    }
    .adm-filter-inputs {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
    }
    .adm-table-card {
        background: #ffffff;
        border: 1px solid #eadfd3;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 4px 14px rgba(30, 41, 59, 0.04);
    }
    .adm-table { width: 100%; border-collapse: collapse; }
    .adm-table th {
        background: #faf7f4;
        color: #64748b;
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 12px 14px;
        border-bottom: 1px solid #efe6dc;
        text-align: left;
        white-space: nowrap;
    }
    .adm-table td {
        padding: 13px 14px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.86rem;
        color: #334155;
        vertical-align: middle;
    }
    .adm-table tbody tr:hover { background: #fcfaf8; }

    .adm-btn-aksi {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 0.79rem;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        border: 1px solid #8C643E;
        background: #8C643E;
        color: #ffffff;
        transition: background 0.15s;
    }
    .adm-btn-aksi:hover { background: #735030; color: #fff; }

    .adm-btn-pdf {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 6px 10px;
        border-radius: 8px;
        font-size: 0.78rem;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        border: 1px solid #059669;
        background: #ecfdf5;
        color: #065f46;
    }

    .adm-mobile-list { display: none; }

    @media (max-width: 768px) {
        .adm-stat-grid { grid-template-columns: 1fr; gap: 12px; }
        .adm-desktop-table { display: none; }
        .adm-mobile-list { display: flex; flex-direction: column; gap: 12px; }
        .adm-mobile-card {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px;
            background: #fcfaf8;
        }
    }
</style>

<div class="adm-sakramen-wrap">
    <div class="adm-sakramen-hero">
        <h2>Verifikasi Pengajuan Sakramen &amp; Pelayanan</h2>
        <p>Periksa kelengkapan berkas persyaratan jemaat, tetapkan jadwal pelayanan, dan terbitkan sertifikat resmi.</p>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
        <div style="margin-bottom: 18px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 12px 16px; border-radius: 10px; font-size: 0.88rem;">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <div class="adm-stat-grid">
        <div class="adm-stat-card" style="border-left: 4px solid #f59e0b;">
            <div style="font-size: 0.78rem; font-weight: 600; color: #64748b; text-transform: uppercase;">Menunggu Verifikasi</div>
            <div style="font-size: 1.65rem; font-weight: 800; color: #d97706; margin-top: 4px;"><?php echo e($totalMenunggu); ?></div>
        </div>
        <div class="adm-stat-card" style="border-left: 4px solid #10b981;">
            <div style="font-size: 0.78rem; font-weight: 600; color: #64748b; text-transform: uppercase;">Disetujui / Selesai</div>
            <div style="font-size: 1.65rem; font-weight: 800; color: #059669; margin-top: 4px;"><?php echo e($totalDisetujui); ?></div>
        </div>
        <div class="adm-stat-card" style="border-left: 4px solid #ef4444;">
            <div style="font-size: 0.78rem; font-weight: 600; color: #64748b; text-transform: uppercase;">Ditolak</div>
            <div style="font-size: 1.65rem; font-weight: 800; color: #dc2626; margin-top: 4px;"><?php echo e($totalDitolak); ?></div>
        </div>
    </div>

    
    <form method="GET" action="<?php echo e(route('admin.pengajuan-sakramen.index')); ?>" class="adm-filter-bar">
        <div class="adm-filter-inputs">
            <select name="jenis_sakramen" class="form-control" style="height: 38px; font-size: 0.85rem; min-width: 190px;" onchange="this.form.submit()">
                <option value="">Semua Jenis Pelayanan</option>
                <option value="Baptis" <?php echo e($jenisSakramen == 'Baptis' ? 'selected' : ''); ?>>1. Baptisan Kudus</option>
                <option value="Sidi" <?php echo e($jenisSakramen == 'Sidi' ? 'selected' : ''); ?>>2. Peneguhan Sidi</option>
                <option value="Pernikahan" <?php echo e($jenisSakramen == 'Pernikahan' ? 'selected' : ''); ?>>3. Pemberkatan Pernikahan</option>
                <option value="Pemakaman" <?php echo e($jenisSakramen == 'Pemakaman' ? 'selected' : ''); ?>>4. Pelayanan Kedukaan</option>
            </select>

            <select name="status" class="form-control" style="height: 38px; font-size: 0.85rem; min-width: 190px;" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="Menunggu Verifikasi" <?php echo e($status == 'Menunggu Verifikasi' ? 'selected' : ''); ?>>Menunggu Verifikasi</option>
                <option value="Disetujui" <?php echo e($status == 'Disetujui' ? 'selected' : ''); ?>>Disetujui</option>
                <option value="Ditolak" <?php echo e($status == 'Ditolak' ? 'selected' : ''); ?>>Ditolak</option>
            </select>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($jenisSakramen || $status): ?>
                <a href="<?php echo e(route('admin.pengajuan-sakramen.index')); ?>" style="font-size: 0.83rem; color: #8C643E; font-weight: 600; text-decoration: none; padding: 6px 10px;">
                    Reset Filter
                </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <div style="font-size: 0.82rem; color: #64748b;">
            Menampilkan <strong><?php echo e($pengajuanList->count()); ?></strong> dari <strong><?php echo e($pengajuanList->total()); ?></strong> data
        </div>
    </form>

    
    <div class="adm-table-card">
        <div class="adm-desktop-table" style="overflow-x: auto;">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th style="width: 48px; text-align: center;">No</th>
                        <th>Pemohon &amp; Sektor</th>
                        <th>Jenis Pelayanan</th>
                        <th>Berkas Lampiran</th>
                        <th>Tgl Pengajuan</th>
                        <th style="text-align: center;">Status</th>
                        <th style="text-align: center; width: 200px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $pengajuanList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php
                            $jumlahDok = is_array($item->dokumen_lampiran) ? count($item->dokumen_lampiran) : 0;
                            $badgeClass = match($item->status) {
                                'Disetujui' => 'green',
                                'Ditolak'   => 'red',
                                default     => 'yellow',
                            };
                        ?>
                        <tr>
                            <td style="text-align: center; font-weight: 600; color: #64748b;"><?php echo e($pengajuanList->firstItem() + $i); ?></td>
                            <td>
                                <div style="font-weight: 700; color: #1e293b;"><?php echo e($item->jemaat->nama ?? '-'); ?></div>
                                <div style="font-size: 0.78rem; color: #64748b;">Sektor: <?php echo e($item->jemaat->sektor?->nama_wilayah ?? '-'); ?></div>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: #1e293b;"><?php echo e($item->jenis_sakramen); ?></div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->nomor_sertifikat): ?>
                                    <div style="font-size: 0.74rem; color: #8C643E; font-family: monospace;"><?php echo e($item->nomor_sertifikat); ?></div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td>
                                <span style="display: inline-block; padding: 3px 9px; border-radius: 999px; font-size: 0.75rem; font-weight: 600; background: #f1f5f9; color: #334155;">
                                    <?php echo e($jumlahDok); ?> Berkas Syarat
                                </span>
                            </td>
                            <td style="white-space: nowrap; color: #475569;">
                                <?php echo e($item->tanggal_pengajuan ? \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y') : '-'); ?>

                            </td>
                            <td style="text-align: center;">
                                <span class="badge <?php echo e($badgeClass); ?>"><?php echo e($item->status); ?></span>
                            </td>
                            <td style="text-align: center;">
                                <div style="display: inline-flex; gap: 6px; align-items: center;">
                                    <a href="<?php echo e(route('admin.pengajuan-sakramen.show', $item)); ?>" class="adm-btn-aksi">
                                        Periksa &amp; Verifikasi
                                    </a>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->berkas_resmi): ?>
                                        <a href="<?php echo e(route('admin.pengajuan-sakramen.download', $item)); ?>" class="adm-btn-pdf" title="Unduh Sertifikat">
                                            PDF
                                        </a>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 38px; color: #94a3b8;">
                                Tidak ada pengajuan sakramen yang sesuai filter.
                            </td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>

        
        <div class="adm-mobile-list">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $pengajuanList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <?php
                    $jumlahDok = is_array($item->dokumen_lampiran) ? count($item->dokumen_lampiran) : 0;
                    $badgeClass = match($item->status) {
                        'Disetujui' => 'green',
                        'Ditolak'   => 'red',
                        default     => 'yellow',
                    };
                ?>
                <div class="adm-mobile-card">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; margin-bottom: 8px;">
                        <div>
                            <div style="font-weight: 700; color: #1e293b;"><?php echo e($item->jemaat->nama ?? '-'); ?></div>
                            <div style="font-size: 0.78rem; color: #64748b;"><?php echo e($item->jenis_sakramen); ?> &bull; <?php echo e($jumlahDok); ?> Berkas</div>
                        </div>
                        <span class="badge <?php echo e($badgeClass); ?>"><?php echo e($item->status); ?></span>
                    </div>
                    <div style="display: flex; gap: 8px; margin-top: 10px;">
                        <a href="<?php echo e(route('admin.pengajuan-sakramen.show', $item)); ?>" class="adm-btn-aksi" style="flex: 1; justify-content: center;">
                            Periksa &amp; Verifikasi
                        </a>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->berkas_resmi): ?>
                            <a href="<?php echo e(route('admin.pengajuan-sakramen.download', $item)); ?>" class="adm-btn-pdf">
                                Sertifikat PDF
                            </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <div style="text-align: center; padding: 26px; color: #94a3b8;">Tidak ada data pengajuan.</div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pengajuanList->hasPages()): ?>
            <div class="pagination-wrapper" style="padding-top: 16px;"><?php echo e($pengajuanList->links()); ?></div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/admin/sakramen/index.blade.php ENDPATH**/ ?>