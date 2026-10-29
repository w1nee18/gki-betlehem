<?php $__env->startSection('title', 'Rekomendasi Sakramen'); ?>
<?php $__env->startSection('content'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* Styling Tombol Aksi Cetak Rekomendasi */
    .btn-rekom-surat {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px 14px;
        font-size: 0.8rem;
        font-weight: 600;
        color: #8C643E;
        background: #fcf9f5;
        border: 1px solid #e7ded3;
        border-radius: 8px;
        text-decoration: none;
        white-space: nowrap;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .btn-rekom-surat:hover {
        background: #8C643E;
        color: #ffffff;
        border-color: #8C643E;
        box-shadow: 0 3px 8px rgba(140, 100, 62, 0.25);
        transform: translateY(-1px);
    }
    .btn-rekom-surat:active {
        transform: translateY(0);
    }

    .btn-rekom-sertifikat {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px 14px;
        font-size: 0.8rem;
        font-weight: 600;
        color: #1e40af;
        background: #f0f6ff;
        border: 1px solid #bfdbfe;
        border-radius: 8px;
        text-decoration: none;
        white-space: nowrap;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .btn-rekom-sertifikat:hover {
        background: #1e40af;
        color: #ffffff;
        border-color: #1e40af;
        box-shadow: 0 3px 8px rgba(30, 64, 175, 0.25);
        transform: translateY(-1px);
    }
    .btn-rekom-sertifikat:active {
        transform: translateY(0);
    }

    /* Tab Rekomendasi Bersih Tanpa Icon */
    .tab-rekomendasi-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 22px;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 600;
        text-decoration: none;
        transition: all .2s;
    }
</style>
<?php $__env->stopPush(); ?>


<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 class="page-greeting" style="margin-bottom: 4px;">Rekomendasi Sakramen</h2>
        <p style="color: #64748b; font-size: 0.9rem; margin: 0;">
            Daftar jemaat yang memenuhi syarat usia untuk menerima pelayanan Baptis dan Sidi.
        </p>
    </div>
</div>


<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #f59e0b; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Rekomendasi Baptis</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #d97706;">
            <?php echo e($statistik['total_rekomendasi_baptis']); ?> Jemaat
        </div>
        <div style="font-size: 0.78rem; color: #94a3b8; margin-top: 2px;">Usia ≥ 12 tahun, belum baptis</div>
    </div>
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #3b82f6; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Rekomendasi Sidi</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #2563eb;">
            <?php echo e($statistik['total_rekomendasi_sidi']); ?> Jemaat
        </div>
        <div style="font-size: 0.78rem; color: #94a3b8; margin-top: 2px;">Usia ≥ 17 tahun, sudah baptis, belum sidi</div>
    </div>
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #10b981; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Total Rekomendasi</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #059669;">
            <?php echo e($statistik['total_rekomendasi_baptis'] + $statistik['total_rekomendasi_sidi']); ?> Jemaat
        </div>
        <div style="font-size: 0.78rem; color: #94a3b8; margin-top: 2px;">Keseluruhan jemaat</div>
    </div>
</div>


<div style="display: flex; gap: 4px; background: #f1f5f9; border-radius: 10px; padding: 4px; width: fit-content; margin-bottom: 20px;">
    <a href="<?php echo e(route('admin.rekomendasi.index', ['tab' => 'baptis', 'search' => $search])); ?>"
       class="tab-rekomendasi-btn"
       style="<?php echo e($tab === 'baptis' ? 'background:#fff; color:#8C643E; box-shadow: 0 1px 4px rgba(0,0,0,.1);' : 'color:#64748b;'); ?>">
        Baptis
        <span style="font-size: 0.72rem; font-weight: 700; padding: 2px 8px; border-radius: 20px;
                     <?php echo e($tab === 'baptis' ? 'background:#fef3c7; color:#92400e;' : 'background:#e2e8f0; color:#64748b;'); ?>">
            <?php echo e($statistik['total_rekomendasi_baptis']); ?>

        </span>
    </a>
    <a href="<?php echo e(route('admin.rekomendasi.index', ['tab' => 'sidi', 'search' => $search])); ?>"
       class="tab-rekomendasi-btn"
       style="<?php echo e($tab === 'sidi' ? 'background:#fff; color:#2563eb; box-shadow: 0 1px 4px rgba(0,0,0,.1);' : 'color:#64748b;'); ?>">
        Sidi
        <span style="font-size: 0.72rem; font-weight: 700; padding: 2px 8px; border-radius: 20px;
                     <?php echo e($tab === 'sidi' ? 'background:#dbeafe; color:#1e40af;' : 'background:#e2e8f0; color:#64748b;'); ?>">
            <?php echo e($statistik['total_rekomendasi_sidi']); ?>

        </span>
    </a>
</div>


<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tab === 'baptis'): ?>
<div style="background: #fffbeb; border: 1px solid #fde68a; border-radius: 10px; padding: 12px 16px; margin-bottom: 20px; font-size: 0.85rem; color: #92400e;">
    <strong>Kriteria:</strong> Jemaat aktif berusia <strong>≥ 12 tahun</strong> yang belum menerima Baptis Kudus.
    Klik <em>Surat Undangan</em> atau <em>Sertifikat</em> untuk mencetak dokumen per jemaat.
</div>
<?php else: ?>
<div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 10px; padding: 12px 16px; margin-bottom: 20px; font-size: 0.85rem; color: #1e40af;">
    <strong>Kriteria:</strong> Jemaat aktif berusia <strong>≥ 17 tahun</strong>, sudah dibaptis, namun belum mengikuti Sidi.
    Klik <em>Surat Undangan</em> atau <em>Sertifikat</em> untuk mencetak dokumen per jemaat.
</div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


<div style="margin-bottom: 20px;">
    <form method="GET" action="<?php echo e(route('admin.rekomendasi.index')); ?>" style="display: flex; gap: 10px; align-items: center; max-width: 520px; flex-wrap: nowrap;">
        <input type="hidden" name="tab" value="<?php echo e($tab); ?>">
        
        <div style="position: relative; flex: 1; min-width: 220px;">
            <i class="fas fa-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 0.85rem; pointer-events: none;"></i>
            <input type="text" 
                   name="search" 
                   value="<?php echo e($search); ?>"
                   placeholder="Cari nama jemaat..."
                   style="width: 100%; box-sizing: border-box; height: 42px; padding: 0 14px 0 38px; border: 1px solid #dcd5cc; border-radius: 10px; font-size: 0.875rem; background: #ffffff; color: #1e293b; outline: none; transition: border-color .2s;"
                   onfocus="this.style.borderColor='#8C643E'; this.style.boxShadow='0 0 0 3px rgba(140, 100, 62, 0.12)';"
                   onblur="this.style.borderColor='#dcd5cc'; this.style.boxShadow='none';">
        </div>

        <button type="submit" 
                class="btn-admin-primary" 
                style="height: 42px; padding: 0 20px; font-size: 0.875rem; border-radius: 10px; display: inline-flex; align-items: center; gap: 6px; white-space: nowrap; flex-shrink: 0; box-shadow: none;">
            <i class="fas fa-search"></i> Cari
        </button>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($search): ?>
            <a href="<?php echo e(route('admin.rekomendasi.index', ['tab' => $tab])); ?>"
               style="height: 42px; padding: 0 14px; background: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 10px; font-size: 0.85rem; color: #64748b; text-decoration: none; display: inline-flex; align-items: center; white-space: nowrap; flex-shrink: 0;"
               title="Reset pencarian">
                <i class="fas fa-times" style="margin-right: 4px;"></i> Reset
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
                    <th>Nama Jemaat</th>
                    <th style="width: 140px;">Sektor</th>
                    <th style="width: 130px;">Tanggal Lahir</th>
                    <th style="width: 80px; text-align: center;">Usia</th>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tab === 'baptis'): ?>
                        <th style="width: 110px;">Jenis Kelamin</th>
                    <?php else: ?>
                        <th style="width: 130px;">Tanggal Baptis</th>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <th style="width: 250px; text-align: center;">Cetak Dokumen</th>
                </tr>
            </thead>
            <tbody>
                <?php $list = $tab === 'baptis' ? $rekomendasiBaptis : $rekomendasiSidi; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $jemaat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php $usia = \Carbon\Carbon::parse($jemaat->tanggal_lahir)->age; ?>
                    <tr>
                        <td style="text-align: center;"><?php echo e($list->firstItem() + $i); ?></td>
                        <td>
                            <div style="font-weight: 600; font-size: 0.92rem; color: #1e293b;"><?php echo e($jemaat->nama); ?></div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($jemaat->no_tlp): ?>
                                <div style="font-size: 0.78rem; color: #94a3b8; margin-top: 2px;"><?php echo e($jemaat->no_tlp); ?></div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                        <td style="font-size: 0.88rem; color: #475569;">
                            <?php echo e($jemaat->sektor->nama_wilayah ?? '-'); ?>

                        </td>
                        <td style="font-size: 0.88rem; color: #64748b;">
                            <?php echo e(\Carbon\Carbon::parse($jemaat->tanggal_lahir)->isoFormat('D MMM Y')); ?>

                        </td>
                        <td style="text-align: center;">
                            <span class="badge <?php echo e($usia >= 20 ? 'yellow' : 'gray'); ?>">
                                <?php echo e($usia); ?> thn
                            </span>
                        </td>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tab === 'baptis'): ?>
                            <td style="font-size: 0.88rem; color: #475569;">
                                <?php echo e($jemaat->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'); ?>

                            </td>
                        <?php else: ?>
                            <td style="font-size: 0.88rem; color: #475569;">
                                <?php echo e($jemaat->tanggal_baptis
                                    ? \Carbon\Carbon::parse($jemaat->tanggal_baptis)->isoFormat('D MMM Y')
                                    : '-'); ?>

                            </td>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <td style="text-align: center;">
                            <div style="display: flex; gap: 8px; align-items: center; justify-content: center; flex-wrap: nowrap;">
                                <a href="<?php echo e(route('admin.rekomendasi.undangan-pdf', ['jemaat' => $jemaat->id, 'jenis' => $tab, 'desain' => 'resmi'])); ?>"
                                   target="_blank"
                                   class="btn-rekom-surat"
                                   title="Cetak Format Surat Dinas Resmi PHMJ (Kop Surat, No. Surat & Tanda Tangan)">
                                    Surat Undangan
                                </a>
                                <a href="<?php echo e(route('admin.rekomendasi.undangan-pdf', ['jemaat' => $jemaat->id, 'jenis' => $tab, 'desain' => 'sertifikat'])); ?>"
                                   target="_blank"
                                   class="btn-rekom-sertifikat"
                                   title="Cetak Format Sertifikat Rekomendasi Full A4 (Bingkai Elegan Navy & Emas)">
                                    Sertifikat
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 48px; color: #94a3b8;">
                            <i class="fas fa-check-circle" style="font-size: 2rem; display: block; margin-bottom: 10px; opacity: 0.4; color: #10b981;"></i>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($search): ?>
                                Tidak ada hasil untuk "<strong><?php echo e($search); ?></strong>"
                            <?php elseif($tab === 'baptis'): ?>
                                Semua jemaat aktif usia ≥12 tahun telah dibaptis.
                            <?php else: ?>
                                Semua jemaat aktif usia ≥17 tahun yang sudah dibaptis telah mengikuti Sidi.
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                    </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($list->hasPages()): ?>
        <div class="pagination-wrapper" style="padding: 16px;">
            <?php echo e($list->links()); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views\admin\rekomendasi\index.blade.php ENDPATH**/ ?>