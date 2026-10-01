<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Surat Sakramen - GKI Betlehem Dok II</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 8mm 10mm 8mm 10mm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Times New Roman', 'DejaVu Serif', serif;
            font-size: 9.5pt;
            color: #1a202c;
            background: #ffffff;
            line-height: 1.35;
        }

        /* BINGKAI SERTIFIKAT KLASIK (Gaya Referensi) */
        .cert-outer-border {
            border: 3.5px double #154273;
            padding: 3px;
            width: 100%;
        }

        .cert-inner-border {
            border: 1px solid #154273;
            padding: 16px 22px 14px 22px;
            position: relative;
        }

        /* KOP SURAT */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 4px;
        }

        .header-table td {
            vertical-align: middle;
            border: none;
        }

        .logo-box {
            width: 65px;
            text-align: center;
        }

        .logo-frame {
            border: 1px solid #154273;
            border-radius: 4px;
            padding: 3px;
            display: inline-block;
            background: #ffffff;
        }

        .logo-frame img {
            width: 50px;
            height: auto;
            display: block;
        }

        .header-text {
            text-align: center;
            padding-left: 6px;
            padding-right: 6px;
        }

        .church-title-main {
            font-family: 'Times New Roman', serif;
            font-size: 14pt;
            font-weight: bold;
            color: #154273;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .church-subtitle-inst {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 7.5pt;
            font-weight: bold;
            color: #334155;
            letter-spacing: 0.8px;
            margin-top: 1px;
            text-transform: uppercase;
        }

        .church-subtitle-synod {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 7pt;
            color: #475569;
            margin-top: 1px;
        }

        .church-address {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 7pt;
            color: #64748b;
            margin-top: 2px;
        }

        .header-divider {
            border-top: 1.5px solid #154273;
            margin-top: 6px;
            margin-bottom: 10px;
        }

        /* JUDUL SURAT RESMI */
        .doc-title-box {
            text-align: center;
            margin-bottom: 8px;
        }

        .doc-title {
            font-family: 'Times New Roman', serif;
            font-size: 21pt;
            font-weight: bold;
            color: #154273;
            letter-spacing: 1px;
        }

        /* KOTAK NATS AYAT ALKITAB */
        .verse-box {
            border: 1px solid #334155;
            background-color: #fafbfc;
            padding: 6px 12px;
            margin: 0 auto 10px auto;
            font-size: 8.5pt;
            line-height: 1.35;
        }

        .verse-text {
            font-style: italic;
            color: #1e293b;
        }

        .verse-ref {
            text-align: right;
            font-weight: bold;
            font-style: normal;
            color: #154273;
            margin-top: 2px;
            font-size: 8pt;
        }

        /* METADATA NOMOR & JEMAAT */
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
            font-size: 9pt;
        }

        .meta-table td {
            padding: 1.5px 0;
            vertical-align: top;
            border: none;
        }

        .meta-label {
            width: 65px;
            color: #334155;
            font-weight: 500;
        }

        .meta-sep {
            width: 12px;
            text-align: center;
            color: #334155;
        }

        .meta-val {
            color: #0f172a;
            font-weight: bold;
        }

        /* FORMULA PENGAKUAN IMAN */
        .formula-section {
            text-align: center;
            margin: 8px 0 8px 0;
            line-height: 1.4;
        }

        .formula-top {
            font-size: 11pt;
            font-weight: bold;
            color: #0f172a;
        }

        .formula-mid {
            font-size: 10pt;
            font-weight: bold;
            color: #154273;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .formula-bottom {
            font-size: 12pt;
            font-weight: bold;
            font-style: italic;
            color: #0f172a;
            letter-spacing: 0.5px;
        }

        /* JADWAL PELAKSANAAN */
        .schedule-table {
            width: 100%;
            border-collapse: collapse;
            margin: 8px 0 10px 0;
            font-size: 9.5pt;
        }

        .schedule-table td {
            padding: 2.5px 0;
            border: none;
            vertical-align: middle;
        }

        /* PERNYATAAN BAPTISAN */
        .statement-box {
            text-align: center;
            font-size: 10pt;
            font-weight: bold;
            color: #0f172a;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin: 10px 0 6px 0;
        }

        /* NAMA KANDIDAT PENERIMA SAKRAMEN */
        .recipient-box {
            text-align: center;
            margin: 6px 0 12px 0;
        }

        .recipient-flank-line {
            display: inline-block;
            width: 45px;
            height: 1px;
            background: #154273;
            vertical-align: middle;
            margin: 0 10px;
        }

        .recipient-name {
            display: inline-block;
            font-size: 17pt;
            font-weight: bold;
            color: #154273;
            letter-spacing: 1px;
            text-transform: uppercase;
            vertical-align: middle;
        }

        /* TABEL BIODATA DETAIL */
        .biodata-table {
            width: 90%;
            margin: 0 auto 12px auto;
            border-collapse: collapse;
            font-size: 9.2pt;
        }

        .biodata-table td {
            padding: 3px 2px;
            vertical-align: top;
            border: none;
        }

        .biodata-lbl {
            width: 32%;
            color: #334155;
            font-weight: 500;
        }

        .biodata-sep {
            width: 4%;
            text-align: center;
            color: #334155;
        }

        .biodata-val {
            width: 64%;
            font-weight: bold;
            color: #0f172a;
        }

        /* FOOTER & TANDA TANGAN (Sesuai Referensi) */
        .sig-container {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .sig-container td {
            vertical-align: top;
            border: none;
        }

        .sig-left {
            width: 45%;
            text-align: center;
            font-size: 8.8pt;
        }

        .sig-right {
            width: 55%;
            text-align: center;
            font-size: 8.8pt;
        }

        .sig-date {
            margin-bottom: 2px;
            color: #1e293b;
        }

        .sig-church {
            font-weight: bold;
            color: #154273;
            line-height: 1.3;
        }

        .sig-space {
            height: 48px;
        }

        .sig-line-name {
            font-weight: bold;
            color: #0f172a;
            border-bottom: 1px solid #0f172a;
            display: inline-block;
            padding-bottom: 1px;
            min-width: 170px;
        }

        .sig-role {
            font-size: 8pt;
            color: #475569;
            margin-top: 2px;
        }
    </style>
</head>
<body>

<div class="cert-outer-border">
    <div class="cert-inner-border">

        
        <table class="header-table">
            <tr>
                <td class="logo-box">
                    <div class="logo-frame">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(file_exists($logoPath)): ?>
                            <img src="<?php echo e($logoPath); ?>" alt="Logo GKI">
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </td>
                <td class="header-text">
                    <div class="church-title-main">Gereja Kristen Injili Di Tanah Papua</div>
                    <div class="church-subtitle-inst">LEMBAGA KEAGAMAAN GEREJA &bull; ANGGOTA PGI</div>
                    <div class="church-subtitle-synod">Klasis Jayapura &bull; Jemaat GKI Betlehem Dok II Jayapura</div>
                    <div class="church-address">Jl. Dr. Sam Ratulangi Dok II, Jayapura, Papua &bull; Telp. (0967) 533471</div>
                </td>
                <td class="logo-box">
                    
                    <div class="logo-frame" style="visibility: hidden;">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(file_exists($logoPath)): ?>
                            <img src="<?php echo e($logoPath); ?>" alt="">
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </td>
            </tr>
        </table>

        <div class="header-divider"></div>

        
        <?php
            $configSakramen = [
                'Baptis' => [
                    'title'     => 'Surat Baptisan',
                    'verse'     => '"Dengan demikian kita telah dikuburkan bersama-sama dengan Dia oleh baptisan dalam kematian, supaya sama seperti Kristus telah dibangkitkan dari antara orang mati oleh kemuliaan Bapa, demikian juga kita akan hidup dalam hidup yang baru."',
                    'ref'       => 'Roma 6 : 4',
                    'formula_1' => 'Dalam Nama Allah',
                    'formula_2' => 'BAPA, ANAK, dan ROH KUDUS yaitu :',
                    'formula_3' => 'Tuhan Yesus Kristus',
                    'statement' => 'TELAH DIBAPTISKAN DALAM AIR SESUAI FIRMAN TUHAN :',
                    'pelayan_label' => 'Baptisan dilakukan oleh',
                ],
                'Sidi' => [
                    'title'     => 'Surat Peneguhan Sidi',
                    'verse'     => '"Hendaklah engkau setia sampai mati, dan Aku akan mengaruniakan kepadamu mahkota kehidupan. Siapa bertelinga, hendaklah ia mendengarkan apa yang dikatakan Roh kepada jemaat-jemaat."',
                    'ref'       => 'Wahyu 2 : 10b',
                    'formula_1' => 'Dalam Nama Allah',
                    'formula_2' => 'BAPA, ANAK, dan ROH KUDUS yaitu :',
                    'formula_3' => 'Tuhan Yesus Kristus',
                    'statement' => 'TELAH MENGAKU IMAN DAN DITEGUHKAN MENJADI ANGGOTA SIDI GEREJA :',
                    'pelayan_label' => 'Peneguhan Sidi dilakukan oleh',
                ],
                'Pernikahan' => [
                    'title'     => 'Surat Pemberkatan Nikah',
                    'verse'     => '"Demikianlah mereka bukan lagi dua, melainkan satu. Karena itu, apa yang telah dipersatukan Allah, tidak boleh diceraikan manusia."',
                    'ref'       => 'Matius 19 : 6',
                    'formula_1' => 'Dalam Nama Allah',
                    'formula_2' => 'BAPA, ANAK, dan ROH KUDUS yaitu :',
                    'formula_3' => 'Tuhan Yesus Kristus',
                    'statement' => 'TELAH DITEGUHKAN DAN DIBERKATI DALAM PERKAWINAN KUDUS :',
                    'pelayan_label' => 'Pemberkatan Nikah oleh',
                ],
                'Pemakaman' => [
                    'title'     => 'Surat Pelayanan Pemakaman',
                    'verse'     => '"Yesus berkata: Akulah kebangkitan dan hidup; barangsiapa percaya kepada-Ku, ia akan hidup walaupun ia sudah mati, dan setiap orang yang hidup dan yang percaya kepada-Ku, tidak akan mati selama-lamanya."',
                    'ref'       => 'Yohanes 11 : 25-26',
                    'formula_1' => 'Dalam Kasih dan Pengharapan Iman Kristiani',
                    'formula_2' => 'KEPADA ALLAH BAPA, ANAK, DAN ROH KUDUS :',
                    'formula_3' => 'Tuhan Yesus Kristus Kebangkitan & Hidup',
                    'statement' => 'TELAH DILAYANI DALAM IBADAH PENGUBURAN & PENGHIBURAN KRISTIANI :',
                    'pelayan_label' => 'Ibadah Pemakaman oleh',
                ],
            ];

            $cfg = $configSakramen[$pengajuan->jenis_sakramen] ?? [
                'title'     => 'Surat ' . $pengajuan->jenis_sakramen,
                'verse'     => '"Segala perkara dapat kutanggung di dalam Dia yang memberi kekuatan kepadaku."',
                'ref'       => 'Filipi 4 : 13',
                'formula_1' => 'Dalam Nama Allah',
                'formula_2' => 'BAPA, ANAK, dan ROH KUDUS yaitu :',
                'formula_3' => 'Tuhan Yesus Kristus',
                'statement' => 'TELAH DILAYANI DALAM SAKRAMEN ' . strtoupper($pengajuan->jenis_sakramen) . ' :',
                'pelayan_label' => 'Pelayanan Sakramen oleh',
            ];

            // Tentukan tanggal pelaksanaan
            $tglObj = $pengajuan->tanggal_pelaksanaan
                ? \Carbon\Carbon::parse($pengajuan->tanggal_pelaksanaan)
                : \Carbon\Carbon::parse($pengajuan->tanggal_pengajuan);

            $namaHari = $tglObj->translatedFormat('l');
            $tglBulanTahun = strtoupper($tglObj->translatedFormat('d F Y'));
        ?>

        
        <div class="doc-title-box">
            <div class="doc-title"><?php echo e($cfg['title']); ?></div>
        </div>

        
        <div class="verse-box">
            <div class="verse-text"><?php echo e($cfg['verse']); ?></div>
            <div class="verse-ref"><?php echo e($cfg['ref']); ?></div>
        </div>

        
        <table class="meta-table">
            <tr>
                <td class="meta-label">No.</td>
                <td class="meta-sep">:</td>
                <td class="meta-val">
                    <?php echo e($pengajuan->nomor_sertifikat ?? ('03 / SB / GKI-BTL / ' . date('Y'))); ?>

                </td>
            </tr>
            <tr>
                <td class="meta-label">Jemaat</td>
                <td class="meta-sep">:</td>
                <td class="meta-val">
                    GKI BETLEHEM DOK II JAYAPURA &nbsp;(Sektor: <?php echo e(strtoupper($pengajuan->jemaat->sektor?->nama_wilayah ?? 'GALILEA')); ?>)
                </td>
            </tr>
        </table>

        
        <div class="formula-section">
            <div class="formula-top"><?php echo e($cfg['formula_1']); ?></div>
            <div class="formula-mid"><?php echo e($cfg['formula_2']); ?></div>
            <div class="formula-bottom"><?php echo e($cfg['formula_3']); ?></div>
        </div>

        
        <table class="schedule-table">
            <tr>
                <td style="width: 14%; font-style: italic; color: #334155;">Pada hari :</td>
                <td style="width: 26%; font-weight: bold; font-size: 11pt; color: #0f172a;"><?php echo e($namaHari); ?></td>
                <td style="width: 12%; font-style: italic; color: #334155; text-align: right; padding-right: 8px;">Tanggal :</td>
                <td style="width: 48%; font-weight: bold; font-size: 11pt; color: #0f172a;"><?php echo e($tglBulanTahun); ?></td>
            </tr>
            <tr>
                <td style="font-style: italic; color: #334155;">Di :</td>
                <td colspan="3" style="font-weight: bold; font-size: 10.5pt; color: #0f172a; text-transform: uppercase;">
                    <?php echo e($pengajuan->tempat ?? 'GKI Betlehem Dok II Jayapura'); ?>

                </td>
            </tr>
        </table>

        
        <div class="statement-box">
            <?php echo e($cfg['statement']); ?>

        </div>

        
        <div class="recipient-box">
            <span class="recipient-flank-line"></span>
            <span class="recipient-name"><?php echo e($pengajuan->jemaat->nama); ?></span>
            <span class="recipient-flank-line"></span>
        </div>

        
        <table class="biodata-table">
            <tr>
                <td class="biodata-lbl">Tempat/Tgl. Lahir</td>
                <td class="biodata-sep">:</td>
                <td class="biodata-val">
                    <?php echo e(strtoupper($pengajuan->jemaat->tempat_lahir ?? 'JAYAPURA')); ?>,
                    <?php echo e($pengajuan->jemaat->tanggal_lahir ? strtoupper(\Carbon\Carbon::parse($pengajuan->jemaat->tanggal_lahir)->translatedFormat('d F Y')) : '-'); ?>

                </td>
            </tr>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pengajuan->jenis_sakramen === 'Pernikahan' && $pengajuan->detailPernikahan): ?>
                <tr>
                    <td class="biodata-lbl">Nama Pasangan</td>
                    <td class="biodata-sep">:</td>
                    <td class="biodata-val"><?php echo e(strtoupper($pengajuan->detailPernikahan->nama_pasangan)); ?></td>
                </tr>
            <?php elseif($pengajuan->jenis_sakramen === 'Pemakaman' && $pengajuan->detailPemakaman): ?>
                <tr>
                    <td class="biodata-lbl">Nama Almarhum/ah</td>
                    <td class="biodata-sep">:</td>
                    <td class="biodata-val"><?php echo e(strtoupper($pengajuan->detailPemakaman->nama_almarhum)); ?></td>
                </tr>
                <tr>
                    <td class="biodata-lbl">Tempat Pemakaman</td>
                    <td class="biodata-sep">:</td>
                    <td class="biodata-val"><?php echo e(strtoupper($pengajuan->detailPemakaman->tempat_pemakaman ?? 'TPU JAYAPURA')); ?></td>
                </tr>
            <?php else: ?>
                <tr>
                    <td class="biodata-lbl">Jenis Kelamin</td>
                    <td class="biodata-sep">:</td>
                    <td class="biodata-val"><?php echo e(strtoupper($pengajuan->jemaat->jenis_kelamin ?? '-')); ?></td>
                </tr>
                <tr>
                    <td class="biodata-lbl">Wilayah / Sektor</td>
                    <td class="biodata-sep">:</td>
                    <td class="biodata-val"><?php echo e(strtoupper($pengajuan->jemaat->sektor?->nama_wilayah ?? 'GKI BETLEHEM DOK II')); ?></td>
                </tr>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <tr>
                <td class="biodata-lbl"><?php echo e($cfg['pelayan_label']); ?></td>
                <td class="biodata-sep">:</td>
                <td class="biodata-val">Pdt. S. TARIGAN, S.Th</td>
            </tr>
        </table>

        
        <?php
            $tglSurat = $tglObj->translatedFormat('d F Y');
        ?>

        <table class="sig-container">
            <tr>
                <td class="sig-left">
                    <div class="sig-date">&nbsp;</div>
                    <div class="sig-church">Pelayan Firman &amp; Sakramen</div>
                    <div class="sig-space"></div>
                    <div class="sig-line-name">Pdt. S. TARIGAN, S.Th</div>
                    <div class="sig-role">Pendeta Jemaat</div>
                </td>
                <td class="sig-right">
                    <div class="sig-date">Jayapura, <?php echo e($tglSurat); ?></div>
                    <div class="sig-church">
                        Gereja Kristen Injili Di Tanah Papua<br>
                        Jemaat Betlehem Dok II Jayapura
                    </div>
                    <div class="sig-space"></div>
                    <div class="sig-line-name"><?php echo e($pengajuan->verifikator?->nama ?? 'Sekretaris Majelis'); ?></div>
                    <div class="sig-role">Sekretaris Jemaat</div>
                </td>
            </tr>
        </table>

    </div>
</div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/admin/sakramen/sertifikat-pdf.blade.php ENDPATH**/ ?>