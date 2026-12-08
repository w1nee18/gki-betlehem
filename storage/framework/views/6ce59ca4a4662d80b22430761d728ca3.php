<?php $__env->startSection('title', 'Pelayanan Sakramen'); ?>
<?php $__env->startSection('content'); ?>

<style>
    .sakramen-page {
        max-width: 1280px;
        margin: 0 auto;
    }

    /* Hero Banner Header */
    .sakramen-hero {
        background: linear-gradient(135deg, #6F4E2E 0%, #8C643E 55%, #A67B52 100%);
        border-radius: 16px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 26px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        box-shadow: 0 10px 25px -8px rgba(140, 100, 62, 0.35);
        position: relative;
        overflow: hidden;
    }
    .sakramen-hero::after {
        content: "";
        position: absolute;
        right: -30px;
        top: -30px;
        width: 180px;
        height: 180px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.07);
        pointer-events: none;
    }
    .sakramen-hero h2 {
        margin: 0 0 6px 0;
        font-size: 1.45rem;
        font-weight: 700;
        color: #ffffff;
        letter-spacing: -0.01em;
    }
    .sakramen-hero p {
        margin: 0;
        font-size: 0.9rem;
        color: rgba(255, 255, 255, 0.88);
        max-width: 620px;
        line-height: 1.5;
    }
    .sakramen-hero-badge {
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.28);
        backdrop-filter: blur(4px);
        padding: 10px 16px;
        border-radius: 12px;
        text-align: right;
        flex-shrink: 0;
    }
    .sakramen-hero-badge span {
        display: block;
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        opacity: 0.85;
    }
    .sakramen-hero-badge strong {
        font-size: 0.95rem;
        font-weight: 700;
    }

    /* 4 Cards Grid Responsive */
    .layanan-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 30px;
    }

    .layanan-card {
        background: #ffffff;
        border: 1px solid #eadfd3;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 0 4px 14px rgba(30, 41, 59, 0.04);
        transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
    }
    .layanan-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(140, 100, 62, 0.12);
        border-color: #d6bfa9;
    }

    .layanan-card-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 14px;
    }
    .layanan-icon-box {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .layanan-step {
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        padding: 4px 10px;
        border-radius: 999px;
    }
    .layanan-title {
        font-size: 1.06rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 8px 0;
        line-height: 1.3;
    }
    .layanan-desc {
        font-size: 0.83rem;
        color: #64748b;
        line-height: 1.55;
        margin: 0 0 14px 0;
        min-height: 58px;
    }
    .layanan-syarat-box {
        background: #faf7f4;
        border: 1px solid #efe6dc;
        border-radius: 10px;
        padding: 11px 13px;
        margin-bottom: 18px;
        min-height: 82px;
    }
    .layanan-syarat-label {
        font-size: 0.69rem;
        font-weight: 700;
        color: #8C643E;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 5px;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .layanan-syarat-text {
        font-size: 0.79rem;
        color: #334155;
        line-height: 1.45;
    }
    .layanan-cta {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 11px 14px;
        background: #8C643E;
        color: #ffffff;
        font-size: 0.85rem;
        font-weight: 600;
        border-radius: 10px;
        text-decoration: none;
        transition: background 0.2s ease;
        box-sizing: border-box;
    }
    .layanan-cta:hover {
        background: #735030;
        color: #ffffff;
    }

    /* Riwayat Section */
    .riwayat-card {
        background: #ffffff;
        border: 1px solid #eadfd3;
        border-radius: 16px;
        padding: 22px 24px;
        box-shadow: 0 4px 14px rgba(30, 41, 59, 0.04);
    }
    .riwayat-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 1px solid #f1f5f9;
    }
    .riwayat-header h3 {
        margin: 0;
        font-size: 1.05rem;
        font-weight: 700;
        color: #1e293b;
    }

    .sakramen-table {
        width: 100%;
        border-collapse: collapse;
    }
    .sakramen-table th {
        background: #faf7f4;
        color: #64748b;
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 12px 14px;
        text-align: left;
        border-bottom: 1px solid #efe6dc;
        white-space: nowrap;
    }
    .sakramen-table td {
        padding: 14px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.86rem;
        color: #334155;
        vertical-align: middle;
    }
    .sakramen-table tbody tr:hover {
        background: #fcfaf8;
    }

    /* Pill Action Buttons - Anti Tabrakan */
    .aksi-group {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        flex-wrap: nowrap;
    }
    .btn-pill-detail {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 12px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        font-size: 0.79rem;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
        transition: all 0.15s ease;
    }
    .btn-pill-detail:hover {
        border-color: #8C643E;
        color: #8C643E;
        background: #fdf8f4;
    }
    .btn-pill-pdf {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 12px;
        border-radius: 8px;
        border: 1px solid #059669;
        background: #ecfdf5;
        color: #065f46;
        font-size: 0.79rem;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        transition: all 0.15s ease;
    }
    .btn-pill-pdf:hover {
        background: #059669;
        color: #ffffff;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 11px;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 700;
        white-space: nowrap;
    }
    .status-pill.approved { background: #dcfce7; color: #166534; }
    .status-pill.pending  { background: #fef3c7; color: #92400e; }
    .status-pill.rejected { background: #fee2e2; color: #991b1b; }

    /* Mobile Card View untuk Riwayat (Default Hidden di Desktop) */
    .mobile-riwayat-list {
        display: none;
    }

    /* Tablet & Laptop Kecil */
    @media (max-width: 1180px) {
        .layanan-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .layanan-desc,
        .layanan-syarat-box {
            min-height: auto;
        }
    }

    /* Smartphone */
    @media (max-width: 640px) {
        .sakramen-hero {
            flex-direction: column;
            align-items: flex-start;
            padding: 20px;
        }
        .sakramen-hero h2 {
            font-size: 1.22rem;
        }
        .sakramen-hero-badge {
            text-align: left;
            width: 100%;
            box-sizing: border-box;
        }
        .layanan-grid {
            grid-template-columns: 1fr;
            gap: 14px;
        }
        .riwayat-card {
            padding: 16px;
        }
        .desktop-table-wrap {
            display: none;
        }
        .mobile-riwayat-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .mobile-riwayat-item {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px;
            background: #fcfaf8;
        }
        .mobile-riwayat-actions {
            display: flex;
            gap: 8px;
            margin-top: 12px;
            padding-top: 10px;
            border-top: 1px dashed #e2e8f0;
        }
        .mobile-riwayat-actions > * {
            flex: 1;
            justify-content: center;
        }
    }
</style>

<?php
    $layananCards = [
        [
            'nomor'  => 'Pelayanan 01',
            'kode'   => 'Baptis',
            'judul'  => 'Baptisan Kudus',
            'accent' => '#0284c7',
            'softBg' => '#e0f2fe',
            'desc'   => 'Pelayanan sakramen baptisan kudus bagi anak maupun dewasa warga jemaat GKI Betlehem.',
            'syarat' => 'Kartu Keluarga (KK), Akta Nikah Orang Tua, Akta Kelahiran (opsional)',
            'icon'   => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg>',
        ],
        [
            'nomor'  => 'Pelayanan 02',
            'kode'   => 'Sidi',
            'judul'  => 'Peneguhan Sidi',
            'accent' => '#15803d',
            'softBg' => '#dcfce7',
            'desc'   => 'Pengakuan iman percaya bagi warga jemaat yang telah dibaptis dan menyelesaikan katekisasi.',
            'syarat' => 'Surat Baptis, Kartu Keluarga (KK), Akta Kelahiran',
            'icon'   => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/><path d="M12 7v6"/><path d="M9.5 9.5h5"/></svg>',
        ],
        [
            'nomor'  => 'Pelayanan 03',
            'kode'   => 'Pernikahan',
            'judul'  => 'Pemberkatan Pernikahan',
            'accent' => '#b45309',
            'softBg' => '#fef3c7',
            'desc'   => 'Pelayanan peneguhan dan pemberkatan nikah kudus di hadapan Tuhan dan jemaat.',
            'syarat' => 'Surat Baptis & Sidi, KK, KTP, Akta Lahir, N1–N4, Pas Foto 4×6',
            'icon'   => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>',
        ],
        [
            'nomor'  => 'Pelayanan 04',
            'kode'   => 'Pemakaman',
            'judul'  => 'Pelayanan Kedukaan',
            'accent' => '#475569',
            'softBg' => '#f1f5f9',
            'desc'   => 'Pelayanan ibadah penghiburan, pelepasan jenazah, dan pemakaman warga jemaat.',
            'syarat' => 'KTP / KK Almarhum, Surat Keterangan Kematian (RS / Kelurahan)',
            'icon'   => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20"/><path d="M7 7h10"/></svg>',
        ],
    ];
?>

<div class="sakramen-page">
    
    <div class="sakramen-hero">
        <div>
            <h2>Pelayanan Sakramen &amp; Gerejawi</h2>
            <p>Ajukan permohonan pelayanan gerejawi secara daring dan unggah dokumen persyaratan sesuai tata aturan GKI di Tanah Papua.</p>
        </div>
        <div class="sakramen-hero-badge">
            <span>Warga Jemaat</span>
            <strong><?php echo e($jemaat->nama); ?></strong>
        </div>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
        <div style="margin-bottom: 20px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 13px 16px; border-radius: 10px; font-size: 0.9rem; font-weight: 500;">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?>
        <div style="margin-bottom: 20px; background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; padding: 13px 16px; border-radius: 10px; font-size: 0.9rem; font-weight: 500;">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <div class="layanan-grid">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $layananCards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <div class="layanan-card">
                <div>
                    <div class="layanan-card-top">
                        <div class="layanan-icon-box" style="background: <?php echo e($card['softBg']); ?>; color: <?php echo e($card['accent']); ?>;">
                            <?php echo $card['icon']; ?>

                        </div>
                        <span class="layanan-step" style="background: <?php echo e($card['softBg']); ?>; color: <?php echo e($card['accent']); ?>;">
                            <?php echo e($card['nomor']); ?>

                        </span>
                    </div>

                    <h3 class="layanan-title"><?php echo e($card['judul']); ?></h3>
                    <p class="layanan-desc"><?php echo e($card['desc']); ?></p>

                    <div class="layanan-syarat-box">
                        <div class="layanan-syarat-label">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                            Berkas Wajib
                        </div>
                        <div class="layanan-syarat-text"><?php echo e($card['syarat']); ?></div>
                    </div>
                </div>

                <a href="<?php echo e(route('jemaat.sakramen.create', ['jenis' => $card['kode']])); ?>" class="layanan-cta">
                    <span>Ajukan Layanan</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
            </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </div>

    
    <div class="riwayat-card">
        <div class="riwayat-header">
            <h3>Riwayat Pengajuan Pelayanan</h3>
            <span style="font-size: 0.8rem; color: #64748b;">Total: <strong><?php echo e($pengajuanList->total()); ?></strong> pengajuan</span>
        </div>

        
        <div class="desktop-table-wrap" style="overflow-x: auto;">
            <table class="sakramen-table">
                <thead>
                    <tr>
                        <th style="width: 48px; text-align: center;">No</th>
                        <th>Jenis Pelayanan</th>
                        <th>Tgl Pengajuan</th>
                        <th>Keterangan</th>
                        <th>Jadwal &amp; Tempat</th>
                        <th style="text-align: center;">Status</th>
                        <th style="text-align: center; width: 230px;">Aksi &amp; Sertifikat</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $pengajuanList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php
                            $modalPayload = [
                                'jenis'         => $item->jenis_sakramen,
                                'tgl_pengajuan' => $item->tanggal_pengajuan ? \Carbon\Carbon::parse($item->tanggal_pengajuan)->translatedFormat('d F Y') : '-',
                                'tgl_laksana'   => $item->tanggal_pelaksanaan ? \Carbon\Carbon::parse($item->tanggal_pelaksanaan)->translatedFormat('d F Y') : 'Menunggu Jadwal',
                                'tempat'        => $item->tempat ?? '-',
                                'nomor_sert'    => $item->nomor_sertifikat ?? '',
                                'status'        => $item->status,
                                'catatan'       => $item->catatan_verifikasi ?? '',
                                'detail'        => $item->detail_data ?? [],
                                'dokumen'       => collect($item->dokumen_lampiran ?? [])->map(fn($d) => [
                                    'label' => $d['label'] ?? 'Berkas',
                                    'url'   => !empty($d['path']) ? asset('storage/' . $d['path']) : '',
                                ])->values(),
                                'sertifikat'    => $item->berkas_resmi ? route('jemaat.sakramen.download-sertifikat', $item) : '',
                            ];
                            $pillClass = match($item->status) {
                                'Disetujui', 'Selesai' => 'approved',
                                'Ditolak'              => 'rejected',
                                default                => 'pending',
                            };
                        ?>
                        <tr>
                            <td style="text-align: center; font-weight: 600; color: #64748b;"><?php echo e($pengajuanList->firstItem() + $i); ?></td>
                            <td>
                                <div style="font-weight: 700; color: #1e293b;"><?php echo e($item->jenis_sakramen); ?></div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->nomor_sertifikat): ?>
                                    <div style="font-size: 0.75rem; color: #8C643E; font-family: monospace;">No: <?php echo e($item->nomor_sertifikat); ?></div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td style="white-space: nowrap; color: #475569;">
                                <?php echo e($item->tanggal_pengajuan ? \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y') : '-'); ?>

                            </td>
                            <td style="font-size: 0.83rem; color: #475569;">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($item->detail_data)): ?>
                                    <?php $firstTwo = array_slice($item->detail_data, 0, 2, true); ?>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $firstTwo; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <div><span style="color: #64748b;"><?php echo e($k); ?>:</span> <strong><?php echo e($v); ?></strong></div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                <?php elseif($item->detailPernikahan): ?>
                                    Pasangan: <strong><?php echo e($item->detailPernikahan->nama_pasangan); ?></strong>
                                <?php elseif($item->detailPemakaman): ?>
                                    Almarhum/ah: <strong><?php echo e($item->detailPemakaman->nama_almarhum); ?></strong>
                                <?php else: ?>
                                    -
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td style="font-size: 0.83rem;">
                                <div style="font-weight: 600; color: #1e293b;">
                                    <?php echo e($item->tanggal_pelaksanaan ? \Carbon\Carbon::parse($item->tanggal_pelaksanaan)->format('d/m/Y') : 'Menunggu Jadwal'); ?>

                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->tempat): ?>
                                    <div style="font-size: 0.77rem; color: #64748b;"><?php echo e($item->tempat); ?></div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td style="text-align: center;">
                                <span class="status-pill <?php echo e($pillClass); ?>"><?php echo e($item->status); ?></span>
                            </td>
                            <td style="text-align: center;">
                                <div class="aksi-group">
                                    <button type="button" class="btn-pill-detail" onclick='lihatDetailSakramen(<?php echo json_encode($modalPayload, 15, 512) ?>)'>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                        <span>Detail</span>
                                    </button>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->berkas_resmi): ?>
                                        <a href="<?php echo e(route('jemaat.sakramen.download-sertifikat', $item)); ?>" class="btn-pill-pdf">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                            <span>Sertifikat</span>
                                        </a>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 38px 16px; color: #94a3b8;">
                                Belum ada riwayat pengajuan pelayanan. Silakan pilih salah satu dari 4 kartu layanan di atas.
                            </td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>

        
        <div class="mobile-riwayat-list">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $pengajuanList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <?php
                    $modalPayload = [
                        'jenis'         => $item->jenis_sakramen,
                        'tgl_pengajuan' => $item->tanggal_pengajuan ? \Carbon\Carbon::parse($item->tanggal_pengajuan)->translatedFormat('d F Y') : '-',
                        'tgl_laksana'   => $item->tanggal_pelaksanaan ? \Carbon\Carbon::parse($item->tanggal_pelaksanaan)->translatedFormat('d F Y') : 'Menunggu Jadwal',
                        'tempat'        => $item->tempat ?? '-',
                        'nomor_sert'    => $item->nomor_sertifikat ?? '',
                        'status'        => $item->status,
                        'catatan'       => $item->catatan_verifikasi ?? '',
                        'detail'        => $item->detail_data ?? [],
                        'dokumen'       => collect($item->dokumen_lampiran ?? [])->map(fn($d) => [
                            'label' => $d['label'] ?? 'Berkas',
                            'url'   => !empty($d['path']) ? asset('storage/' . $d['path']) : '',
                        ])->values(),
                        'sertifikat'    => $item->berkas_resmi ? route('jemaat.sakramen.download-sertifikat', $item) : '',
                    ];
                    $pillClass = match($item->status) {
                        'Disetujui', 'Selesai' => 'approved',
                        'Ditolak'              => 'rejected',
                        default                => 'pending',
                    };
                ?>
                <div class="mobile-riwayat-item">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; margin-bottom: 8px;">
                        <div>
                            <div style="font-weight: 700; font-size: 0.96rem; color: #1e293b;"><?php echo e($item->jenis_sakramen); ?></div>
                            <div style="font-size: 0.76rem; color: #64748b;">Diajukan: <?php echo e($item->tanggal_pengajuan ? \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y') : '-'); ?></div>
                        </div>
                        <span class="status-pill <?php echo e($pillClass); ?>"><?php echo e($item->status); ?></span>
                    </div>
                    <div style="font-size: 0.82rem; color: #475569; line-height: 1.5;">
                        <div><strong>Pelaksanaan:</strong> <?php echo e($item->tanggal_pelaksanaan ? \Carbon\Carbon::parse($item->tanggal_pelaksanaan)->format('d/m/Y') : 'Menunggu Jadwal'); ?></div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->tempat): ?>
                            <div><strong>Tempat:</strong> <?php echo e($item->tempat); ?></div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <div class="mobile-riwayat-actions">
                        <button type="button" class="btn-pill-detail" onclick='lihatDetailSakramen(<?php echo json_encode($modalPayload, 15, 512) ?>)'>
                            Lihat Detail
                        </button>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->berkas_resmi): ?>
                            <a href="<?php echo e(route('jemaat.sakramen.download-sertifikat', $item)); ?>" class="btn-pill-pdf">
                                Unduh Sertifikat
                            </a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <div style="text-align: center; padding: 28px 12px; color: #94a3b8; font-size: 0.86rem;">
                    Belum ada riwayat pengajuan pelayanan.
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pengajuanList->hasPages()): ?>
            <div class="pagination-wrapper" style="padding-top: 16px;"><?php echo e($pengajuanList->links()); ?></div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>


