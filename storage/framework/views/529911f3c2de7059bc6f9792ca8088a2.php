<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title><?php echo e($pengajuan->jenis_sakramen); ?> - GKI Betlehem Dok II</title>
    <style>
        /* Dirancang untuk DomPDF: tabel, border, dan font bawaan (tanpa flexbox/transform/CSS variable) */
        @page {
            size: A4 portrait;
            margin: 8mm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 9pt;
            color: #1f2937;
            line-height: 1.4;
        }

        .serif {
            font-family: 'Times New Roman', 'DejaVu Serif', serif;
        }

        /* ---------- BINGKAI: biru tua tebal + garis emas tipis ---------- */
        .frame-navy {
            border: 3px solid #14305a;
            padding: 4px;
        }

        .frame-gold {
            border: 1px solid #b8975a;
            padding: 4px;
        }

        .frame-body {
            border: 1px solid #14305a;
            padding: 18px 26px 16px;
            position: relative;
        }

        .watermark {
            position: absolute;
            top: 300px;
            left: 50%;
            margin-left: -150px;
            width: 300px;
            height: 300px;
            opacity: 0.05;
        }

        /* ---------- KOP ---------- */
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table td {
            vertical-align: middle;
        }

        .logo-cell {
            width: 70px;
            text-align: center;
        }

        .logo-cell img {
            width: 62px;
            height: 62px;
        }

        .header-text {
            text-align: center;
            padding: 0 6px;
        }

        .org-name {
            font-family: 'Times New Roman', 'DejaVu Serif', serif;
            font-size: 15pt;
            font-weight: bold;
            color: #14305a;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .org-sub {
            font-size: 7.4pt;
            color: #374a66;
            margin-top: 2px;
        }

        .org-addr {
            font-size: 6.9pt;
            color: #6b7280;
            margin-top: 1px;
        }

        .rule-thick {
            border-top: 2px solid #14305a;
            margin-top: 8px;
        }

        .rule-thin {
            border-top: 1px solid #b8975a;
            margin-top: 2px;
            margin-bottom: 16px;
        }

        /* ---------- JUDUL ---------- */
        .doc-title {
            text-align: center;
            font-family: 'Times New Roman', 'DejaVu Serif', serif;
            font-size: 27pt;
            font-weight: bold;
            color: #14305a;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .title-ornament {
            text-align: center;
            margin: 5px 0 12px;
            color: #b8975a;
            font-size: 9pt;
            letter-spacing: 6px;
        }

        /* ---------- NATS ---------- */
        .verse {
            width: 84%;
            margin: 0 auto 14px;
            text-align: center;
        }

        .verse-text {
            font-family: 'Times New Roman', 'DejaVu Serif', serif;
            font-size: 9.6pt;
            font-style: italic;
            line-height: 1.5;
            color: #374151;
        }

        .verse-ref {
            margin-top: 4px;
            font-size: 8pt;
            font-weight: bold;
            color: #8a6d2f;
        }

        /* ---------- NOMOR & JEMAAT ---------- */
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            border-top: 1px solid #d9d4c3;
            border-bottom: 1px solid #d9d4c3;
        }

        .meta-table td {
            padding: 4px 2px;
            font-size: 8.4pt;
        }

        .meta-label {
            width: 50px;
            color: #6b7280;
        }

        .meta-sep {
            width: 10px;
            color: #8a6d2f;
        }

        .meta-val {
            color: #14305a;
            font-weight: bold;
        }

        /* ---------- FORMULA ---------- */
        .formula {
            text-align: center;
            margin: 12px 0 10px;
        }

        .formula-1 {
            font-family: 'Times New Roman', 'DejaVu Serif', serif;
            font-size: 11pt;
            color: #374151;
        }

        .formula-2 {
            margin-top: 2px;
            font-size: 8.6pt;
            font-weight: bold;
            color: #8a6d2f;
            letter-spacing: 1px;
        }

        .formula-3 {
            margin-top: 3px;
            font-family: 'Times New Roman', 'DejaVu Serif', serif;
            font-size: 13pt;
            font-weight: bold;
            font-style: italic;
            color: #14305a;
        }

        /* ---------- WAKTU & TEMPAT ---------- */
        .schedule {
            width: 100%;
            border-collapse: collapse;
            margin: 6px 0 12px;
        }

        .schedule td {
            width: 33.33%;
            text-align: center;
            padding: 6px 4px;
            border: 1px solid #d9d4c3;
            vertical-align: top;
        }

        .sch-lbl {
            font-size: 7.2pt;
            color: #6b7280;
        }

        .sch-val {
            margin-top: 2px;
            font-size: 10.5pt;
            font-weight: bold;
            color: #14305a;
        }

        /* ---------- PERNYATAAN ---------- */
        .statement {
            text-align: center;
            font-size: 8.4pt;
            font-weight: bold;
            color: #374a66;
            letter-spacing: 0.8px;
            margin: 10px 0 8px;
        }

        /* ---------- NAMA PENERIMA ---------- */
        .recipient-wrap {
            margin: 4px 0 12px;
            padding: 9px 0;
            border-top: 1px solid #b8975a;
            border-bottom: 1px solid #b8975a;
            text-align: center;
        }

        .recipient-name {
            font-family: 'Times New Roman', 'DejaVu Serif', serif;
            font-size: 20pt;
            font-weight: bold;
            color: #14305a;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        /* ---------- BIODATA ---------- */
        .biodata {
            width: 80%;
            margin: 0 auto 14px;
            border-collapse: collapse;
        }

        .biodata td {
            padding: 4px 3px;
            font-size: 8.8pt;
            vertical-align: top;
            border-bottom: 1px dotted #cfc8b0;
        }

        .biodata tr:last-child td {
            border-bottom: none;
        }

        .bio-lbl {
            width: 34%;
            color: #6b7280;
        }

        .bio-sep {
            width: 4%;
            text-align: center;
            color: #8a6d2f;
        }

        .bio-val {
            width: 62%;
            font-weight: bold;
            color: #14305a;
        }

        /* ---------- TANDA TANGAN ---------- */
        .sig {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }

        .sig td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            font-size: 8.2pt;
        }

        .sig-date {
            color: #6b7280;
            min-height: 12px;
            margin-bottom: 2px;
        }

        .sig-org {
            font-weight: bold;
            color: #374a66;
            line-height: 1.35;
        }

        .sig-space {
            height: 46px;
        }

        .sig-name {
            display: inline-block;
            min-width: 160px;
            padding-bottom: 1px;
            border-bottom: 1px solid #14305a;
            font-weight: bold;
            color: #14305a;
        }

        .sig-role {
            margin-top: 2px;
            font-size: 7.6pt;
            color: #6b7280;
        }
    </style>
