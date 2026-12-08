<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Keuangan - GKI Betlehem</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 25px 35px;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: #ffffff;
            color: #0f172a;
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 8.5px;
            line-height: 1.4;
        }
        .report-wrapper {
            width: 100%;
            margin: 0 auto;
            padding-top: 10px;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .header-table td {
            vertical-align: middle;
            border: none;
        }
        .logo-td {
            width: 65px;
            text-align: center;
        }
        .logo-img {
            max-height: 55px;
            width: auto;
        }
        .inst-title {
            font-size: 11px;
            font-weight: bold;
            color: #1e293b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .church-title {
            font-size: 13px;
            font-weight: bold;
            color: #8C643E;
            text-transform: uppercase;
            margin: 2px 0;
        }
        .inst-sub {
            font-size: 8px;
            color: #475569;
        }
        .divider-line {
            width: 100%;
            height: 2px;
            background: #8C643E;
            margin-bottom: 16px;
        }
        .report-title {
            text-align: center;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 3px;
        }
        .report-periode {
            text-align: center;
            font-size: 9px;
            color: #475569;
            margin-bottom: 16px;
        }
        .summary-box {
            width: 100%;
            margin-bottom: 16px;
            border-collapse: collapse;
        }
        .summary-box td {
            padding: 8px 12px;
            border: 1px solid #cbd5e1;
            font-size: 9px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        .data-table th {
            background-color: #f1f5f9;
            color: #1e293b;
            font-weight: bold;
            text-align: left;
            padding: 6px 8px;
            border: 1px solid #cbd5e1;
            font-size: 8px;
            text-transform: uppercase;
        }
        .data-table td {
            padding: 5px 8px;
            border: 1px solid #e2e8f0;
            font-size: 8px;
        }
        .data-table tr:nth-child(even) td {
            background-color: #fafbfc;
        }
        .section-heading {
            font-size: 9.5px;
            font-weight: bold;
            color: #1e293b;
            margin: 14px 0 6px 0;
            text-transform: uppercase;
        }
        .sig-table {
            width: 100%;
            margin-top: 30px;
            page-break-inside: avoid;
            border-collapse: collapse;
        }
        .sig-table td {
            width: 50%;
            text-align: center;
            border: none;
            font-size: 8.5px;
        }
    </style>
</head>
<body>
    <div class="report-wrapper">
        
        <table class="header-table">
            <tr>
                <td class="logo-td">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(file_exists($logoPath)): ?>
                        <img src="<?php echo e($logoPath); ?>" class="logo-img" alt="Logo">
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </td>
                <td style="text-align: center;">
                    <div class="inst-title">GEREJA KRISTEN INJILI DI TANAH PAPUA</div>
                    <div class="church-title">JEMAAT GKI BETLEHEM DOK II JAYAPURA</div>
                    <div class="inst-sub">Klasis Port Numbay — Jl. Soa Siu No. 2, Jayapura, Papua</div>
                </td>
                <td style="width: 65px;"></td>
            </tr>
        </table>
        <div class="divider-line"></div>

        <div class="report-title">LAPORAN REKAPITULASI KEUANGAN GEREJA</div>
        <div class="report-periode"><?php echo e($periodeLabel); ?></div>

        
        <table class="summary-box">
            <tr>
                <td style="width: 33.33%; background: #f0fdf4;">
                    <div style="color: #166534; font-weight: bold;">TOTAL PEMASUKAN:</div>
                    <div style="font-size: 11px; font-weight: bold; color: #15803d; margin-top: 3px;">
                        Rp <?php echo e(number_format($totalPemasukan, 0, ',', '.')); ?>

                    </div>
                </td>
                <td style="width: 33.33%; background: #fef2f2;">
                    <div style="color: #991b1b; font-weight: bold;">TOTAL PENGELUARAN:</div>
                    <div style="font-size: 11px; font-weight: bold; color: #b91c1c; margin-top: 3px;">
                        Rp <?php echo e(number_format($totalPengeluaran, 0, ',', '.')); ?>

                    </div>
                </td>
                <td style="width: 33.34%; background: #f8fafc;">
                    <div style="color: #334155; font-weight: bold;">SALDO (SURPLUS/DEFISIT):</div>
                    <div style="font-size: 11px; font-weight: bold; color: <?php echo e($saldo >= 0 ? '#8C643E' : '#dc2626'); ?>; margin-top: 3px;">
                        Rp <?php echo e(number_format($saldo, 0, ',', '.')); ?>

                    </div>
                </td>
            </tr>
        </table>

        
        <div class="section-heading">Daftar Transaksi Keuangan</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 25px; text-align: center;">No</th>
                    <th style="width: 65px; text-align: center;">Tanggal</th>
                    <th style="width: 70px; text-align: center;">Jenis</th>
                    <th style="width: 140px;">Kategori</th>
                    <th>Keterangan</th>
                    <th style="width: 100px; text-align: right;">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $transaksi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr>
                        <td style="text-align: center;"><?php echo e($i + 1); ?></td>
                        <td style="text-align: center;"><?php echo e(\Carbon\Carbon::parse($item->tanggal_transaksi)->format('d/m/Y')); ?></td>
                        <td style="text-align: center; font-weight: bold; color: <?php echo e($item->jenis_transaksi == 'Pemasukan' ? '#15803d' : '#b91c1c'); ?>;">
                            <?php echo e($item->jenis_transaksi); ?>

                        </td>
                        <td><?php echo e($item->kategoriKeuangan->nama_kategori ?? '-'); ?></td>
                        <td><?php echo e($item->keterangan ?? '-'); ?></td>
                        <td style="text-align: right; font-weight: bold;">
                            <?php echo e($item->jenis_transaksi == 'Pemasukan' ? '+' : '-'); ?> Rp <?php echo e(number_format($item->jumlah, 0, ',', '.')); ?>

                        </td>
                    </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <tr>
                        <td colspan="6" style="text-align: center; color: #94a3b8; padding: 10px;">Tidak ada transaksi pada periode ini.</td>
                    </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>

        
        <table class="sig-table">
            <tr>
                <td>
                    Mengetahui,<br>
                    <strong>Ketua PHMJ GKI Betlehem</strong>
                    <br><br><br><br>
                    <strong>( .................................................. )</strong>
                </td>
                <td>
                    Jayapura, <?php echo e(now()->translatedFormat('d F Y')); ?><br>
                    <strong>Bendahara Jemaat</strong>
                    <br><br><br><br>
                    <strong><?php echo e(Auth::user()->nama ?? '( .................................................. )'); ?></strong>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
<?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/admin/laporan/keuangan-pdf.blade.php ENDPATH**/ ?>