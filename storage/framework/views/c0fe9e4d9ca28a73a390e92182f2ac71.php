<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Kebaktian - GKI Betlehem</title>
    <style>
        /* ── PDF Page & Margin Settings (Professional Landscape Spacious Layout) ── */
        @page {
            size: A4 landscape;
            margin-top: 48px; /* Increased top space to push Kop Surat away from top edge */
            margin-bottom: 28px;
            margin-left: 48px;  
            margin-right: 48px; 
        }

        /* ── Reset & Baseline Typography ── */
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            margin: 0;
            padding: 0;
            background: #ffffff;
            color: #0f172a;
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 7.5px;
            line-height: 1.3;
        }

        .report-wrapper {
            width: 100%;
            margin: 0 auto;
        }

        /* ── Page Break Handling (Allows table to split gracefully across pages) ── */
        tr,
        td,
        th,
        .info-table,
        .bottom-section-table {
            page-break-inside: avoid; /* Prevent splitting inside rows and cards */
        }

        /* ── Header (Premium Centered Kop Surat with Elegant Top Gap) ── */
        .header-wrap {
            text-align: center;
            margin-bottom: 24px; /* Increased gap to give table more breathing room */
            width: 100%;
        }
        
        .header-kop-table {
            margin: 0 auto 4px;
            border-collapse: collapse;
            border: none;
        }
        
        .header-kop-table td {
            border: none !important;
            padding: 0 !important;
            vertical-align: middle;
        }
        
        .header-logo {
            width: 42px;
            height: auto;
            display: block;
        }
        
        .header-church {
            font-size: 15px;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            line-height: 1.2;
        }
        
        .header-address {
            font-size: 8px;
            color: #64748b;
            margin-top: 2px;
            line-height: 1.3;
        }
        
        /* Premium Dual-Line Divider with Precise Spacing */
        .header-line {
            border: none;
            border-top: 2px solid #0f172a; /* Thick navy top line */
            border-bottom: 1px solid #ca8a04; /* Gold bottom accent line */
            height: 4px;
            margin-top: 6px;
            margin-bottom: 16px; /* Elegant gap below double line */
        }
        
        .header-report-title {
            font-size: 12px;
            font-weight: bold;
            color: #0f172a;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-top: 8px;
            margin-bottom: 18px; /* Distinct gap below title */
        }

        /* ── Info Table ── */
        .info-table {
            width: 94%;
            margin: 0 auto 16px; /* Increased gap */
            border-collapse: collapse;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            font-size: 7.5px;
            border-radius: 4px;
        }
        
        .info-table td {
            border: 1px solid #e2e8f0 !important;
            padding: 4px 6px !important;
            color: #334155;
        }

        /* ── Laporan Table (Spacious & Modern Landscape) ── */
        table.rt {
            width: 94%;
            margin: 0 auto 12px;
            border-collapse: collapse;
            table-layout: fixed;
            font-size: 7.2px;
        }
        
        table.rt thead tr {
            background: #0f172a;
        }
        
        table.rt thead th {
            color: #ffffff;
            font-weight: bold;
            font-size: 7.2px;
            text-transform: uppercase;
            padding: 4px 6px;
            border: 1px solid #334155;
            text-align: center;
            vertical-align: middle;
            line-height: 1.25;
        }
        
        table.rt thead th.l { text-align: left; }
        table.rt thead th.r { text-align: right; }
        
        table.rt thead th.sub-th {
            font-size: 6.8px;
            border-top: none;
            padding: 3px 5px;
            color: #ffffff;
            background: #1e293b;
        }
        
        table.rt tbody tr {
            background: #ffffff;
        }
        
        table.rt tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        table.rt tbody td {
            padding: 3px 5px; /* Compact padding to maximize rows on Page 1 */
            border: 1px solid #e2e8f0;
            color: #334155;
            vertical-align: middle;
            line-height: 1.25;
            word-wrap: break-word;
        }
        
        table.rt tbody td.c  { text-align: center; }
        table.rt tbody td.r  { text-align: right; }
        table.rt tbody td.l  { text-align: left; }
        table.rt tbody td.muted { color: #64748b; font-size: 6.5px; }

        .sektor-text {
            font-weight: bold;
            color: #0f172a;
        }

        /* ── Totals Row (Muted Abu-Muda Theme) ── */
        .totals-row td {
            background: #cbd5e1 !important;
            border: 1px solid #cbd5e1 !important;
            font-weight: bold;
            padding: 4px 5px !important;
            color: #0f172a;
        }

        /* ── No Data ── */
        .no-data-cell {
            text-align: center;
            padding: 16px;
            color: #64748b;
            font-style: italic;
        }

        /* ── Bottom Section Table (Summary & Signature) ── */
        .bottom-section-table {
            width: 94%;
            margin: 12px auto 0; /* Centered with breathing gap */
            border-collapse: collapse;
        }
        
        .bottom-section-table td {
            vertical-align: top;
            border: none !important;
            padding: 0 !important;
        }

        /* Summary Card */
        .summary-card {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            padding: 8px 12px;
            border-radius: 6px;
            width: 250px;
        }
        
        .summary-title {
            font-size: 8px;
            font-weight: bold;
            color: #0f172a;
            margin-bottom: 4px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        
        .summary-sub-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .summary-sub-table td {
            padding: 2px 0 !important;
            color: #334155;
            font-size: 7.5px;
            border: none !important;
            vertical-align: middle;
        }

        /* Signature block */
        .sig-container {
            display: inline-block;
            text-align: center;
            width: 220px;
        }
        
        .sig-date {
            font-size: 7.2px;
            color: #475569;
            font-style: italic;
            margin-bottom: 4px;
        }
        
        .sig-title-bold {
            font-weight: bold;
            color: #0f172a;
            font-size: 7.5px;
            line-height: 1.3;
        }
        
        .sig-line {
            border-top: 1.2px solid #334155;
            width: 160px;
            margin: 30px auto 4px; /* Spacious signature gap */
        }
        
        .sig-name {
            font-weight: bold;
            color: #475569;
            font-size: 7.2px;
        }

        /* ── Footer ── */
        .page-foot {
            font-size: 7px;
            color: #64748b;
            text-align: center;
            margin-top: 15px;
            border-top: 1.5px dashed #e2e8f0;
            padding-top: 4px;
            width: 100%;
        }
    </style>
</head>
<body>

    <div class="report-wrapper">
        
        
        <div class="header-wrap">
            <table class="header-kop-table">
                <tr>
                    <td style="padding-right: 10px;">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(extension_loaded('gd') && file_exists($logoPath)): ?>
                            <img class="header-logo" src="<?php echo e($logoPath); ?>" alt="GKI Betlehem">
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </td>
                    <td style="text-align: left;">
                        <div class="header-church">GKI BETLEHEM RSUD DOK II JAYAPURA</div>
                        <div class="header-address">Jl. Kesehatan, Kota Jayapura, Papua</div>
                    </td>
                </tr>
            </table>
            <!-- Premium Dual-Line divider (Navy & Gold Accent) -->
            <div class="header-line"></div>
            <h3 class="header-report-title">LAPORAN KEBAKTIAN</h3>
        </div>

        
        <table class="info-table">
            <tr>
                <td style="width: 65%; font-weight: 500;">
                    <strong>Periode :</strong> <?php echo e($periodeLabel); ?>

                </td>
                <td rowspan="2" style="width: 35%; text-align: right; vertical-align: bottom; font-weight: 500;">
                    <strong>Jumlah Data :</strong> <?php echo e($kebaktian->count()); ?> kebaktian
                </td>
            </tr>
            <tr>
                <td style="font-weight: 500;">
                    <strong>Sektor &nbsp;:</strong> <?php echo e($sektorLabel); ?>

                </td>
            </tr>
        </table>

        
        <table class="rt">
            <colgroup>
                <col style="width: 24px;">   
                <col style="width: 75px;">   
                <col style="width: 105px;">  
                <col style="width: 95px;">   
                <col style="width: 55px;">   
                <col style="width: 32px;">   
                <col style="width: 32px;">   
                <col style="width: 32px;">   
                <col style="width: 38px;">   
                <col style="width: 88px;">   
                <col style="width: 125px;">  
            </colgroup>
            <thead>
                <tr>
                    <th rowspan="2">NO</th>
                    <th rowspan="2" class="l">TANGGAL</th>
                    <th rowspan="2" class="l">KATEGORIAL</th>
                    <th rowspan="2" class="l">TEMPAT</th>
                    <th rowspan="2">SEKTOR</th>
                    <th colspan="4">JEMAAT (JIWA)</th>
                    <th rowspan="2" class="r">PERSEMBAHAN</th>
                    <th rowspan="2" class="l">DESKRIPSI / KETERANGAN</th>
                </tr>
                <tr>
                    <th class="sub-th">PRIA</th>
                    <th class="sub-th">WAN</th>
                    <th class="sub-th">ANAK</th>
                    <th class="sub-th" style="font-weight: bold;">TOTAL</th>
                </tr>
            </thead>
            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $kebaktian; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr>
                        <td class="c muted"><?php echo e($i + 1); ?></td>
                        <td>
                            <?php echo e(\Carbon\Carbon::parse($item->tanggal_kebaktian)->locale('id')->translatedFormat('d Mei Y')); ?>

                            <br>
                            <span style="color:#64748b; font-size:6.5px;">
                                <?php echo e(\Carbon\Carbon::parse($item->tanggal_kebaktian)->format('H:i')); ?> WIT
                            </span>
                        </td>
                        <td><?php echo e($item->kategorial??null ? $item->kategorial->nama_kategorial : '—'); ?></td>
                        <td><?php echo e($item->tempat_kebaktian ?? '—'); ?></td>
                        <td class="c">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->sektor): ?>
                                <span class="sektor-text"><?php echo e($item->sektor); ?></span>
                            <?php else: ?>
                                <span style="color:#94a3b8;">—</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                        <td class="c"><?php echo e(number_format($item->detail?->jumlah_pria ?? 0, 0, ',', '.')); ?></td>
                        <td class="c"><?php echo e(number_format($item->detail?->jumlah_wanita ?? 0, 0, ',', '.')); ?></td>
                        <td class="c"><?php echo e(number_format($item->detail?->jumlah_anak ?? 0, 0, ',', '.')); ?></td>
                        <td class="c" style="font-weight:bold;"><?php echo e(number_format($item->detail?->total_jemaat ?? 0, 0, ',', '.')); ?></td>
                        <td class="r" style="font-weight:bold;">
                            Rp <?php echo e(number_format($item->detail?->persembahan ?? 0, 0, ',', '.')); ?>

                        </td>
                        <td><?php echo e($item->deskripsi ?: '—'); ?></td>
                    </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <tr>
                        <td colspan="11" class="no-data-cell">
                            Tidak ada data kebaktian untuk periode dan sektor yang dipilih.
                        </td>
                    </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($kebaktian->count() > 0): ?>
                    <tr class="totals-row">
                        <td colspan="5" style="text-align: right; font-weight: bold;">JUMLAH TOTAL</td>
                        <td class="c"><?php echo e(number_format($totalPria, 0, ',', '.')); ?></td>
                        <td class="c"><?php echo e(number_format($totalWanita, 0, ',', '.')); ?></td>
                        <td class="c"><?php echo e(number_format($totalAnak, 0, ',', '.')); ?></td>
                        <td class="c" style="font-weight:bold;"><?php echo e(number_format($totalJemaat, 0, ',', '.')); ?></td>
                        <td class="r" style="font-weight:bold;">Rp <?php echo e(number_format($totalPersembahan, 0, ',', '.')); ?></td>
                        <td></td>
                    </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>

        
        <table class="bottom-section-table">
            <tr>
                <!-- Summary Card exactly like reference image -->
                <td style="width: 50%;">
                    <div class="summary-card">
                        <div class="summary-title">RINGKASAN LAPORAN</div>
                        <table class="summary-sub-table">
                            <tr>
                                <td style="width: 120px;">
                                    <!-- Inline SVG Church Icon in Deep Navy -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="#172554" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; display: inline-block; margin-right: 5px;"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                                    Jumlah Kebaktian
                                </td>
                                <td style="width: 15px; font-weight: bold;">:</td>
                                <td><span style="font-weight: bold;"><?php echo e($kebaktian->count()); ?> kebaktian</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <!-- Inline SVG People Icon in Deep Navy -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="#172554" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; display: inline-block; margin-right: 5px;"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                                    Total Jemaat
                                </td>
                                <td style="font-weight: bold;">:</td>
                                <td><span style="font-weight: bold;"><?php echo e(number_format($totalJemaat, 0, ',', '.')); ?> jiwa</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <!-- Inline SVG Banknote Icon in Deep Navy -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="#172554" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; display: inline-block; margin-right: 5px;"><rect x="2" y="4" width="20" height="12" rx="2" ry="2"></rect><circle cx="12" cy="10" r="3"></circle><line x1="22" y1="10" x2="22" y2="10"></line><line x1="2" y1="10" x2="2" y2="10"></line></svg>
                                    Total Persembahan
                                </td>
                                <td style="font-weight: bold;">:</td>
                                <td><span style="font-weight: bold;">Rp <?php echo e(number_format($totalPersembahan, 0, ',', '.')); ?></span></td>
                            </tr>
                        </table>
                    </div>
                </td>
                <!-- Signature (Right) -->
                <td style="width: 50%; text-align: right;">
                    <div class="sig-container">
                        <div class="sig-date">Jayapura, <?php echo e(\Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y')); ?></div>
                        <span class="sig-title-bold">Mengetahui,</span><br>
                        <span class="sig-title-bold">Admin / Sekretaris Jemaat</span>
                        <div class="sig-line"></div>
                        <span class="sig-name">( Nama & Tanda Tangan )</span>
                    </div>
                </td>
            </tr>
        </table>

        
        <div class="page-foot">
            GKI Betlehem RSUD Dok II Jayapura &nbsp;&bull;&nbsp; Dokumen Administrasi Resmi &nbsp;&bull;&nbsp;
            Dicetak: <?php echo e(\Carbon\Carbon::now()->locale('id')->translatedFormat('d/m/Y H:i')); ?> WIT
        </div>

    </div>

</body>
</html><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/admin/laporan/kebaktian-pdf.blade.php ENDPATH**/ ?>