</head>

<body>

    <?php
        $configSakramen = [
            'Baptis' => [
                'title' => 'Surat Baptisan',
                'verse' => '"Dengan demikian kita telah dikuburkan bersama-sama dengan Dia oleh baptisan dalam kematian, supaya sama seperti Kristus telah dibangkitkan dari antara orang mati oleh kemuliaan Bapa, demikian juga kita akan hidup dalam hidup yang baru."',
                'ref' => 'Roma 6 : 4',
                'formula_1' => 'Dalam Nama Allah',
                'formula_2' => 'BAPA, ANAK, dan ROH KUDUS yaitu :',
                'formula_3' => 'Tuhan Yesus Kristus',
                'statement' => 'TELAH DIBAPTISKAN DALAM AIR SESUAI FIRMAN TUHAN :',
                'pelayan_label' => 'Baptisan dilakukan oleh',
            ],
            'Sidi' => [
                'title' => 'Surat Peneguhan Sidi',
                'verse' => '"Hendaklah engkau setia sampai mati, dan Aku akan mengaruniakan kepadamu mahkota kehidupan. Siapa bertelinga, hendaklah ia mendengarkan apa yang dikatakan Roh kepada jemaat-jemaat."',
                'ref' => 'Wahyu 2 : 10b',
                'formula_1' => 'Dalam Nama Allah',
                'formula_2' => 'BAPA, ANAK, dan ROH KUDUS yaitu :',
                'formula_3' => 'Tuhan Yesus Kristus',
                'statement' => 'TELAH MENGAKU IMAN DAN DITEGUHKAN MENJADI ANGGOTA SIDI GEREJA :',
                'pelayan_label' => 'Peneguhan Sidi dilakukan oleh',
            ],
            'Pernikahan' => [
                'title' => 'Surat Pemberkatan Nikah',
                'verse' => '"Demikianlah mereka bukan lagi dua, melainkan satu. Karena itu, apa yang telah dipersatukan Allah, tidak boleh diceraikan manusia."',
                'ref' => 'Matius 19 : 6',
                'formula_1' => 'Dalam Nama Allah',
                'formula_2' => 'BAPA, ANAK, dan ROH KUDUS yaitu :',
                'formula_3' => 'Tuhan Yesus Kristus',
                'statement' => 'TELAH DITEGUHKAN DAN DIBERKATI DALAM PERKAWINAN KUDUS :',
                'pelayan_label' => 'Pemberkatan Nikah oleh',
            ],
            'Pemakaman' => [
                'title' => 'Surat Pelayanan Pemakaman',
                'verse' => '"Yesus berkata: Akulah kebangkitan dan hidup; barangsiapa percaya kepada-Ku, ia akan hidup walaupun ia sudah mati, dan setiap orang yang hidup dan yang percaya kepada-Ku, tidak akan mati selama-lamanya."',
                'ref' => 'Yohanes 11 : 25-26',
                'formula_1' => 'Dalam Kasih dan Pengharapan Iman Kristiani',
                'formula_2' => 'KEPADA ALLAH BAPA, ANAK, DAN ROH KUDUS :',
                'formula_3' => 'Tuhan Yesus Kristus Kebangkitan & Hidup',
                'statement' => 'TELAH DILAYANI DALAM IBADAH PENGUBURAN & PENGHIBURAN KRISTIANI :',
                'pelayan_label' => 'Ibadah Pemakaman oleh',
            ],
        ];

        $cfg = $configSakramen[$pengajuan->jenis_sakramen] ?? [
            'title' => 'Surat ' . $pengajuan->jenis_sakramen,
            'verse' => '"Segala perkara dapat kutanggung di dalam Dia yang memberi kekuatan kepadaku."',
            'ref' => 'Filipi 4 : 13',
            'formula_1' => 'Dalam Nama Allah',
            'formula_2' => 'BAPA, ANAK, dan ROH KUDUS yaitu :',
            'formula_3' => 'Tuhan Yesus Kristus',
            'statement' => 'TELAH DILAYANI DALAM SAKRAMEN ' . strtoupper($pengajuan->jenis_sakramen) . ' :',
            'pelayan_label' => 'Pelayanan Sakramen oleh',
        ];

        $tglObj = $pengajuan->tanggal_pelaksanaan
            ? \Carbon\Carbon::parse($pengajuan->tanggal_pelaksanaan)
            : \Carbon\Carbon::parse($pengajuan->tanggal_pengajuan);

        $namaHari = $tglObj->translatedFormat('l');
        $tglBulanTahun = strtoupper($tglObj->translatedFormat('d F Y'));
        $tglSurat = $tglObj->translatedFormat('d F Y');
        $hasLogo = !empty($logoPath) && file_exists($logoPath);
    ?>

    <div class="frame-navy">
        <div class="frame-gold">
            <div class="frame-body">

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hasLogo): ?>
                    <img class="watermark" src="<?php echo e($logoPath); ?>" alt="">
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                
                <table class="header-table">
                    <tr>
                        <td class="logo-cell">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hasLogo): ?><img src="<?php echo e($logoPath); ?>" alt="Logo GKI"><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                        <td class="header-text">
                            <div class="org-name">Gereja Kristen Injili Di Tanah Papua</div>
                            <div class="org-sub">Lembaga Keagamaan Gereja &bull; Anggota PGI</div>
                            <div class="org-sub">Klasis Jayapura &bull; Jemaat GKI Betlehem Dok II Jayapura</div>
                            <div class="org-addr">Jl. Dr. Sam Ratulangi Dok II, Jayapura, Papua &bull; Telp. (0967)
                                533471</div>
                        </td>
                        <td class="logo-cell">&nbsp;</td>
                    </tr>
                </table>
                <div class="rule-thick"></div>
                <div class="rule-thin"></div>

                
                <div class="doc-title"><?php echo e($cfg['title']); ?></div>
                <div class="title-ornament">&#9472;&#9472;&#9472; &#10022; &#9472;&#9472;&#9472;</div>

                
                <div class="verse">
                    <div class="verse-text"><?php echo e($cfg['verse']); ?></div>
                    <div class="verse-ref"><?php echo e($cfg['ref']); ?></div>
                </div>

                
                <table class="meta-table">
                    <tr>
                        <td class="meta-label">No.</td>
                        <td class="meta-sep">:</td>
                        <td class="meta-val"><?php echo e($pengajuan->nomor_sertifikat ?? ('03 / SB / GKI-BTL / ' . date('Y'))); ?>

                        </td>
                    </tr>
                    <tr>
                        <td class="meta-label">Jemaat</td>
                        <td class="meta-sep">:</td>
                        <td class="meta-val">
                            GKI Betlehem Dok II Jayapura (Sektor:
                            <?php echo e($pengajuan->jemaat->sektor?->nama_wilayah ?? 'Galilea'); ?>)
                        </td>
                    </tr>
                </table>

                
                <div class="formula">
                    <div class="formula-1"><?php echo e($cfg['formula_1']); ?></div>
                    <div class="formula-2"><?php echo e($cfg['formula_2']); ?></div>
                    <div class="formula-3"><?php echo e($cfg['formula_3']); ?></div>
                </div>

                
                <table class="schedule">
                    <tr>
                        <td>
                            <div class="sch-lbl">Pada hari</div>
                            <div class="sch-val"><?php echo e($namaHari); ?></div>
                        </td>
                        <td>
                            <div class="sch-lbl">Tanggal</div>
                            <div class="sch-val"><?php echo e($tglBulanTahun); ?></div>
                        </td>
                        <td>
                            <div class="sch-lbl">Bertempat di</div>
                            <div class="sch-val" style="font-size: 9pt;">
                                <?php echo e(strtoupper($pengajuan->tempat ?? 'GKI Betlehem Dok II Jayapura')); ?></div>
                        </td>
                    </tr>
                </table>

                
                <div class="statement"><?php echo e($cfg['statement']); ?></div>

                
                <div class="recipient-wrap">
                    <span class="recipient-name"><?php echo e($pengajuan->jemaat->nama); ?></span>
                </div>

                
                <table class="biodata">
                    <tr>
                        <td class="bio-lbl">Tempat / Tgl. Lahir</td>
                        <td class="bio-sep">:</td>
                        <td class="bio-val">
                            <?php echo e(strtoupper($pengajuan->jemaat->tempat_lahir ?? 'JAYAPURA')); ?>,
                            <?php echo e($pengajuan->jemaat->tanggal_lahir ? strtoupper(\Carbon\Carbon::parse($pengajuan->jemaat->tanggal_lahir)->translatedFormat('d F Y')) : '-'); ?>

                        </td>
                    </tr>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pengajuan->jenis_sakramen === 'Pernikahan' && $pengajuan->detailPernikahan): ?>
                        <tr>
                            <td class="bio-lbl">Nama Pasangan</td>
                            <td class="bio-sep">:</td>
                            <td class="bio-val"><?php echo e(strtoupper($pengajuan->detailPernikahan->nama_pasangan)); ?></td>
                        </tr>
                    <?php elseif($pengajuan->jenis_sakramen === 'Pemakaman' && $pengajuan->detailPemakaman): ?>
                        <tr>
                            <td class="bio-lbl">Nama Almarhum/ah</td>
                            <td class="bio-sep">:</td>
                            <td class="bio-val"><?php echo e(strtoupper($pengajuan->detailPemakaman->nama_almarhum)); ?></td>
                        </tr>
                        <tr>
                            <td class="bio-lbl">Tempat Pemakaman</td>
                            <td class="bio-sep">:</td>
                            <td class="bio-val">
                                <?php echo e(strtoupper($pengajuan->detailPemakaman->tempat_pemakaman ?? 'TPU JAYAPURA')); ?></td>
                        </tr>
                    <?php else: ?>
                        <tr>
                            <td class="bio-lbl">Jenis Kelamin</td>
                            <td class="bio-sep">:</td>
                            <td class="bio-val"><?php echo e(strtoupper($pengajuan->jemaat->jenis_kelamin ?? '-')); ?></td>
                        </tr>
                        <tr>
                            <td class="bio-lbl">Wilayah / Sektor</td>
                            <td class="bio-sep">:</td>
                            <td class="bio-val">
                                <?php echo e(strtoupper($pengajuan->jemaat->sektor?->nama_wilayah ?? 'GKI BETLEHEM DOK II')); ?></td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <tr>
                        <td class="bio-lbl"><?php echo e($cfg['pelayan_label']); ?></td>
                        <td class="bio-sep">:</td>
                        <td class="bio-val">Pdt. S. TARIGAN, S.Th</td>
                    </tr>
                </table>

                
                <table class="sig">
                    <tr>
                        <td>
                            <div class="sig-date">&nbsp;</div>
                            <div class="sig-org">Pelayan Firman &amp; Sakramen</div>
                            <div class="sig-space"></div>
                            <div class="sig-name">Pdt. S. TARIGAN, S.Th</div>
                            <div class="sig-role">Pendeta Jemaat</div>
                        </td>
                        <td>
                            <div class="sig-date">Jayapura, <?php echo e($tglSurat); ?></div>
                            <div class="sig-org">
                                Gereja Kristen Injili Di Tanah Papua<br>
                                Jemaat Betlehem Dok II Jayapura
                            </div>
                            <div class="sig-space"></div>
                            <div class="sig-name"><?php echo e($pengajuan->verifikator?->nama ?? 'Sekretaris Majelis'); ?></div>
                            <div class="sig-role">Sekretaris Jemaat</div>
                        </td>
                    </tr>
                </table>

            </div>
        </div>
    </div>

</body>

</html><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views\admin\sakramen\sertifikat-pdf.blade.php ENDPATH**/ ?>