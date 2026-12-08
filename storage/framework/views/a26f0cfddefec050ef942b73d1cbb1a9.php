<?php $__env->startSection('title', 'Migrasi Data - GKI Betlehem'); ?>

<?php $__env->startSection('content'); ?>
<style>
    :root {
        --gki-bronze: #7c5832;
        --gki-bronze-dark: #5f4224;
        --gki-bronze-soft: #f5efe6;
        --gki-linen: #faf7f2;
        --gki-border: #e6dfd5;
        --gki-ink: #1e293b;
        --gki-muted: #5b6472;
    }

    /* ── Header Halaman (Kontras Tinggi & Ramah Semua Usia) ── */
    .mig-hero {
        background: #ffffff;
        border: 1px solid var(--gki-border);
        border-left: 5px solid var(--gki-bronze);
        border-radius: 16px;
        padding: 24px 28px;
        margin-bottom: 26px;
        box-shadow: 0 4px 16px rgba(124, 88, 50, 0.06);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 20px;
    }
    .mig-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: var(--gki-bronze-soft);
        color: var(--gki-bronze);
        font-size: 0.78rem;
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 999px;
        margin-bottom: 8px;
        letter-spacing: 0.3px;
    }
    .mig-hero-title {
        margin: 0 0 6px 0 !important;
        font-size: 1.5rem !important;
        font-weight: 800 !important;
        color: var(--gki-ink) !important;
        line-height: 1.25;
    }
    .mig-hero-desc {
        margin: 0;
        font-size: 0.94rem;
        color: var(--gki-muted);
        max-width: 640px;
        line-height: 1.5;
    }
    .mig-flow-pills {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        background: var(--gki-linen);
        border: 1px solid var(--gki-border);
        padding: 10px 14px;
        border-radius: 12px;
    }
    .mig-flow-pill {
        font-size: 0.82rem;
        font-weight: 600;
        color: var(--gki-ink);
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .mig-flow-pill span {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: var(--gki-bronze);
        color: #ffffff;
        font-size: 0.74rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    /* ── Section & Module Cards ── */
    .mig-section-head {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 26px 0 14px 0;
    }
    .mig-section-head h3 {
        margin: 0 !important;
        font-size: 1.05rem !important;
        font-weight: 700 !important;
        color: var(--gki-ink) !important;
    }
    .mig-section-line {
        flex: 1;
        height: 1px;
        background: var(--gki-border);
    }
    .mig-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(min(100%, 300px), 1fr));
        gap: 18px;
    }
    .mig-card {
        background: #ffffff;
        border: 1px solid var(--gki-border);
        border-radius: 16px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 16px;
        cursor: pointer;
        transition: all 0.22s ease;
        box-shadow: 0 2px 10px rgba(30, 41, 59, 0.03);
    }
    .mig-card:hover {
        border-color: var(--gki-bronze);
        transform: translateY(-3px);
        box-shadow: 0 12px 24px rgba(124, 88, 50, 0.12);
    }
    .mig-card-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
    }
    .mig-card-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: var(--gki-bronze-soft);
        color: var(--gki-bronze);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: all 0.2s;
    }
    .mig-card:hover .mig-card-icon {
        background: var(--gki-bronze);
        color: #ffffff;
    }
    .mig-card-order {
        font-size: 0.75rem;
        font-weight: 700;
        color: var(--gki-bronze);
        background: var(--gki-linen);
        border: 1px solid var(--gki-border);
        padding: 3px 9px;
        border-radius: 999px;
    }
    .mig-card-title {
        font-size: 1.06rem !important;
        font-weight: 700 !important;
        color: var(--gki-ink) !important;
        margin: 0 0 6px 0 !important;
    }
    .mig-card-desc {
        font-size: 0.88rem;
        color: var(--gki-muted);
        margin: 0;
        line-height: 1.5;
    }
    .mig-card-footer {
        padding-top: 12px;
        border-top: 1px dashed var(--gki-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.83rem;
    }
    .mig-card-cta {
        font-weight: 700;
        color: var(--gki-bronze);
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    /* ── Pop-up Modal Baru: Top Horizontal Stepper & Option Cards ── */
    .mig-modal-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.52);
        backdrop-filter: blur(3px);
        z-index: 2000;
        align-items: center;
        justify-content: center;
        padding: 18px;
    }
    .mig-modal-backdrop.open {
        display: flex;
    }
    .mig-modal-box {
        background: #ffffff;
        width: 100%;
        max-width: 740px;
        max-height: 92vh;
        display: flex;
        flex-direction: column;
        border-radius: 20px;
        border: 1px solid var(--gki-border);
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.24);
        overflow: hidden;
        animation: migSlideUp 0.22s ease-out;
    }
    @keyframes migSlideUp {
        from { opacity: 0; transform: translateY(14px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .mig-modal-header {
        background: var(--gki-linen);
        padding: 18px 24px;
        border-bottom: 1px solid var(--gki-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .mig-modal-header h3 {
        margin: 0 !important;
        font-size: 1.15rem !important;
        font-weight: 800 !important;
        color: var(--gki-ink) !important;
    }
    .mig-modal-sub {
        font-size: 0.82rem;
        color: var(--gki-muted);
        margin-top: 2px;
    }
    .mig-close-btn {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: #ffffff;
        border: 1px solid var(--gki-border);
        color: var(--gki-ink);
        font-size: 1.1rem;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.15s;
    }
    .mig-close-btn:hover {
        background: #fee2e2;
        border-color: #fecaca;
        color: #dc2626;
    }

    /* Horizontal Progress Stepper */
    .mig-top-stepper {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        background: #ffffff;
        border-bottom: 1px solid var(--gki-border);
        padding: 14px 24px;
        gap: 12px;
    }
    .mig-hstep {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 12px;
        border-radius: 12px;
        background: #f8fafc;
        border: 1px solid transparent;
        opacity: 0.6;
        transition: all 0.2s;
    }
    .mig-hstep.active {
        opacity: 1;
        background: var(--gki-bronze-soft);
        border-color: #decbb3;
    }
    .mig-hstep-num {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: #cbd5e1;
        color: #334155;
        font-size: 0.84rem;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .mig-hstep.active .mig-hstep-num {
        background: var(--gki-bronze);
        color: #ffffff;
    }
    .mig-hstep-title {
        font-size: 0.86rem;
        font-weight: 700;
        color: var(--gki-ink);
        line-height: 1.2;
    }
    .mig-hstep-sub {
        font-size: 0.74rem;
        color: var(--gki-muted);
    }
    @media (max-width: 640px) {
        .mig-top-stepper {
            grid-template-columns: 1fr;
            padding: 12px 16px;
        }
    }

    .mig-modal-scroll {
        padding: 22px 24px;
        overflow-y: auto;
        flex: 1;
    }

    /* Pilihan Kartu Besar (Ramah Boomers & Gen Z) */
    .mig-choice-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
        margin-bottom: 18px;
    }
    @media (max-width: 600px) {
        .mig-choice-grid {
            grid-template-columns: 1fr;
        }
    }
    .mig-choice-card {
        border: 2px solid var(--gki-border);
        border-radius: 14px;
        padding: 16px;
        cursor: pointer;
        background: #ffffff;
        transition: all 0.18s;
        position: relative;
    }
    .mig-choice-card:hover {
        border-color: #bfa181;
    }
    .mig-choice-card.selected {
        border-color: var(--gki-bronze);
        background: var(--gki-linen);
    }
    .mig-choice-badge {
        display: inline-block;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 6px;
        background: var(--gki-bronze-soft);
        color: var(--gki-bronze);
        margin-bottom: 8px;
    }
    .mig-choice-title {
        font-size: 0.96rem;
        font-weight: 700;
        color: var(--gki-ink);
        margin-bottom: 4px;
    }
    .mig-choice-desc {
        font-size: 0.82rem;
        color: var(--gki-muted);
        line-height: 1.45;
    }

    .mig-guide-note {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 0.84rem;
        color: #334155;
        margin-bottom: 18px;
        line-height: 1.5;
    }

    .mig-btn-bronze {
        background: var(--gki-bronze);
        color: #ffffff !important;
        border: none;
        border-radius: 10px;
        padding: 11px 20px;
        font-size: 0.9rem;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        transition: background 0.18s;
    }
    .mig-btn-bronze:hover {
        background: var(--gki-bronze-dark);
    }
    .mig-btn-bronze:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
    .mig-btn-outline {
        background: #ffffff;
        color: var(--gki-ink);
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 10px 18px;
        font-size: 0.88rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s;
    }
    .mig-btn-outline:hover {
        background: #f1f5f9;
    }

    /* Riwayat Log */
    .mig-log-wrap {
        margin-top: 20px;
        border: 1px solid var(--gki-border);
        border-radius: 12px;
        overflow: hidden;
    }
    .mig-log-titlebar {
        background: var(--gki-linen);
        padding: 10px 14px;
        border-bottom: 1px solid var(--gki-border);
        font-size: 0.82rem;
        font-weight: 700;
        color: var(--gki-ink);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .mig-log-list {
        max-height: 155px;
        overflow-y: auto;
        background: #ffffff;
    }
    .mig-log-row {
        padding: 10px 14px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        font-size: 0.82rem;
    }
    .mig-log-row:last-child {
        border-bottom: none;
    }
    .mig-badge-ok {
        background: #dcfce7;
        color: #166534;
        padding: 2px 8px;
        border-radius: 999px;
        font-weight: 700;
        font-size: 0.72rem;
    }
    .mig-badge-warn {
        background: #fef3c7;
        color: #92400e;
        padding: 2px 8px;
        border-radius: 999px;
        font-weight: 700;
        font-size: 0.72rem;
    }
    .mig-badge-err {
        background: #fee2e2;
        color: #991b1b;
        padding: 2px 8px;
        border-radius: 999px;
        font-weight: 700;
        font-size: 0.72rem;
    }

    /* Dropzone Upload */
    .mig-dropzone {
        border: 2px dashed #bfa181;
        border-radius: 16px;
        padding: 34px 20px;
        text-align: center;
        background: var(--gki-linen);
        cursor: pointer;
        transition: all 0.2s;
    }
    .mig-dropzone:hover {
        border-color: var(--gki-bronze);
        background: var(--gki-bronze-soft);
    }

    .mig-modal-footer {
        padding: 14px 24px;
        background: #ffffff;
        border-top: 1px solid var(--gki-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    @media (max-width: 480px) {
        .mig-hero { padding: 18px 16px; }
        .mig-hero-title { font-size: 1.25rem !important; }
        .mig-flow-pills { width: 100%; justify-content: space-between; }
        .mig-modal-backdrop { padding: 10px; }
        .mig-modal-header { padding: 14px 16px; }
        .mig-modal-scroll { padding: 16px; }
        .mig-modal-footer { padding: 12px 16px; flex-direction: column-reverse; }
        .mig-modal-footer button, .mig-modal-footer a { width: 100%; justify-content: center; }
        .mig-log-row { flex-direction: column; align-items: flex-start; }
    }

    .mig-hero {
        padding: 18px 22px;
        margin-bottom: 18px;
    }
    .mig-hero-title {
        font-size: 1.32rem !important;
    }
    .mig-hero-desc {
        font-size: 0.86rem;
    }
    .mig-groups-board {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
        align-items: start;
    }
    .mig-group-column {
        background: #faf7f2;
        border: 1px solid var(--gki-border);
        border-radius: 16px;
        padding: 16px;
    }
    .mig-group-column .mig-section-head {
        margin: 0 0 12px 0;
    }
    .mig-group-column .mig-section-head h3 {
        font-size: 0.96rem !important;
        color: var(--gki-bronze) !important;
    }
    .mig-group-column .mig-grid {
        grid-template-columns: 1fr;
        gap: 12px;
    }
    .mig-group-column .mig-card {
        padding: 15px 16px;
        gap: 10px;
        border-radius: 13px;
    }
    .mig-group-column .mig-card-icon {
        width: 40px;
        height: 40px;
    }
    .mig-group-column .mig-card-title {
        font-size: 0.96rem !important;
        margin-bottom: 4px !important;
    }
    .mig-group-column .mig-card-desc {
        font-size: 0.81rem;
        line-height: 1.4;
    }
    .mig-group-column .mig-card-footer {
        padding-top: 9px;
        font-size: 0.78rem;
    }
    @media (max-width: 1180px) {
        .mig-groups-board {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (max-width: 720px) {
        .mig-groups-board {
            grid-template-columns: 1fr;
        }
    }
</style>


<div class="mig-hero">
    <div>
        <div class="mig-hero-badge">
            <i data-lucide="file-spreadsheet" style="width: 15px; height: 15px;"></i>
            PUSAT MIGRASI &amp; PEMBARUAN MASSAL
        </div>
        <h2 class="mig-hero-title">Migrasi Data &amp; Import Excel</h2>
        <p class="mig-hero-desc">
            Kelola perpindahan data baru maupun pembaruan massal melalui template Excel 2-sheet. Baris yang valid langsung tersimpan, sementara baris yang keliru dapat diunduh kembali untuk diperbaiki.
        </p>
    </div>

    <div class="mig-flow-pills">
        <div class="mig-flow-pill"><span>1</span> Unduh Template</div>
        <div style="color: #94a3b8;">→</div>
        <div class="mig-flow-pill"><span>2</span> Isi / Edit Excel</div>
        <div style="color: #94a3b8;">→</div>
        <div class="mig-flow-pill"><span>3</span> Validasi Otomatis</div>
    </div>
</div>

<?php
    $grouped = collect($modules)->groupBy('group');
    $seq = 1;
?>

<div class="mig-groups-board">
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $grouped; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $groupName => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
    <div class="mig-group-column">
        <div class="mig-section-head">
            <h3><?php echo e($groupName); ?></h3>
            <div class="mig-section-line"></div>
        </div>

        <div class="mig-grid">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mod): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <?php
                $modLogs = $logsByModule[$mod['key']] ?? collect();
                $lastLog = $modLogs->first();
            ?>
            <div class="mig-card" onclick="openMigrationModal('<?php echo e($mod['key']); ?>')">
                <div>
                    <div class="mig-card-top">
                        <div class="mig-card-icon">
                            <i data-lucide="<?php echo e($mod['icon']); ?>"></i>
                        </div>
                        <span class="mig-card-order">Urutan #<?php echo e(str_pad($seq++, 2, '0', STR_PAD_LEFT)); ?></span>
                    </div>
                    <div style="margin-top: 14px;">
                        <h4 class="mig-card-title"><?php echo e($mod['title']); ?></h4>
                        <p class="mig-card-desc"><?php echo e($mod['subtitle']); ?></p>
                    </div>
                </div>

                <div class="mig-card-footer">
                    <span style="color: var(--gki-muted);">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($lastLog): ?>
                            Terakhir: <strong><?php echo e($lastLog->jumlah_sukses); ?></strong> data masuk
                        <?php else: ?>
                            Belum pernah dimigrasi
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </span>
                    <span class="mig-card-cta">
                        Mulai Migrasi <i data-lucide="arrow-right" style="width: 15px; height: 15px;"></i>
                    </span>
                </div>
            </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
    </div>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
</div>

<script>
    window.MIGRATION_MODULES = <?php echo json_encode($modules, 15, 512) ?>;
    window.MIGRATION_LOGS = <?php echo json_encode($logsByModule, 15, 512) ?>;
    window.MIGRATION_ROUTES = {
        template: "<?php echo e(url('admin/migrasi-data')); ?>",
        upload: "<?php echo e(url('admin/migrasi-data')); ?>",
        downloadError: "<?php echo e(url('admin/migrasi-data/log')); ?>",
        downloadSource: "<?php echo e(url('admin/migrasi-data/log')); ?>"
    };
</script>


<div class="mig-modal-backdrop" id="migModalBackdrop">
    <div class="mig-modal-box">
        <div class="mig-modal-header">
            <div>
                <h3 id="migModalTitle">Migrasi Data</h3>
                <div class="mig-modal-sub" id="migModalSubtitle">Ikuti 3 langkah mudah di bawah ini untuk memproses file Excel Anda.</div>
            </div>
            <button type="button" class="mig-close-btn" onclick="closeMigrationModal()" title="Tutup">✕</button>
        </div>

        
        <div class="mig-top-stepper">
            <div class="mig-hstep active" id="stepIndicator1">
                <div class="mig-hstep-num">1</div>
                <div>
                    <div class="mig-hstep-title">Siapkan Template</div>
                    <div class="mig-hstep-sub">Kosong atau Dengan Data</div>
                </div>
            </div>
            <div class="mig-hstep" id="stepIndicator2">
                <div class="mig-hstep-num">2</div>
                <div>
                    <div class="mig-hstep-title">Unggah File Excel</div>
                    <div class="mig-hstep-sub">Pilih mode simpan</div>
                </div>
            </div>
            <div class="mig-hstep" id="stepIndicator3">
                <div class="mig-hstep-num">3</div>
                <div>
                    <div class="mig-hstep-title">Hasil &amp; Koreksi</div>
                    <div class="mig-hstep-sub">Ringkasan validasi</div>
                </div>
            </div>
        </div>

        
        <div class="mig-modal-scroll">
            
            <div id="migStep1">
                <div style="font-size: 0.88rem; font-weight: 700; color: var(--gki-ink); margin-bottom: 10px;">
                    Pilih jenis template Excel yang ingin diunduh:
                </div>

                <div class="mig-choice-grid">
                    <div class="mig-choice-card selected" id="choiceEmptyCard" onclick="selectTemplateOption(false)">
                        <span class="mig-choice-badge">INPUT DATA BARU</span>
                        <div class="mig-choice-title">Template Kosong</div>
                        <div class="mig-choice-desc">
                            Berisi header kolom kosong siap diisi data baru dari awal.
                        </div>
                    </div>

                    <div class="mig-choice-card" id="choiceWithDataCard" onclick="selectTemplateOption(true)">
                        <span class="mig-choice-badge">EDIT MASSAL</span>
                        <div class="mig-choice-title">Tarik Dengan Data</div>
                        <div class="mig-choice-desc">
                            Menarik seluruh data dari database ke Excel agar bisa diedit lalu diunggah ulang.
                        </div>
                    </div>
                </div>

                <input type="checkbox" id="migWithDataToggle" style="display: none;">

                <div class="mig-guide-note">
                    <strong>Panduan 2-Sheet:</strong> Isi data hanya pada <strong>Sheet 1 (Data_Migrasi)</strong> mulai baris ke-2. Gunakan <strong>Sheet 2 (Panduan_&amp;_Contoh)</strong> untuk melihat format tanggal (<code>YYYY-MM-DD</code>) dan daftar referensi nama yang terdaftar.
                </div>

                <div style="display: flex; justify-content: center;">
                    <a href="#" id="migDownloadTemplateBtn" class="mig-btn-bronze" style="width: 100%; max-width: 340px;">
                        <i data-lucide="download" style="width: 18px; height: 18px;"></i>
                        <span id="migDownloadBtnLabel">Unduh Template Kosong (.xlsx)</span>
                    </a>
                </div>

                <div class="mig-log-wrap">
                    <div class="mig-log-titlebar">
                        <span>Riwayat Migrasi Modul Ini</span>
                        <span style="font-weight: 500; color: var(--gki-muted);">Otomatis tercatat</span>
                    </div>
                    <div class="mig-log-list" id="migLogListContainer"></div>
                </div>
            </div>

            
            <div id="migStep2" style="display: none;">
                <div style="font-size: 0.88rem; font-weight: 700; color: var(--gki-ink); margin-bottom: 10px;">
                    1. Pilih cara sistem memproses data Anda:
                </div>

                <div class="mig-choice-grid" style="margin-bottom: 18px;">
                    <div class="mig-choice-card selected" id="modeInsertCard" onclick="selectUploadMode('insert')">
                        <div class="mig-choice-title">Tambah Data Baru (Insert)</div>
                        <div class="mig-choice-desc">
                            Menolak baris jika kunci unik (NIK / Nama) sudah terdaftar di database.
                        </div>
                    </div>
                    <div class="mig-choice-card" id="modeUpsertCard" onclick="selectUploadMode('upsert')">
                        <div class="mig-choice-title">Perbarui &amp; Tambah (Update)</div>
                        <div class="mig-choice-desc">
                            Memperbarui data yang sudah ada dan menambahkan data baru secara bersamaan.
                        </div>
                    </div>
                </div>

                <input type="hidden" id="migUploadMode" value="insert">

                <div style="font-size: 0.88rem; font-weight: 700; color: var(--gki-ink); margin-bottom: 10px;">
                    2. Pilih file Excel yang sudah diisi:
                </div>

                <div class="mig-dropzone" onclick="document.getElementById('migExcelInput').click()">
                    <i data-lucide="file-spreadsheet" style="width: 42px; height: 42px; color: var(--gki-bronze); margin-bottom: 10px;"></i>
                    <div style="font-weight: 700; color: var(--gki-ink); font-size: 0.98rem;" id="migSelectedFileName">
                        Klik di area ini untuk memilih file Excel (.xlsx)
                    </div>
                    <div style="font-size: 0.82rem; color: var(--gki-muted); margin-top: 6px; max-width: 460px; margin-inline: auto;">
                        Data yang valid akan langsung tersimpan. Jika ada baris yang salah, Anda dapat mengunduh file Excel koreksi pada langkah berikutnya.
                    </div>
                    <input type="file" id="migExcelInput" accept=".xlsx,.xls" style="display: none;" onchange="handleMigFileSelected(this)">
                </div>

                <div id="migUploadAlert" style="display: none; margin-top: 14px; padding: 12px 14px; border-radius: 10px; background: #fee2e2; border: 1px solid #fecaca; color: #991b1b; font-size: 0.85rem; font-weight: 600;"></div>
            </div>

            
            <div id="migStep3" style="display: none;">
                <div id="migResultContainer"></div>
            </div>
        </div>

        
        <div class="mig-modal-footer" id="migModalFooter"></div>
    </div>
</div>

<script>
    let currentMigModule = null;

    function openMigrationModal(moduleKey) {
        currentMigModule = moduleKey;
        const mod = window.MIGRATION_MODULES[moduleKey];
        if (!mod) return;

        document.getElementById('migModalTitle').textContent = 'Migrasi ' + mod.title;
        document.getElementById('migModalSubtitle').textContent = mod.subtitle;
        document.getElementById('migExcelInput').value = '';
        document.getElementById('migSelectedFileName').textContent = 'Klik di area ini untuk memilih file Excel (.xlsx)';
        document.getElementById('migUploadAlert').style.display = 'none';

        selectTemplateOption(false);
        renderModuleLogs(moduleKey);
        goToMigStep(1);

        document.getElementById('migModalBackdrop').classList.add('open');
        if (window.lucide) lucide.createIcons();
    }

    function closeMigrationModal() {
        document.getElementById('migModalBackdrop').classList.remove('open');
    }

    function selectTemplateOption(withData) {
        document.getElementById('migWithDataToggle').checked = withData;
        document.getElementById('choiceEmptyCard').classList.toggle('selected', !withData);
        document.getElementById('choiceWithDataCard').classList.toggle('selected', withData);
        document.getElementById('migDownloadBtnLabel').textContent = withData
            ? 'Unduh Excel Dengan Data (.xlsx)'
            : 'Unduh Template Kosong (.xlsx)';

        updateTemplateDownloadLink();
        selectUploadMode(withData ? 'upsert' : 'insert');
    }

    function selectUploadMode(mode) {
        document.getElementById('migUploadMode').value = mode;
        document.getElementById('modeInsertCard').classList.toggle('selected', mode === 'insert');
        document.getElementById('modeUpsertCard').classList.toggle('selected', mode === 'upsert');
    }

    function goToMigStep(step) {
        [1, 2, 3].forEach(s => {
            document.getElementById('migStep' + s).style.display = (s === step) ? 'block' : 'none';
            const ind = document.getElementById('stepIndicator' + s);
            if (s <= step) ind.classList.add('active');
            else ind.classList.remove('active');
        });

        const footer = document.getElementById('migModalFooter');
        const hasFile = document.getElementById('migExcelInput').files.length > 0;

        if (step === 1) {
            footer.innerHTML = `
                <button type="button" class="mig-btn-outline" onclick="closeMigrationModal()">Batal</button>
                <button type="button" class="mig-btn-bronze" onclick="goToMigStep(2)">Lanjut Unggah File →</button>
            `;
        } else if (step === 2) {
            footer.innerHTML = `
                <button type="button" class="mig-btn-outline" onclick="goToMigStep(1)">← Kembali</button>
                <button type="button" class="mig-btn-bronze" id="migStartProcessBtn" onclick="submitMigrationFile()" ${hasFile ? '' : 'disabled'}>
                    Mulai Proses Migrasi →
                </button>
            `;
        } else if (step === 3) {
            footer.innerHTML = `
                <button type="button" class="mig-btn-outline" onclick="goToMigStep(2)">← Unggah File Perbaikan</button>
                <button type="button" class="mig-btn-bronze" onclick="window.location.reload()">Selesai &amp; Muat Ulang</button>
            `;
        }
    }

    function updateTemplateDownloadLink() {
        if (!currentMigModule) return;
        const withData = document.getElementById('migWithDataToggle').checked ? 1 : 0;
        const btn = document.getElementById('migDownloadTemplateBtn');
        btn.href = `${window.MIGRATION_ROUTES.template}/${currentMigModule}/template?with_data=${withData}`;
    }

    function handleMigFileSelected(input) {
        const file = input.files[0];
        const btn = document.getElementById('migStartProcessBtn');
        if (file) {
            document.getElementById('migSelectedFileName').innerHTML = `<span style="color: var(--gki-bronze);">✓ File siap diproses:</span> ${file.name}`;
            if (btn) btn.disabled = false;
        } else {
            document.getElementById('migSelectedFileName').textContent = 'Klik di area ini untuk memilih file Excel (.xlsx)';
            if (btn) btn.disabled = true;
        }
    }

    function renderModuleLogs(moduleKey) {
        const container = document.getElementById('migLogListContainer');
        const logs = window.MIGRATION_LOGS[moduleKey] || [];

        if (logs.length === 0) {
            container.innerHTML = '<div style="padding: 18px; text-align: center; color: #94a3b8; font-size: 0.83rem;">Belum ada riwayat migrasi pada modul ini.</div>';
            return;
        }

        container.innerHTML = logs.map(log => {
            const badgeClass = log.jumlah_gagal == 0 ? 'mig-badge-ok' : (log.jumlah_sukses > 0 ? 'mig-badge-warn' : 'mig-badge-err');
            const modeText = log.mode === 'upsert' ? 'Update/Insert' : 'Insert';
            const userName = log.user ? log.user.nama : 'Sekretaris';
            const dt = new Date(log.created_at).toLocaleString('id-ID');
            const errBtn = log.file_error
                ? `<a href="${window.MIGRATION_ROUTES.downloadError}/${log.id}/error" style="background:#fee2e2; color:#b91c1c; padding:3px 8px; border-radius:6px; font-weight:700; text-decoration:none; font-size:0.74rem;">⬇ Gagal (${log.jumlah_gagal})</a>`
                : '';

            return `
                <div class="mig-log-row">
                    <div>
                        <div style="font-weight: 700; color: var(--gki-ink); display:flex; align-items:center; gap:6px; flex-wrap:wrap;">
                            <span>${log.nama_file}</span>
                            <span class="${badgeClass}">${log.status}</span>
                            <span style="background:var(--gki-bronze-soft); color:var(--gki-bronze); padding:2px 7px; border-radius:6px; font-size:0.71rem; font-weight:700;">${modeText}</span>
                        </div>
                        <div style="color: var(--gki-muted); font-size: 0.75rem; margin-top: 3px;">
                            Oleh ${userName} • ${dt} • <strong>${log.jumlah_sukses}</strong> masuk, <strong>${log.jumlah_gagal}</strong> ditolak
                        </div>
                    </div>
                    <div style="display:flex; align-items:center; gap:8px; flex-shrink:0;">
                        ${errBtn}
                        <a href="${window.MIGRATION_ROUTES.downloadSource}/${log.id}/source" title="Unduh File Asli" style="background:#f1f5f9; color:var(--gki-ink); padding:4px 9px; border-radius:6px; text-decoration:none; font-weight:700; font-size:0.75rem;">⬇ File</a>
                    </div>
                </div>
            `;
        }).join('');
    }

    async function submitMigrationFile() {
        const input = document.getElementById('migExcelInput');
        const file = input.files[0];
        if (!file || !currentMigModule) return;

        const btn = document.getElementById('migStartProcessBtn');
        const alertBox = document.getElementById('migUploadAlert');
        alertBox.style.display = 'none';
        btn.disabled = true;
        btn.textContent = 'Sedang Memvalidasi...';

        const formData = new FormData();
        formData.append('file_excel', file);
        formData.append('mode', document.getElementById('migUploadMode').value);

        try {
            const res = await fetch(`${window.MIGRATION_ROUTES.upload}/${currentMigModule}/upload`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                    'Accept': 'application/json'
                },
                body: formData
            });

            const data = await res.json();

            if (!res.ok || !data.ok) {
                alertBox.textContent = data.message || 'Gagal memproses file Excel.';
                alertBox.style.display = 'block';
                btn.disabled = false;
                btn.textContent = 'Mulai Proses Migrasi →';
                return;
            }

            if (!window.MIGRATION_LOGS[currentMigModule]) {
                window.MIGRATION_LOGS[currentMigModule] = [];
            }
            window.MIGRATION_LOGS[currentMigModule].unshift({
                id: data.log_id,
                nama_file: data.nama_file,
                mode: document.getElementById('migUploadMode').value,
                status: data.status,
                jumlah_sukses: data.jumlah_sukses,
                jumlah_gagal: data.jumlah_gagal,
                file_error: data.error_url ? 'yes' : null,
                created_at: new Date().toISOString(),
                user: { nama: data.user_name }
            });
            renderModuleLogs(currentMigModule);

            let errorSection = '';
            if (data.jumlah_gagal > 0 && data.error_url) {
                const previewItems = (data.error_preview || []).map(err => `<li style="margin-bottom:4px;">${err}</li>`).join('');
                errorSection = `
                    <div style="margin-top:16px; background:#fef2f2; border:1px solid #fecaca; border-radius:14px; padding:16px;">
                        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:10px;">
                            <strong style="color:#991b1b; font-size:0.9rem;">
                                ${data.jumlah_gagal} baris ditolak karena tidak lolos validasi:
                            </strong>
                            <a href="${data.error_url}" style="background:#dc2626; color:#ffffff; padding:8px 14px; border-radius:9px; font-size:0.82rem; font-weight:700; text-decoration:none;">
                                ⬇ Unduh Excel Data Gagal (.xlsx)
                            </a>
                        </div>
                        <ul style="margin:0; padding-left:18px; font-size:0.82rem; color:#7f1d1d; line-height:1.45;">
                            ${previewItems}
                        </ul>
                        <div style="margin-top:10px; font-size:0.78rem; color:#991b1b;">
                            *Data yang sudah benar tetap tersimpan. Perbaiki baris pada file Excel gagal di atas, lalu unggah kembali.
                        </div>
                    </div>
                `;
            } else {
                errorSection = `
                    <div style="margin-top:16px; background:#f0fdf4; border:1px solid #bbf7d0; border-radius:14px; padding:14px 16px; color:#166534; font-size:0.88rem; font-weight:600;">
                        ✓ Seluruh baris data valid dan berhasil disimpan ke database tanpa kesalahan.
                    </div>
                `;
            }

            document.getElementById('migResultContainer').innerHTML = `
                <div style="background:var(--gki-linen); border:1px solid var(--gki-border); border-radius:14px; padding:18px;">
                    <div style="font-weight:800; font-size:1rem; color:var(--gki-ink); margin-bottom:12px;">
                        Ringkasan Migrasi: ${data.nama_modul}
                    </div>
                    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(110px, 1fr)); gap:10px; text-align:center;">
                        <div style="background:#ffffff; border:1px solid var(--gki-border); border-radius:12px; padding:12px;">
                            <div style="font-size:0.78rem; color:var(--gki-muted); font-weight:600;">Total Baris</div>
                            <div style="font-size:1.45rem; font-weight:800; color:var(--gki-ink);">${data.total_baris}</div>
                        </div>
                        <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:12px; padding:12px;">
                            <div style="font-size:0.78rem; color:#166534; font-weight:600;">Berhasil Masuk</div>
                            <div style="font-size:1.45rem; font-weight:800; color:#15803d;">${data.jumlah_sukses}</div>
                        </div>
                        <div style="background:#fef2f2; border:1px solid #fecaca; border-radius:12px; padding:12px;">
                            <div style="font-size:0.78rem; color:#991b1b; font-weight:600;">Gagal / Ditolak</div>
                            <div style="font-size:1.45rem; font-weight:800; color:#dc2626;">${data.jumlah_gagal}</div>
                        </div>
                    </div>
                    ${errorSection}
                </div>
            `;

            goToMigStep(3);
        } catch (e) {
            alertBox.textContent = 'Terjadi kesalahan koneksi saat mengunggah file.';
            alertBox.style.display = 'block';
        } finally {
            if (btn) {
                btn.disabled = false;
                btn.textContent = 'Mulai Proses Migrasi →';
            }
        }
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/admin/migrasi/index.blade.php ENDPATH**/ ?>