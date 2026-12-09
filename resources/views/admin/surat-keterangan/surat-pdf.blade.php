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
        @if(file_exists($logoPath))
            <img src="{{ $logoPath }}" alt="Logo GKI">
        @endif
        <h2>GEREJA KRISTEN INDONESIA BETLEHEM</h2>
        <p>DOK II Jayapura — Klasis Jayapura</p>
    </div>

    <div class="content">
        <div class="nomor-surat">
            <p>Nomor: {{ $surat->nomor_surat ?? '......../........./........' }}</p>
        </div>

        <div class="judul-surat">SURAT {{ strtoupper($surat->jenis_surat) }}</div>

        <div class="isi">
            <p>Yang bertanda tangan di bawah ini, Majelis Jemaat GKI Betlehem DOK II Jayapura, menerangkan bahwa:</p>

            <table class="data-table">
                <tr><td>Nama Lengkap</td><td>: {{ $surat->jemaat->nama }}</td></tr>
                <tr><td>NIK</td><td>: {{ $surat->jemaat->nik ?? '-' }}</td></tr>
                <tr><td>Jenis Kelamin</td><td>: {{ $surat->jemaat->jenis_kelamin }}</td></tr>
                <tr><td>Alamat</td><td>: {{ $surat->jemaat->alamat ?? '-' }}</td></tr>
                <tr><td>Sektor / Wilayah</td><td>: {{ $surat->jemaat->sektor?->nama_wilayah ?? '-' }}</td></tr>
                <tr><td>Status Baptis</td><td>: {{ $surat->jemaat->status_baptis ? 'Sudah Dibaptis' : 'Belum Dibaptis' }}</td></tr>
                <tr><td>Status Sidi</td><td>: {{ $surat->jemaat->status_sidi ? 'Sudah Sidi' : 'Belum Sidi' }}</td></tr>
            </table>

            @if($surat->jenis_surat === 'Atestasi Keluar')
                <p>Adalah benar anggota jemaat GKI Betlehem DOK II Jayapura yang dengan ini dinyatakan pindah ke <strong>{{ $surat->tujuan_gereja }}</strong>. Surat atestasi ini diterbitkan agar yang bersangkutan dapat diterima sebagai anggota jemaat di gereja tujuan.</p>
            @elseif($surat->jenis_surat === 'Atestasi Masuk')
                <p>Adalah benar telah diterima sebagai anggota jemaat GKI Betlehem DOK II Jayapura, yang sebelumnya berasal dari <strong>{{ $surat->asal_gereja }}</strong>.</p>
            @elseif($surat->jenis_surat === 'Keterangan Aktif')
                <p>Adalah benar merupakan anggota jemaat aktif GKI Betlehem DOK II Jayapura. Surat keterangan ini diterbitkan untuk keperluan administrasi yang bersangkutan.</p>
            @elseif($surat->jenis_surat === 'Keterangan Belum Menikah')
                <p>Adalah benar anggota jemaat aktif GKI Betlehem DOK II Jayapura dan sepanjang catatan administrasi Majelis Jemaat hingga surat ini diterbitkan, yang bersangkutan berstatus <strong>Belum Pernah Menikah</strong>. Surat keterangan ini diterbitkan sebagai syarat administrasi pemberkatan pernikahan / catatan sipil.</p>
            @elseif($surat->jenis_surat === 'Keterangan Baptis / Sidi')
                <p>Adalah benar anggota jemaat GKI Betlehem DOK II Jayapura yang telah menerima pelayanan sakramen <strong>{{ $surat->jemaat->status_baptis ? 'Baptis Kudus' : '-' }}</strong> dan pengakuan percaya <strong>{{ $surat->jemaat->status_sidi ? 'Sidi' : 'Belum Sidi' }}</strong> sesuai buku induk register jemaat.</p>
            @elseif($surat->jenis_surat === 'Keterangan Aktif Pelayanan')
                <p>Adalah benar merupakan anggota jemaat GKI Betlehem DOK II Jayapura yang aktif melayani dalam kegiatan pelayanan gerejawi (Komisi / Kategorial / Majelis Jemaat).</p>
            @else
                <p>Adalah benar merupakan anggota jemaat GKI Betlehem DOK II Jayapura.</p>
            @endif

            @if($surat->keterangan)
                <p><strong>Keperluan / Keterangan:</strong> {{ $surat->keterangan }}</p>
            @endif

            <p>Demikian surat keterangan ini dibuat untuk dapat dipergunakan sebagaimana mestinya.</p>
        </div>

        <div class="ttd">
            <p>Jayapura, {{ $surat->tanggal_terbit ? \Carbon\Carbon::parse($surat->tanggal_terbit)->translatedFormat('d F Y') : now()->translatedFormat('d F Y') }}</p>
            <p>Majelis Jemaat GKI Betlehem</p>
            <div class="nama">{{ $surat->user->nama ?? 'Sekretariat' }}</div>
            <p>Sekretaris</p>
        </div>
    </div>
</body>
</html>