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

<body class="login-page" style="height: auto; min-height: 100vh; overflow-y: auto; padding: 24px 0;">
    <div style="width: 100%; max-width: 640px; padding: 0 16px;">
        <div class="status-card">
            <img src="<?php echo e(asset('images/2.png')); ?>" alt="GKI Betlehem" style="max-height: 55px; margin-bottom: 16px;">
            <h2 style="font-size: 1.4rem; color: #1e293b; margin-bottom: 8px;">Status Akun & Keanggotaan</h2>
            <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 24px;">
                Halo, <strong><?php echo e(Auth::user()->nama); ?></strong>. Berikut status verifikasi akun pendaftaran mandiri Anda.
            </p>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
                <div class="alert alert-success" style="text-align: left; margin-bottom: 18px;">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('warning') || session('info')): ?>
                <div style="background: #fffbeb; border: 1px solid #fde68a; color: #92400e; padding: 12px 14px; border-radius: 8px; margin-bottom: 18px; font-size: 0.86rem; text-align: left;">
                    <?php echo e(session('warning') ?? session('info')); ?>

                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php
                $jemaat = Auth::user()->jemaat;
                $statusAkun = $jemaat?->status_akun ?: ($jemaat?->status_keanggotaan === 'Aktif' ? 'Aktif' : ($jemaat?->status_keanggotaan ?: 'Menunggu Verifikasi'));

                // Tandai notifikasi verifikasi jemaat sebagai sudah dibaca saat membuka halaman ini
                if (Auth::check()) {
                    Auth::user()->unreadNotifications()
                        ->where(function ($q) {
                            $q->where('data', 'like', '%status%')
                              ->orWhere('data', 'like', '%verifikasi%')
                              ->orWhere('data', 'like', '%Keanggotaan%');
                        })
                        ->update(['read_at' => now()]);
                }
            ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($statusAkun === 'Menunggu Verifikasi'): ?>
                <div class="status-badge-lg warning">
                    <i class="fas fa-clock"></i> Menunggu Verifikasi Sekretaris
                </div>
                <div style="background-color: #fffbeb; border: 1px solid #fef3c7; border-radius: 10px; padding: 16px; margin-bottom: 20px; text-align: left;">
                    <h4 style="margin: 0 0 6px 0; color: #92400e; font-size: 0.95rem;">
                        <i class="fas fa-info-circle"></i> Pendaftaran Akun Sedang Ditinjau
                    </h4>
                    <p style="margin: 0; font-size: 0.86rem; color: #78350f; line-height: 1.5;">
                        Pendaftaran akun mandiri Anda telah dicocokkan dengan NIK pada database jemaat dan sedang dalam proses verifikasi akhir oleh Sekretaris Jemaat GKI Betlehem DOK II Jayapura. 
                        Setelah disetujui, akun Anda akan aktif dan dapat menggunakan seluruh layanan jemaat seperti pengajuan sakramen, permohonan surat keterangan/atestasi, serta kegiatan gereja.
                    </p>
                </div>
            <?php elseif($statusAkun === 'Aktif'): ?>
                <div class="status-badge-lg success">
                    <i class="fas fa-check-circle"></i> Akun Terverifikasi & Aktif
                </div>
                <div style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 10px; padding: 16px; margin-bottom: 20px; text-align: left;">
                    <h4 style="margin: 0 0 6px 0; color: #166534; font-size: 0.95rem;">
                        <i class="fas fa-badge-check"></i> Selamat, Akun Anda Telah Aktif!
                    </h4>
                    <p style="margin: 0; font-size: 0.86rem; color: #14532d; line-height: 1.5;">
                        Pendaftaran akun Anda telah diverifikasi oleh Sekretariat GKI Betlehem. Anda sekarang dapat mengakses dashboard layanan mandiri jemaat.
                    </p>
                </div>
                <div style="margin-bottom: 20px;">
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn-submit" style="display:inline-flex; align-items:center; justify-content:center; gap:8px; text-decoration:none;">
                        <i class="fas fa-columns"></i> Buka Panel Layanan Jemaat
                    </a>
                </div>
            <?php elseif($statusAkun === 'Ditolak'): ?>
                <div class="status-badge-lg danger">
                    <i class="fas fa-times-circle"></i> Pendaftaran Akun Ditolak
                </div>
                <div style="background-color: #fef2f2; border: 1px solid #fee2e2; border-radius: 10px; padding: 16px; margin-bottom: 20px; text-align: left;">
                    <h4 style="margin: 0 0 6px 0; color: #991b1b; font-size: 0.95rem;">
                        <i class="fas fa-exclamation-circle"></i> Pemberitahuan Verifikasi
                    </h4>
                    <p style="margin: 0 0 10px 0; font-size: 0.86rem; color: #7f1d1d; line-height: 1.5;">
                        Pendaftaran akun mandiri Anda belum dapat disetujui oleh Sekretaris Gereja.
                    </p>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($jemaat && $jemaat->catatan_verifikasi): ?>
                        <div style="background: #ffffff; border: 1px solid #fca5a5; border-radius: 6px; padding: 10px 12px; font-size: 0.85rem; color: #991b1b;">
                            <strong>Alasan Penolakan:</strong><br>
                            <?php echo e($jemaat->catatan_verifikasi); ?>

                        </div>
                    <?php else: ?>
                        <p style="margin: 0; font-size: 0.84rem; color: #991b1b;">
                            Silakan menghubungi Sekretariat PHMJ GKI Betlehem DOK II untuk informasi dan bantuan lebih lanjut.
                        </p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            <?php else: ?>
                <div class="status-badge-lg warning">
                    <?php echo e($statusAkun); ?>

                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($jemaat): ?>
                <table class="info-table">
                    <tr>
                        <td>Nama Jemaat</td>
                        <td><?php echo e($jemaat->nama); ?></td>
                    </tr>
                    <tr>
                        <td>Wilayah Sektor</td>
                        <td><?php echo e($jemaat->sektor?->nama_wilayah ?? 'Jemaat Induk'); ?></td>
                    </tr>
                    <tr>
                        <td>NIK KTP</td>
                        <td><?php echo e($jemaat->nik ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <td>Status Keanggotaan</td>
                        <td><span class="badge green"><?php echo e($jemaat->status_keanggotaan); ?></span></td>
                    </tr>
                    <tr>
                        <td>Tanggal Pendaftaran</td>
                        <td><?php echo e(Auth::user()->created_at->translatedFormat('d F Y')); ?></td>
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
<?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/pages/jemaat/status.blade.php ENDPATH**/ ?>