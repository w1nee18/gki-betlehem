<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Persembahan per Kebaktian - GKI Betlehem</title>
    <style>
        @page {
            size: A4 landscape;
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
            vertical-align: top;
        }
        .data-table tr:nth-child(even) td {
            background-color: #fafbfc;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 7.5px;
            font-weight: bold;
        }
        .badge-success {
            background: #dcfce7;
            color: #15803d;
        }
        .badge-warning {
            background: #fef3c7;
            color: #b45309;
        }
        .sig-table {
            width: 100%;
            margin-top: 24px;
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

        <div class="report-title">LAPORAN PERSEMBAHAN PER KEBAKTIAN</div>
        <div class="report-periode">Periode <?php echo e($namaBulan); ?> <?php echo e($tahun); ?></div>

        <?php
            $totalKebaktian = $laporanKebaktian->count();
            $totalNominalPersembahan = $laporanKebaktian->sum(function($k) {
                return $k->total_persembahan;
            });
        ?>

        
        <table class="summary-box">
            <tr>
                <td style="width: 50%; background: #f8fafc;">
                    <div style="color: #334155; font-weight: bold;">TOTAL KEBAKTIAN DIADAKAN:</div>
                    <div style="font-size: 11px; font-weight: bold; color: #1e293b; margin-top: 3px;">
                        <?php echo e($totalKebaktian); ?> Kebaktian
                    </div>
                </td>
                <td style="width: 50%; background: #f0fdf4;">
                    <div style="color: #166534; font-weight: bold;">TOTAL PERSEMBAHAN TERKUMPUL:</div>
                    <div style="font-size: 11px; font-weight: bold; color: #15803d; margin-top: 3px;">
                        Rp <?php echo e(number_format($totalNominalPersembahan, 0, ',', '.')); ?>

                    </div>
                </td>
            </tr>
        </table>

        
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 25px; text-align: center;">No</th>
                    <th style="width: 75px; text-align: center;">Tanggal</th>
                    <th style="width: 55px; text-align: center;">Waktu</th>
                    <th style="width: 170px;">Nama / Jenis Kebaktian</th>
                    <th style="width: 130px;">Pelayan Firman</th>
                    <th style="width: 65px; text-align: center;">Status</th>
                    <th>Rincian Transaksi Persembahan</th>
                    <th style="width: 110px; text-align: right;">Total Persembahan</th>
                </tr>
            </thead>
            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $laporanKebaktian; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr>
                        <td style="text-align: center;"><?php echo e($i + 1); ?></td>
                        <td style="text-align: center;"><?php echo e(\Carbon\Carbon::parse($item->tanggal_kebaktian)->format('d/m/Y')); ?></td>
                        <td style="text-align: center;"><?php echo e($item->jam_mulai ? substr($item->jam_mulai, 0, 5) : '-'); ?> WIT</td>
                        <td>
                            <strong><?php echo e($item->nama_kebaktian ?: ($item->kategorial->nama_kategorial ?? ($item->sektor->nama_sektor ? 'Sektor ' . $item->sektor->nama_sektor : 'Kebaktian Umum'))); ?></strong>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->sektor || $item->kategorial): ?>
                                <div style="color: #64748b; font-size: 7.5px;">
                                    <?php echo e($item->sektor ? 'Sektor: ' . $item->sektor->nama_sektor : ''); ?>

                                    <?php echo e($item->kategorial ? ' | ' . $item->kategorial->nama_kategorial : ''); ?>

                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                        <td><?php echo e($item->pelayan_firman ?: '-'); ?></td>
                        <td style="text-align: center;">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($item->status ?? 'Terjadwal') === 'Selesai'): ?>
                                <span class="badge badge-success">Selesai</span>
                            <?php else: ?>
                                <span class="badge badge-warning">Terjadwal</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                        <td>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->keuangan && $item->keuangan->count() > 0): ?>
                                <ul style="margin: 0; padding-left: 12px;">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $item->keuangan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <li><?php echo e($trx->kategoriKeuangan->nama_kategori ?? 'Persembahan'); ?>: Rp <?php echo e(number_format($trx->jumlah, 0, ',', '.')); ?></li>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </ul>
                            <?php elseif($item->detail && $item->detail->persembahan): ?>
                                <span>Persembahan Ibadah: Rp <?php echo e(number_format($item->detail->persembahan, 0, ',', '.')); ?></span>
                            <?php else: ?>
                                <span style="color: #94a3b8; font-style: italic;">Belum ada catatan</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                        <td style="text-align: right; font-weight: bold; color: #15803d;">
                            Rp <?php echo e(number_format($item->total_persembahan, 0, ',', '.')); ?>

                        </td>
                    </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <tr>
                        <td colspan="8" style="text-align: center; color: #94a3b8; padding: 10px;">Tidak ada data kebaktian pada periode ini.</td>
                    </tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
            <tfoot>
                <tr style="background-color: #f1f5f9; font-weight: bold;">
                    <td colspan="7" style="text-align: right; text-transform: uppercase;">Total Seluruh Persembahan:</td>
                    <td style="text-align: right; color: #15803d; font-size: 9px;">
                        Rp <?php echo e(number_format($totalNominalPersembahan, 0, ',', '.')); ?>

                    </td>
                </tr>
            </tfoot>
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

<?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/admin/laporan/persembahan-kebaktian-pdf.blade.php ENDPATH**/ ?>