<div id="modalDetailSakramen" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.55); z-index: 9999; align-items: center; justify-content: center; padding: 16px;" onclick="if(event.target===this) tutupDetailSakramen()">
    <div style="background: #ffffff; border-radius: 16px; width: 100%; max-width: 620px; max-height: 88vh; overflow-y: auto; box-shadow: 0 24px 48px rgba(0,0,0,0.22);">
        <div style="display: flex; justify-content: space-between; align-items: center; padding: 18px 22px; border-bottom: 1px solid #f1f5f9;">
            <h3 id="mdlSakramenTitle" style="margin: 0; font-size: 1.06rem; font-weight: 700; color: #1e293b;">Detail Pengajuan</h3>
            <button type="button" onclick="tutupDetailSakramen()" style="background: none; border: none; font-size: 1.4rem; color: #64748b; cursor: pointer; line-height: 1;">&times;</button>
        </div>
        <div id="mdlSakramenBody" style="padding: 20px 22px; font-size: 0.88rem; color: #334155;"></div>
        <div style="padding: 14px 22px; border-top: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
            <div id="mdlSertifikatBtnWrap"></div>
            <button type="button" onclick="tutupDetailSakramen()" style="padding: 8px 18px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; color: #334155; font-weight: 600; cursor: pointer;">Tutup</button>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    function lihatDetailSakramen(data) {
        document.getElementById('mdlSakramenTitle').textContent = 'Detail Pelayanan ' + data.jenis;

        let html = `
            <div style="background:#faf7f4; border:1px solid #efe6dc; border-radius:10px; padding:14px 16px; margin-bottom:18px;">
                <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(210px, 1fr)); gap:10px;">
                    <div><span style="color:#64748b;">Tgl Pengajuan:</span> <strong>${data.tgl_pengajuan}</strong></div>
                    <div><span style="color:#64748b;">Status:</span> <strong>${data.status}</strong></div>
                    <div><span style="color:#64748b;">Pelaksanaan:</span> <strong>${data.tgl_laksana}</strong></div>
                    <div><span style="color:#64748b;">Tempat:</span> <strong>${data.tempat}</strong></div>
                    ${data.nomor_sert ? `<div style="grid-column:1/-1;"><span style="color:#64748b;">Nomor Sertifikat:</span> <strong style="color:#8C643E;">${data.nomor_sert}</strong></div>` : ''}
                </div>
                ${data.catatan ? `<div style="margin-top:10px; padding-top:10px; border-top:1px dashed #d6bfa9; color:#334155;"><strong>Catatan Sekretariat:</strong> ${data.catatan}</div>` : ''}
            </div>
        `;

        if (data.detail && Object.keys(data.detail).length > 0) {
            html += `<div style="font-weight:700; color:#8C643E; margin-bottom:8px; font-size:0.78rem; text-transform:uppercase; letter-spacing:0.04em;">Data Isian Pemohon</div>
                     <table style="width:100%; border-collapse:collapse; margin-bottom:18px;">`;
            for (const [k, v] of Object.entries(data.detail)) {
                html += `<tr style="border-bottom:1px solid #f1f5f9;">
                            <td style="padding:7px 0; color:#64748b; width:44%;">${k}</td>
                            <td style="padding:7px 0; font-weight:600; color:#1e293b;">${v || '-'}</td>
                         </tr>`;
            }
            html += `</table>`;
        }

        if (data.dokumen && data.dokumen.length > 0) {
            html += `<div style="font-weight:700; color:#8C643E; margin-bottom:8px; font-size:0.78rem; text-transform:uppercase; letter-spacing:0.04em;">Dokumen Persyaratan Terlampir</div>
                     <div style="display:flex; flex-direction:column; gap:8px;">`;
            data.dokumen.forEach(doc => {
                html += `<div style="display:flex; justify-content:space-between; align-items:center; padding:9px 12px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; gap:10px;">
                            <span>${doc.label}</span>
                            ${doc.url ? `<a href="${doc.url}" target="_blank" style="color:#8C643E; font-weight:600; text-decoration:none; white-space:nowrap;">Buka Berkas &rarr;</a>` : '<span style="color:#94a3b8;">-</span>'}
                         </div>`;
            });
            html += `</div>`;
        }

        document.getElementById('mdlSakramenBody').innerHTML = html;

        const certWrap = document.getElementById('mdlSertifikatBtnWrap');
        if (data.sertifikat) {
            certWrap.innerHTML = `<a href="${data.sertifikat}" style="display:inline-flex; align-items:center; gap:6px; padding:9px 16px; border-radius:8px; background:#059669; color:#ffffff; font-weight:600; font-size:0.84rem; text-decoration:none;">Download Sertifikat Resmi (PDF)</a>`;
        } else {
            certWrap.innerHTML = '';
        }

        document.getElementById('modalDetailSakramen').style.display = 'flex';
    }

    function tutupDetailSakramen() {
        document.getElementById('modalDetailSakramen').style.display = 'none';
    }
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/pages/jemaat/sakramen/index.blade.php ENDPATH**/ ?>