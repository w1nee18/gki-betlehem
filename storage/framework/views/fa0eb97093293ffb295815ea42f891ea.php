<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Kebaktian - GKI Betlehem</title>
    <style>
        /* ── PDF Page & Margin Settings ── */
        @page {
            size: A4 landscape;
            margin: 30px 40px; 
        }

        /* ── Reset & Baseline Typography ── */
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background: #ffffff;
            color: #0f172a;
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 8px;
            line-height: 1.4;
        }

        /* Pembungkus Utama (Gap kiri-kanan & atas kertas) */
        .report-wrapper {
            width: 96%;        
            margin: 0 auto;    
            padding-top: 20px; 
        }

        /* ── Page Break Handling ── */
        tr { page-break-inside: avoid; }
        .summary-card, .sig-container { page-break-inside: avoid; }

        /* ── Header Struktur Kop Center + Logo Aman Menempel ── */
        .header-wrap {
            width: 100%;
            margin-bottom: 20px;
        }
        
        .header-table {
            width: 100%;
            border-collapse: collapse;
            border: none !important;
        }
        
        .header-table td {
            border: none !important;
            padding: 0 !important;
            vertical-align: middle; /* Mengunci posisi vertikal agar sejajar */
        }
        
        /* Kolom Kiri Logo: Lebar dikunci dan diatur rata kanan */
        .logo-td {
            width: 65px; 
            text-align: right;
            padding-right: 15px !important; /* Jarak pas logo ke teks judul */
        }
        
        .header-logo {
            width: 46px; 
            height: 46px;
            display: inline-block;
        }
        
        /* Kolom Tengah: Teks Judul Utama Kop (Center Murni) */
        .text-td {
            text-align: center; 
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
            font-size: 8.5px;
            color: #475569;
            margin-top: 4px; 
            line-height: 1.2;
        }
        
        /* Kolom Kanan: Kunci Penyeimbang agar Kolom Tengah Tetap Sempurna di AS TENGAH Kertas */
        .spacer-td {
            width: 65px; 
        }
        
        /* Garis Pembatas Ganda Berjarak Renggang */
        .header-line {
            border: none;
            border-top: 2.5px solid #0f172a;
            border-bottom: 1px solid #ca8a04;
            height: 4px;
            margin-top: 22px;   
            margin-bottom: 18px; 
        }
        
        /* Tulisan Laporan Kebaktian Tetap Center */
        .header-report-title {
            font-size: 12px;
            font-weight: bold;
            color: #0f172a;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 15px;
            text-align: center; 
        }

        /* ── Info Table ── */
        .info-table {
            width: 100%;
            margin-bottom: 12px;
            border-collapse: collapse;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
        }
        
        .info-table td {
            border: 1px solid #e2e8f0 !important;
            padding: 8px 10px !important; 
            color: #1e293b;
            vertical-align: middle;
        }

        /* ── Laporan Table ── */
        table.rt {
            width: 100%;
            margin-bottom: 16px;
            border-collapse: collapse;
            table-layout: fixed;
            font-size: 7.5px;
        }
        
        table.rt thead tr {
            background: #0f172a;
        }
        
        table.rt thead th {
            color: #ffffff;
            font-weight: bold;
            font-size: 7.5px;
            text-transform: uppercase;
            padding: 5px 6px;
            border: 1px solid #334155;
            text-align: center;
            vertical-align: middle;
            line-height: 1.3;
        }
        
        table.rt thead th.l { text-align: left; }
        table.rt thead th.r { text-align: right; }
        
        table.rt thead th.sub-th {
            font-size: 7px;
            border-top: none;
            padding: 4px 5px;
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
            padding: 4px 6px;
            border: 1px solid #e2e8f0;
            color: #334155;
            vertical-align: middle;
            line-height: 1.3;
            word-wrap: break-word;
        }
        
        table.rt tbody td.c  { text-align: center; }
        table.rt tbody td.r  { text-align: right; }
        table.rt tbody td.l  { text-align: left; }
        table.rt tbody td.muted { color: #64748b; font-size: 7px; }

        .sektor-text {
            font-weight: bold;
            color: #0f172a;
        }

        /* ── Totals Row ── */
        .totals-row td {
            background: #cbd5e1 !important;
            border: 1px solid #cbd5e1 !important;
            font-weight: bold;
            padding: 5px 6px !important;
            color: #0f172a;
        }

        /* ── No Data ── */
        .no-data-cell {
            text-align: center;
            padding: 20px;
            color: #64748b;
            font-style: italic;
        }

        /* ── Bottom Section Table ── */
        .bottom-section-table {
            width: 100%;
            margin-top: 12px;
            border-collapse: collapse;
        }
        
        .bottom-section-table td {
            vertical-align: top;
            border: none !important;
            padding-top: 35px !important;
            padding-bottom: 0 !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
        }

        /* Summary Card */
        .summary-card {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            padding: 10px 14px;
            border-radius: 6px;
            width: 260px;
        }
        
        .summary-title {
            font-size: 8px;
            font-weight: bold;
            color: #0f172a;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        
        .summary-sub-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .summary-sub-table td {
            padding: 3px 0 !important;
            color: #334155;
            font-size: 8px;
            border: none !important;
            vertical-align: middle;
        }

        /* Signature Block */
        .sig-container {
            display: inline-block;
            text-align: center;
            width: 220px;
        }
        
        .sig-date {
            font-size: 7.5px;
            color: #475569;
            font-style: italic;
            margin-bottom: 6px;
        }
        
        .sig-title-bold {
            font-weight: bold;
            color: #0f172a;
            font-size: 8px;
            line-height: 1.3;
        }
        
        .sig-line {
            border-top: 1.2px solid #334155;
            width: 160px;
            margin: 55px auto 4px;
        }
        
        .sig-name {
            font-weight: bold;
            color: #475569;
            font-size: 7.5px;
        }

        /* ── Footer ── */
        .page-foot {
            font-size: 7.5px;
            color: #64748b;
            text-align: center;
            margin-top: 24px;
            border-top: 0.8px solid #0f172a;
            padding-top: 6px;
            width: 100%;
        }
    </style>
</head>
<body>

    <div class="report-wrapper">
        
        
        <div class="header-wrap">
            <table class="header-table">
                <tr>
                    <td class="logo-td">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(extension_loaded('gd') && file_exists($logoPath)): ?>
                            <img class="header-logo" src="<?php echo e($logoPath); ?>" alt="GKI Betlehem">
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </td>
                    
                    <td class="text-td">
                        <div class="header-church">GKI BETLEHEM RSUD DOK II JAYAPURA</div>
                        <div class="header-address">Jl. Kesehatan, Kota Jayapura, Papua</div>
                    </td>
                    
                    <td class="spacer-td"></td>
                </tr>
            </table>
            
            <div class="header-line"></div>
            
            <h3 class="header-report-title">LAPORAN KEBAKTIAN</h3>
        </div>

        
        <table class="info-table">
            <tr>
                <td style="width: 55%; font-size: 10px;">
                    <strong>Periode :</strong> <span style="color: #475569;"><?php echo e($periodeLabel); ?></span>
                </td>
                <td rowspan="2" style="width: 45%; font-size: 10px; font-weight: bold; text-align: left;">
                    Jumlah Kebaktian : <span style="font-weight: normal; color: #334155;"><?php echo e($kebaktian->count()); ?> Kebaktian</span>
                </td>
            </tr>
            <tr>
                <td style="font-size: 10px;">
                    <strong>Sektor &nbsp;:</strong> <span style="color: #475569;"><?php echo e($sektorLabel); ?></span>
                </td>
            </tr>
        </table>

        
        <table class="rt">
            <colgroup>
                <col style="width: 4%;">
                <col style="width: 11%;">
                <col style="width: 14%;">
                <col style="width: 14%;">
                <col style="width: 8%;">
                <col style="width: 6%;">
                <col style="width: 6%;">
                <col style="width: 6%;">
                <col style="width: 7%;">
                <col style="width: 11%;">
                <col style="width: 13%;">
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
                    <th class="sub-th">WANITA</th>
                    <th class="sub-th">ANAK</th>
                    <th class="sub-th" style="font-weight: bold;">TOTAL</th>
                </tr>
            </thead>
            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $kebaktian; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr>
                        <td class="c muted"><?php echo e($i + 1); ?></td>
                        <td>
                            <?php echo e(\Carbon\Carbon::parse($item->tanggal_kebaktian)->locale('id')->translatedFormat('d M Y')); ?>

                            <br>
                            <span style="color:#64748b; font-size:6.8px;">
                                <?php echo e(\Carbon\Carbon::parse($item->tanggal_kebaktian)->format('H:i')); ?> WIT
                            </span>
                        </td>
                        <td><?php echo e($item->kategorial??null ? $item->kategorial->nama_kategorial : '—'); ?></td>
                        <td><?php echo e($item->tempat_kebaktian ?? '—'); ?></td>
                        <td class="c">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->sektor): ?>
                                <span class="sektor-text"><?php echo e(is_object($item->sektor) ? ($item->sektor->nama_wilayah ?? '-') : $item->sektor); ?></span>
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
                <td style="width: 50%;">
                    <div class="summary-card">
                        <div class="summary-title">RINGKASAN LAPORAN</div>
                        <table class="summary-sub-table">
                            <tr>
                                <td style="width: 120px;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="#172554" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; display: inline-block; margin-right: 5px;"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                                    Jumlah Kebaktian
                                </td>
                                <td style="width: 15px; font-weight: bold;">:</td>
                                <td><span style="font-weight: bold;"><?php echo e($kebaktian->count()); ?> kebaktian</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="#172554" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; display: inline-block; margin-right: 5px;"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                                    Total Jemaat
                                </td>
                                <td style="font-weight: bold;">:</td>
                                <td><span style="font-weight: bold;"><?php echo e(number_format($totalJemaat, 0, ',', '.')); ?> jiwa</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="#172554" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: middle; display: inline-block; margin-right: 5px;"><rect x="2" y="4" width="20" height="12" rx="2" ry="2"></rect><circle cx="12" cy="10" r="3"></circle><line x1="22" y1="10" x2="22" y2="10"></line><line x1="2" y1="10" x2="2" y2="10"></line></svg>
                                    Total Persembahan
                                </td>
                                <td style="font-weight: bold;">:</td>
                                <td><span style="font-weight: bold;">Rp <?php echo e(number_format($totalPersembahan, 0, ',', '.')); ?></span></td>
                            </tr>
                        </table>
                    </div>
                </td>
                <td style="width: 50%; text-align: right;">
                    <div class="sig-container">
                        <div class="sig-date">Jayapura, <?php echo e(\Carbon\Carbon::now('Asia/Jayapura')->locale('id')->translatedFormat('d F Y')); ?></div>
                        <span class="sig-title-bold">Mengetahui,</span><br>
                        <span class="sig-title-bold">Ketua Majelis Jemaat</span>
                        <div class="sig-line"></div>
                    </div>
                </td>
            </tr>
        </table>

        
        <div class="page-foot">
            GKI Betlehem RSUD Dok II Jayapura &nbsp;&bull;&nbsp; Dokumen Administrasi Resmi &nbsp;&bull;&nbsp;
            Dicetak: <?php echo e(\Carbon\Carbon::now('Asia/Jayapura')->locale('id')->translatedFormat('d/m/Y H:i')); ?> WIT
        </div>

    </div>

</body>
</html><?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/admin/laporan/kebaktian-pdf.blade.php ENDPATH**/ ?>