<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: serif; font-size: 13px; color: #333; line-height: 1.6; }
        .header { text-align: center; border-bottom: 3px double #333; padding-bottom: 15px; margin-bottom: 25px; }
        .header img { height: 60px; margin-bottom: 8px; }
        .header h2 { margin: 0; font-size: 18px; }
        .header p { margin: 2px 0; font-size: 11px; color: #555; }
        .content { padding: 0 20px; }
        .nomor-surat { text-align: center; margin-bottom: 20px; }
        .judul-surat { text-align: center; font-size: 16px; font-weight: bold; text-decoration: underline; margin-bottom: 25px; }
        .isi { text-align: justify; margin-bottom: 20px; }
        .data-table { width: 100%; margin: 15px 0; }
        .data-table td { padding: 4px 8px; vertical-align: top; }
        .data-table td:first-child { width: 35%; color: #555; }
        .ttd { margin-top: 50px; text-align: right; padding-right: 50px; }
        .ttd .nama { margin-top: 60px; font-weight: bold; text-decoration: underline; }
    </style>
</head>
<body>
    <div class="header">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(file_exists($logoPath)): ?>
            <img src="<?php echo e($logoPath); ?>" alt="Logo GKI">
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <h2>GEREJA KRISTEN INDONESIA BETLEHEM</h2>
        <p>DOK II Jayapura — Klasis Jayapura</p>
    </div>

    <div class="content">
        <div class="nomor-surat">
            <p>Nomor: <?php echo e($surat->nomor_surat ?? '......../........./........'); ?></p>
        </div>

        <div class="judul-surat">SURAT <?php echo e(strtoupper($surat->jenis_surat)); ?></div>

        <div class="isi">
            <p>Yang bertanda tangan di bawah ini, Majelis Jemaat GKI Betlehem DOK II Jayapura, menerangkan bahwa:</p>

            <table class="data-table">
                <tr><td>Nama Lengkap</td><td>: <?php echo e($surat->jemaat->nama); ?></td></tr>
                <tr><td>NIK</td><td>: <?php echo e($surat->jemaat->nik ?? '-'); ?></td></tr>
                <tr><td>Jenis Kelamin</td><td>: <?php echo e($surat->jemaat->jenis_kelamin); ?></td></tr>
                <tr><td>Alamat</td><td>: <?php echo e($surat->jemaat->alamat ?? '-'); ?></td></tr>
                <tr><td>Sektor / Wilayah</td><td>: <?php echo e($surat->jemaat->sektor?->nama_wilayah ?? '-'); ?></td></tr>
                <tr><td>Status Baptis</td><td>: <?php echo e($surat->jemaat->status_baptis ? 'Sudah Dibaptis' : 'Belum Dibaptis'); ?></td></tr>
                <tr><td>Status Sidi</td><td>: <?php echo e($surat->jemaat->status_sidi ? 'Sudah Sidi' : 'Belum Sidi'); ?></td></tr>
            </table>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($surat->jenis_surat === 'Atestasi Keluar'): ?>
                <p>Adalah benar anggota jemaat GKI Betlehem DOK II Jayapura yang dengan ini dinyatakan pindah ke <strong><?php echo e($surat->tujuan_gereja); ?></strong>. Surat atestasi ini diterbitkan agar yang bersangkutan dapat diterima sebagai anggota jemaat di gereja tujuan.</p>
            <?php elseif($surat->jenis_surat === 'Atestasi Masuk'): ?>
                <p>Adalah benar telah diterima sebagai anggota jemaat GKI Betlehem DOK II Jayapura, yang sebelumnya berasal dari <strong><?php echo e($surat->asal_gereja); ?></strong>.</p>
            <?php elseif($surat->jenis_surat === 'Keterangan Aktif'): ?>
                <p>Adalah benar merupakan anggota jemaat aktif GKI Betlehem DOK II Jayapura. Surat keterangan ini diterbitkan untuk keperluan yang bersangkutan.</p>
            <?php else: ?>
                <p>Adalah benar merupakan anggota jemaat GKI Betlehem DOK II Jayapura.</p>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($surat->keterangan): ?>
                    <p>Keterangan: <?php echo e($surat->keterangan); ?></p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <p>Demikian surat keterangan ini dibuat untuk dapat dipergunakan sebagaimana mestinya.</p>
        </div>

        <div class="ttd">
            <p>Jayapura, <?php echo e($surat->tanggal_terbit ? \Carbon\Carbon::parse($surat->tanggal_terbit)->translatedFormat('d F Y') : now()->translatedFormat('d F Y')); ?></p>
            <p>Majelis Jemaat GKI Betlehem</p>
            <div class="nama"><?php echo e($surat->user->nama ?? 'Sekretariat'); ?></div>
            <p>Sekretaris</p>
        </div>
    </div>
</body>
</html>
<?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/admin/surat-keterangan/surat-pdf.blade.php ENDPATH**/ ?>