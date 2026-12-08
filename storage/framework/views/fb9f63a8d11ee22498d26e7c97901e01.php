<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Surat Undangan <?php echo e($jenis === 'baptis' ? 'Baptis Kudus' : 'Peneguhan Sidi'); ?> - <?php echo e($jemaat->nama); ?></title>
    <style>
        /* Pengaturan Kertas A4 Portrait dengan Margin Bersih & Proporsional */
        @page {
            size: A4 portrait;
            margin: 15mm 22mm 15mm 22mm;
        }

        body {
            font-family: 'Times New Roman', 'DejaVu Serif', serif;
            font-size: 10pt;
            color: #111827;
            line-height: 1.42;
            background: #ffffff;
        }

        /* ── KOP SURAT RESMI GKI ── */
        .kop-table {
            width: 100%;
            border-collapse: collapse;
        }

        .kop-logo {
            width: 58px;
            vertical-align: middle;
            text-align: left;
        }

        .kop-logo img {
            width: 50px;
            height: 50px;
        }

        .kop-text {
            vertical-align: middle;
            text-align: center;
            padding-right: 25px;
            /* Kompensasi visual agar simetris dengan logo */
        }

        .kop-sinode {
            font-size: 12.5pt;
            font-weight: bold;
            color: #0f274a;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .kop-sub {
            font-size: 8pt;
            font-style: italic;
            color: #374151;
            margin-top: 1px;
        }

        .kop-jemaat {
            font-size: 10.5pt;
            font-weight: bold;
            color: #0f274a;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-top: 2px;
        }

        .kop-alamat {
            font-size: 7.5pt;
            color: #4b5563;
            margin-top: 2px;
        }

        /* GARIS GANDA KOP SURAT */
        .kop-line-thick {
            border-top: 2px solid #0f274a;
            margin-top: 5px;
        }

        .kop-line-thin {
            border-top: 0.75px solid #0f274a;
            margin-top: 2px;
            margin-bottom: 8px;
        }

        /* ── METADATA PERSURATAN ── */
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }

        .meta-table td {
            vertical-align: top;
            font-size: 9.5pt;
            padding: 1px 0;
        }

        /* ── TUJUAN SURAT ── */
        .recipient-box {
            margin-bottom: 10px;
            font-size: 9.5pt;
            line-height: 1.35;
        }

        .recipient-name {
            font-size: 10.5pt;
            font-weight: bold;
            color: #0f274a;
        }

        /* ── SALAM & ISI ── */
        .salutation {
            font-style: italic;
            margin-bottom: 6px;
            font-size: 9.5pt;
        }

        p.paragraph {
            text-align: justify;
            text-indent: 24px;
            margin: 0 0 5px 0;
            font-size: 9.5pt;
            line-height: 1.45;
        }

        /* ── TABEL DATA JEMAAT ── */
        .data-table {
            width: 92%;
            margin: 4px auto 8px auto;
            border-collapse: collapse;
        }

        .data-table td {
            padding: 2px 0;
            font-size: 9.5pt;
            vertical-align: top;
        }

        .data-lbl {
            width: 145px;
            color: #374151;
        }

        .data-sep {
            width: 15px;
            text-align: center;
            color: #374151;
        }

        .data-val {
            color: #111827;
        }

        /* ── TANDA TANGAN MAJELIS JEMAAT ── */
        .ttd-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        .ttd-table td {
            width: 50%;
            vertical-align: top;
            text-align: center;
            font-size: 9pt;
        }

        .ttd-space {
            height: 38px;
        }

        .ttd-name {
            font-weight: bold;
            text-decoration: underline;
            color: #0f274a;
        }

        .ttd-role {
            font-size: 8pt;
            color: #4b5563;
            margin-top: 2px;
        }

        /* ── FOOTER AYAT ALKITAB ── */
        .verse-footer {
            margin-top: 12px;
            border-top: 0.5px solid #d1d5db;
            padding-top: 5px;
            text-align: center;
        }

        .verse-quote {
            font-size: 8pt;
            font-style: italic;
            color: #4b5563;
        }

        .verse-ref {
            font-size: 7.2pt;
            font-weight: bold;
            color: #8c643e;
            margin-top: 1px;
        }
    </style>
</head>

