<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sertifikat Rekomendasi <?php echo e($jenis === 'baptis' ? 'Baptis Kudus' : 'Peneguhan Sidi'); ?> - <?php echo e($jemaat->nama); ?></title>
    <style>
        /* Format Sertifikat Resmi Full Ukuran A4 */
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
            font-size: 8.8pt;
            color: #1f2937;
            line-height: 1.38;
            background: #ffffff;
        }

        .serif {
            font-family: 'Times New Roman', 'DejaVu Serif', serif;
        }

        /* ── BINGKAI SERTIFIKAT FULL A4 (TRIPLE FRAME LUXURY) ── */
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
            padding: 18px 24px 16px;
            position: relative;
        }

        .watermark {
            position: absolute;
            top: 260px;
            left: 50%;
            margin-left: -140px;
            width: 280px;
            height: 280px;
            opacity: 0.05;
        }

        /* ── KOP RESMI GKI ── */
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table td {
            vertical-align: middle;
        }

        .logo-cell {
            width: 65px;
            text-align: center;
        }

        .logo-cell img {
            width: 58px;
            height: 58px;
        }

        .header-text {
            text-align: center;
            padding: 0 6px;
        }

        .org-name {
            font-family: 'Times New Roman', 'DejaVu Serif', serif;
            font-size: 14pt;
            font-weight: bold;
            color: #14305a;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .org-sub {
            font-size: 7.2pt;
            color: #374a66;
            margin-top: 1px;
        }

        .org-addr {
            font-size: 6.8pt;
            color: #6b7280;
            margin-top: 1px;
        }

        .rule-thick {
            border-top: 2px solid #14305a;
            margin-top: 7px;
        }

        .rule-thin {
            border-top: 1px solid #b8975a;
            margin-top: 2px;
            margin-bottom: 12px;
        }

        /* ── JUDUL SERTIFIKAT ── */
        .doc-badge {
            text-align: center;
            font-size: 8pt;
            font-weight: bold;
            color: #b8975a;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 2px;
        }

        .doc-title {
            text-align: center;
            font-family: 'Times New Roman', 'DejaVu Serif', serif;
            font-size: 21pt;
            font-weight: bold;
            color: #14305a;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .title-ornament {
            text-align: center;
            margin: 3px 0 10px;
            color: #b8975a;
            font-size: 8.5pt;
            letter-spacing: 5px;
        }

        /* ── AYAT / NATS PEMBIMBING ── */
        .verse {
            width: 86%;
            margin: 0 auto 10px;
            text-align: center;
        }

        .verse-text {
            font-family: 'Times New Roman', 'DejaVu Serif', serif;
            font-size: 9pt;
            font-style: italic;
            line-height: 1.45;
            color: #374151;
        }

        .verse-ref {
            margin-top: 3px;
            font-size: 7.8pt;
            font-weight: bold;
            color: #8a6d2f;
        }

        /* ── NOMOR & IDENTITAS ── */
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
            border-top: 1px solid #d9d4c3;
            border-bottom: 1px solid #d9d4c3;
        }

        .meta-table td {
            padding: 3px 2px;
            font-size: 8.2pt;
        }

        .meta-label {
            width: 60px;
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

        /* ── PERNYATAAN REKOMENDASI ── */
        .statement {
            text-align: center;
            font-size: 8.2pt;
            font-weight: bold;
            color: #374a66;
            letter-spacing: 0.8px;
            margin: 8px 0 6px;
        }

        /* ── PENERIMA REKOMENDASI ── */
        .recipient-wrap {
            margin: 3px 0 10px;
            padding: 7px 0;
            border-top: 1px solid #b8975a;
            border-bottom: 1px solid #b8975a;
            text-align: center;
        }

        .recipient-name {
            font-family: 'Times New Roman', 'DejaVu Serif', serif;
            font-size: 19pt;
            font-weight: bold;
            color: #14305a;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        /* ── BIODATA REKOMENDASI ── */
        .biodata {
            width: 82%;
            margin: 0 auto 10px;
            border-collapse: collapse;
        }

        .biodata td {
            padding: 3.5px 3px;
            font-size: 8.5pt;
            vertical-align: top;
            border-bottom: 1px dotted #cfc8b0;
        }

        .biodata tr:last-child td {
            border-bottom: none;
        }

        .bio-lbl {
            width: 35%;
            color: #6b7280;
        }

        .bio-sep {
            width: 4%;
            text-align: center;
            color: #8a6d2f;
        }

        .bio-val {
            width: 61%;
            font-weight: bold;
            color: #14305a;
        }

        /* ── KOTAK INFORMASI / PEMBERITAHUAN ── */
        .notice-box {
            width: 90%;
            margin: 6px auto 10px;
            padding: 6px 10px;
            background: #fdfbf7;
            border: 1px solid #e7dfcb;
            text-align: center;
            font-size: 8pt;
            color: #4b5563;
            line-height: 1.4;
        }

        /* ── TANDA TANGAN RESMI PHMJ ── */
        .sig {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }

        .sig td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            font-size: 8pt;
        }

        .sig-date {
            color: #6b7280;
            min-height: 12px;
            margin-bottom: 2px;
        }

        .sig-org {
            font-weight: bold;
            color: #374a66;
            line-height: 1.3;
        }

        .sig-space {
            height: 42px;
        }

        .sig-name {
            display: inline-block;
            min-width: 150px;
            padding-bottom: 1px;
            border-bottom: 1px solid #14305a;
            font-weight: bold;
            color: #14305a;
        }

        .sig-role {
            margin-top: 2px;
            font-size: 7.4pt;
            color: #6b7280;
        }
    </style>
</head>
<body>

    <?php
        $usia = \Carbon\Carbon::parse($jemaat->tanggal_lahir)->age;
        $tglHariIni = \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM Y');
        $namaSakramen = $jenis === 'baptis' ? 'Baptis Kudus' : 'Peneguhan Sidi';

        $verseText = $jenis === 'baptis'
            ? '"Dengan demikian kita telah dikuburkan bersama-sama dengan Dia oleh baptisan dalam kematian, supaya sama seperti Kristus telah dibangkitkan dari antara orang mati oleh kemuliaan Bapa, demikian juga kita akan hidup dalam hidup yang baru."'
            : '"Hendaklah engkau setia sampai mati, dan Aku akan mengaruniakan kepadamu mahkota kehidupan. Siapa bertelinga, hendaklah ia mendengarkan apa yang dikatakan Roh kepada jemaat-jemaat."';
        $verseRef = $jenis === 'baptis' ? 'Roma 6 : 4' : 'Wahyu 2 : 10b';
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
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hasLogo): ?>
                                <img src="<?php echo e($logoPath); ?>" alt="Logo GKI">
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                        <td class="header-text">
                            <div class="org-name">Gereja Kristen Injili Di Tanah Papua</div>
                            <div class="org-sub">Lembaga Keagamaan Gereja &bull; Anggota PGI</div>
                            <div class="org-sub">Klasis Jayapura &bull; Jemaat GKI Betlehem Dok II Jayapura</div>
                            <div class="org-addr">Jl. Dr. Sam Ratulangi Dok II, Jayapura, Papua &bull; Telp. (0967) 533471</div>
                        </td>
                        <td class="logo-cell">&nbsp;</td>
                    </tr>
                </table>

                <div class="rule-thick"></div>
                <div class="rule-thin"></div>

                
                <div class="doc-badge">Sertifikat Undangan &amp; Rekomendasi</div>
                <div class="doc-title"><?php echo e($namaSakramen); ?></div>
                <div class="title-ornament">&#9472;&#9472;&#9472; &#10022; &#9472;&#9472;&#9472;</div>

                
                <div class="verse">
                    <div class="verse-text"><?php echo e($verseText); ?></div>
                    <div class="verse-ref"><?php echo e($verseRef); ?></div>
                </div>

                
                <table class="meta-table">
                    <tr>
                        <td class="meta-label">No. Rek.</td>
                        <td class="meta-sep">:</td>
                        <td class="meta-val">……/G-10/BTL/PHMJ/<?php echo e(\Carbon\Carbon::now()->format('m/Y')); ?></td>
                    </tr>
                    <tr>
                        <td class="meta-label">Jemaat</td>
                        <td class="meta-sep">:</td>
                        <td class="meta-val">
                            GKI Betlehem Dok II Jayapura 
                            (Sektor: <?php echo e($jemaat->sektor?->nama_wilayah ?? 'Jemaat Induk'); ?>)
                        </td>
                    </tr>
                </table>

                
                <div class="statement">DIBERIKAN SEBAGAI REKOMENDASI DAN UNDANGAN PELAYANAN SAKRAMEN KEPADA :</div>

                
                <div class="recipient-wrap">
                    <span class="recipient-name"><?php echo e($jemaat->nama); ?></span>
                </div>

                
                <table class="biodata">
                    <tr>
                        <td class="bio-lbl">Tempat / Tgl. Lahir</td>
                        <td class="bio-sep">:</td>
                        <td class="bio-val">
                            <?php echo e(strtoupper($jemaat->tempat_lahir ?? 'JAYAPURA')); ?>, 
                            <?php echo e($jemaat->tanggal_lahir ? strtoupper(\Carbon\Carbon::parse($jemaat->tanggal_lahir)->translatedFormat('d F Y')) : '-'); ?>

                        </td>
                    </tr>
                    <tr>
                        <td class="bio-lbl">Usia Saat Ini</td>
                        <td class="bio-sep">:</td>
                        <td class="bio-val">
                            <?php echo e($usia); ?> TAHUN 
                            (Memenuhi Persyaratan Usia &ge; <?php echo e($jenis === 'baptis' ? '12' : '17'); ?> Tahun)
                        </td>
                    </tr>
                    <tr>
                        <td class="bio-lbl">Sektor Pelayanan</td>
                        <td class="bio-sep">:</td>
                        <td class="bio-val"><?php echo e(strtoupper($jemaat->sektor?->nama_wilayah ?? 'GKI BETLEHEM DOK II')); ?></td>
                    </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($jenis === 'sidi' && $jemaat->tanggal_baptis): ?>
                    <tr>
                        <td class="bio-lbl">Tanggal Baptisan</td>
                        <td class="bio-sep">:</td>
                        <td class="bio-val"><?php echo e(strtoupper(\Carbon\Carbon::parse($jemaat->tanggal_baptis)->translatedFormat('d F Y'))); ?></td>
                    </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <tr>
                        <td class="bio-lbl">Rekomendasi Pelayanan</td>
                        <td class="bio-sep">:</td>
                        <td class="bio-val">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($jenis === 'baptis'): ?>
                                PENERIMAAN SAKRAMEN BAPTIS KUDUS
                            <?php else: ?>
                                PENEGUHAN SIDI (PENGAKUAN IMAN DEWASA)
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                    </tr>
                </table>

                
                <div class="notice-box">
                    <strong>Pemberitahuan:</strong> Saudara/i diundang untuk mengikuti pembekalan katekisasi dan persiapan pelayanan sakramen. Mohon segera melakukan konfirmasi pendaftaran melalui Sekretariat Majelis Jemaat GKI Betlehem Dok II Jayapura.
                </div>

                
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
                            <div class="sig-date">Jayapura, <?php echo e($tglHariIni); ?></div>
                            <div class="sig-org">
                                Pelaksana Harian Majelis Jemaat<br>
                                GKI Betlehem Dok II Jayapura
                            </div>
                            <div class="sig-space"></div>
                            <div class="sig-name">Sekretaris PHMJ</div>
                            <div class="sig-role">Sekretaris Jemaat</div>
                        </td>
                    </tr>
                </table>

            </div>
        </div>
    </div>

</body>
</html>
<?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/admin/rekomendasi/undangan-sertifikat-pdf.blade.php ENDPATH**/ ?>