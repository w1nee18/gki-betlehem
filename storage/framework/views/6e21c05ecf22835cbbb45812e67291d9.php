<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Keanggotaan Jemaat - GKI Betlehem</title>
    <link rel="icon" type="image/png" href="<?php echo e(asset('images/gkiLogo.png')); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>?v=<?php echo e(time()); ?>">
    <style>
        .status-card {
            max-width: 600px;
            width: 100%;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            padding: 36px;
            margin: 40px auto;
            text-align: center;
        }
        .status-badge-lg {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 18px;
            border-radius: 9999px;
            font-size: 0.95rem;
            font-weight: 600;
            margin-bottom: 20px;
        }
        .status-badge-lg.warning {
            background-color: #fef3c7;
            color: #92400e;
        }
        .status-badge-lg.success {
            background-color: #d1fae5;
            color: #065f46;
        }
        .status-badge-lg.danger {
            background-color: #fee2e2;
            color: #991b1b;
        }
        .info-table {
            width: 100%;
            text-align: left;
            margin: 24px 0;
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 0;
        }
        .info-table tr td {
            padding: 8px 12px;
            font-size: 0.9rem;
        }
        .info-table tr td:first-child {
            color: #64748b;
            font-weight: 500;
            width: 40%;
        }
        .info-table tr td:last-child {
            color: #1e293b;
            font-weight: 600;
        }
    </style>
</head>

<body class="login-page" style="height: auto; min-height: 100vh; padding: 20px 0;">
    <div style="width: 100%; max-width: 640px; padding: 0 16px;">
        <div class="status-card">
            <img src="<?php echo e(asset('images/2.png')); ?>" alt="GKI Betlehem" style="max-height: 55px; margin-bottom: 16px;">
            <h2 style="font-size: 1.4rem; color: #1e293b; margin-bottom: 8px;">Status Keanggotaan Jemaat</h2>
            <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 24px;">
                Halo, <strong><?php echo e(Auth::user()->nama); ?></strong>. Berikut status verifikasi data keanggotaan gereja Anda.
            </p>

            <?php
                $status = Auth::user()->jemaat?->status_keanggotaan ?? 'Menunggu Verifikasi';
            ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($status === 'Menunggu Verifikasi'): ?>
                <div class="status-badge-lg warning">
                    <i class="fas fa-clock"></i> Menunggu Verifikasi
                </div>
                <div style="background-color: #fffbeb; border: 1px solid #fef3c7; border-radius: 10px; padding: 16px; margin-bottom: 20px; text-align: left;">
                    <h4 style="margin: 0 0 6px 0; color: #92400e; font-size: 0.95rem;">
                        <i class="fas fa-info-circle"></i> Pengajuan Sedang Ditinjau
                    </h4>
                    <p style="margin: 0; font-size: 0.86rem; color: #78350f; line-height: 1.5;">
                        Data pendaftaran Anda telah kami terima dan sedang dalam proses peninjauan oleh Sekretaris Jemaat GKI Betlehem DOK II Jayapura. 
                        Setelah disetujui, Anda dapat menggunakan seluruh layanan jemaat seperti pengajuan sakramen, surat keterangan/atestasi, dan pendaftaran kegiatan gereja.
                    </p>
                </div>
            <?php elseif($status === 'Aktif'): ?>
                <div class="status-badge-lg success">
                    <i class="fas fa-check-circle"></i> Keanggotaan Aktif
                </div>
                <div style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 10px; padding: 16px; margin-bottom: 20px; text-align: left;">
                    <h4 style="margin: 0 0 6px 0; color: #166534; font-size: 0.95rem;">
                        <i class="fas fa-badge-check"></i> Akun Anda Telah Terverifikasi!
                    </h4>
                    <p style="margin: 0; font-size: 0.86rem; color: #14532d; line-height: 1.5;">
                        Selamat, akun keanggotaan Anda telah aktif dan diverifikasi oleh Sekretariat GKI Betlehem. Silakan masuk ke panel jemaat.
                    </p>
                </div>
                <div style="margin-bottom: 20px;">
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn-submit" style="display:inline-flex; align-items:center; justify-content:center; gap:8px; text-decoration:none;">
                        <i class="fas fa-columns"></i> Buka Panel Jemaat
                    </a>
                </div>
            <?php elseif($status === 'Ditolak'): ?>
                <div class="status-badge-lg danger">
                    <i class="fas fa-times-circle"></i> Pendaftaran Ditolak
                </div>
                <div style="background-color: #fef2f2; border: 1px solid #fee2e2; border-radius: 10px; padding: 16px; margin-bottom: 20px; text-align: left;">
                    <h4 style="margin: 0 0 6px 0; color: #991b1b; font-size: 0.95rem;">
                        <i class="fas fa-exclamation-circle"></i> Mohon Maaf
                    </h4>
                    <p style="margin: 0; font-size: 0.86rem; color: #7f1d1d; line-height: 1.5;">
                        Pengajuan pendaftaran keanggotaan Anda belum dapat disetujui. Silakan hubungi kantor gereja atau sekretariat PHMJ untuk informasi lebih lanjut.
                    </p>
                </div>
            <?php else: ?>
                <div class="status-badge-lg warning">
                    <?php echo e($status); ?>

                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Auth::user()->jemaat): ?>
                <table class="info-table">
                    <tr>
                        <td>Nama Lengkap</td>
                        <td><?php echo e(Auth::user()->jemaat->nama); ?></td>
                    </tr>
                    <tr>
                        <td>Wilayah Sektor</td>
                        <td><?php echo e(Auth::user()->jemaat->sektor?->nama_wilayah ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <td>NIK</td>
                        <td><?php echo e(Auth::user()->jemaat->nik ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <td>Tanggal Pendaftaran</td>
                        <td><?php echo e(\Carbon\Carbon::parse(Auth::user()->jemaat->tanggal_bergabung)->translatedFormat('d F Y')); ?></td>
                    </tr>
                </table>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <div style="display: flex; gap: 12px; justify-content: center; margin-top: 24px;">
                <a href="<?php echo e(url('/')); ?>" style="padding: 10px 18px; border-radius: 8px; border: 1px solid #cbd5e1; color: #475569; text-decoration: none; font-size: 0.88rem; font-weight: 500;">
                    <i class="fas fa-home"></i> Beranda
                </a>
                <form action="<?php echo e(route('logout')); ?>" method="POST" style="margin: 0;">
                    <?php echo csrf_field(); ?>
                    <button type="submit" style="padding: 10px 18px; border-radius: 8px; border: 1px solid #e2e8f0; background-color: #f8fafc; color: #dc2626; font-size: 0.88rem; font-weight: 500; cursor: pointer;">
                        <i class="fas fa-sign-out-alt"></i> Keluar (Logout)
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>
<?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views\pages\jemaat\status.blade.php ENDPATH**/ ?>