<body>

    <?php
        $usia = \Carbon\Carbon::parse($jemaat->tanggal_lahir)->age;
        $tglHariIni = \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM Y');
        $namaSakramen = $jenis === 'baptis' ? 'Baptis Kudus' : 'Peneguhan Sidi';
    ?>

    
    <table class="kop-table">
        <tr>
            <td class="kop-logo">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(file_exists($logoPath)): ?>
                    <img src="<?php echo e($logoPath); ?>" alt="Logo GKI Betlehem">
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </td>
            <td class="kop-text">
                <div class="kop-sinode">Gereja Kristen Injili Di Tanah Papua</div>
                <div class="kop-jemaat">Jemaat GKI Betlehem Dok II</div>
                <div class="kop-alamat">Jl. Dr. Sam Ratulangi Dok II, Jayapura - Papua &bull; Telp. (0967) 533471</div>
            </td>
        </tr>
    </table>

    <div class="kop-line-thick"></div>
    <div class="kop-line-thin"></div>

    
    <table class="meta-table">
        <tr>
            <td style="width: 58%;">
                <table style="border-collapse: collapse;">
                    <tr>
                        <td style="width: 65px; color:#4b5563;">Nomor</td>
                        <td style="width: 12px; text-align:center;">:</td>
                        <td>……/G-10/BTL/PHMJ/<?php echo e(\Carbon\Carbon::now()->format('m/Y')); ?></td>
                    </tr>
                    <tr>
                        <td style="color:#4b5563;">Lampiran</td>
                        <td style="text-align:center;">:</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td style="color:#4b5563;">Perihal</td>
                        <td style="text-align:center;">:</td>
                        <td><strong>Undangan Pelayanan <?php echo e($namaSakramen); ?></strong></td>
                    </tr>
                </table>
            </td>
            <td style="width: 42%; text-align: right;">
                Jayapura, <?php echo e($tglHariIni); ?>

            </td>
        </tr>
    </table>

    
    <div class="recipient-box">
        Kepada Yang Terhormat,<br>
        <span class="recipient-name">Sdr. / Sdri. <?php echo e($jemaat->nama); ?></span><br>
        Warga Jemaat <?php echo e($jemaat->sektor ? 'Sektor ' . $jemaat->sektor->nama_wilayah : 'GKI Betlehem Dok II'); ?><br>
        di –<br>
        &nbsp;&nbsp;&nbsp;&nbsp;<strong>Tempat</strong>
    </div>

    
    <div class="salutation">Salam sejahtera dalam kasih Tuhan Yesus Kristus,</div>

    <p class="paragraph">
        Sehubungan dengan program pelayanan sakramen dan pembinaan warga jemaat di lingkungan GKI Betlehem Dok II, kami
        menyampaikan bahwa berdasarkan catatan data kependudukan jemaat, Saudara/i telah memenuhi kriteria dan
        persyaratan usia untuk menerima pelayanan <strong><?php echo e($namaSakramen); ?></strong>.
    </p>

    <div style="font-size: 9.5pt; margin: 4px 0 2px 0;">Adapun data warga jemaat yang tercatat dalam sistem gereja:
    </div>

    
    <table class="data-table">
        <tr>
            <td class="data-lbl">Nama Lengkap</td>
            <td class="data-sep">:</td>
            <td class="data-val"><strong><?php echo e($jemaat->nama); ?></strong></td>
        </tr>
        <tr>
            <td class="data-lbl">Tempat, Tanggal Lahir</td>
            <td class="data-sep">:</td>
            <td class="data-val">
                <?php echo e($jemaat->tempat_lahir ?? '-'); ?>,
                <?php echo e($jemaat->tanggal_lahir ? $jemaat->tanggal_lahir->locale('id')->isoFormat('D MMMM Y') : '-'); ?>

                (Usia: <?php echo e($usia); ?> tahun)
            </td>
        </tr>
        <tr>
            <td class="data-lbl">Sektor Pelayanan</td>
            <td class="data-sep">:</td>
            <td class="data-val"><?php echo e($jemaat->sektor->nama_wilayah ?? 'Jemaat Induk'); ?></td>
        </tr>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($jenis === 'sidi' && $jemaat->tanggal_baptis): ?>
            <tr>
                <td class="data-lbl">Tanggal Baptis</td>
                <td class="data-sep">:</td>
                <td class="data-val">
                    <?php echo e(\Carbon\Carbon::parse($jemaat->tanggal_baptis)->locale('id')->isoFormat('D MMMM Y')); ?>

                </td>
            </tr>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <tr>
            <td class="data-lbl">Status Pelayanan</td>
            <td class="data-sep">:</td>
            <td class="data-val">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($jenis === 'baptis'): ?>
                    <em>Rekomendasi Penerimaan Sakramen Baptis Kudus</em>
                <?php else: ?>
                    <em>Rekomendasi Peneguhan Sidi (Pengakuan Iman Dewasa)</em>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </td>
        </tr>
    </table>

    <p class="paragraph">
        Melalui surat ini, Majelis Jemaat mengundang Saudara/i untuk dapat hadir mengikuti kegiatan katekisasi dan
        pembekalan khusus, serta melakukan konfirmasi pendaftaran melalui Sekretariat Gereja atau Koordinator Sektor
        setempat.
    </p>

    <p class="paragraph">
        Demikian surat undangan ini kami sampaikan dengan sukacita iman. Atas perhatian, kesiapan, dan kehadiran
        Saudara/i, kami ucapkan terima kasih. Kiranya Tuhan Yesus Kristus, Sang Kepala Gereja, senantiasa menyertai dan
        memberkati langkah kehidupan kita sekalian.
    </p>

    
    <table class="ttd-table">
        <tr>
            <td colspan="2" style="padding-bottom: 5px;">
                Majelis Jemaat GKI Betlehem Dok II Jayapura,<br>
                <strong>Pelaksana Harian Majelis Jemaat (PHMJ)</strong>
            </td>
        </tr>
        <tr>
            <td>
                Ketua PHMJ / Pelayan Firman,
                <div class="ttd-space"></div>
                <div class="ttd-name">Pdt. …………………………………</div>
                <div class="ttd-role">Pendeta Jemaat</div>
            </td>
            <td>
                Sekretaris PHMJ,
                <div class="ttd-space"></div>
                <div class="ttd-name">Pnt. …………………………………</div>
                <div class="ttd-role">Sekretaris Jemaat</div>
            </td>
        </tr>
    </table>

    
    <div class="verse-footer">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($jenis === 'baptis'): ?>
            <div class="verse-quote">"Karena itu pergilah, jadikanlah semua bangsa murid-Ku dan baptislah mereka dalam nama
                Bapa dan Anak dan Roh Kudus."</div>
            <div class="verse-ref">— Matius 28 : 19 —</div>
        <?php else: ?>
            <div class="verse-quote">"Karena itu, saudara-saudaraku, berusahalah sungguh-sungguh, supaya panggilan dan
                pilihanmu makin teguh."</div>
            <div class="verse-ref">— 2 Petrus 1 : 10 —</div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

</body>

</html><?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/admin/rekomendasi/undangan-pdf.blade.php ENDPATH**/ ?>