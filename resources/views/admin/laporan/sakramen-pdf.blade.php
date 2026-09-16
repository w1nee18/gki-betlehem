<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Sakramen - GKI Betlehem</title>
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
        {{-- KOP SURAT --}}
        <table class="header-table">
            <tr>
                <td class="logo-td">
                    @if(file_exists($logoPath))
                        <img src="{{ $logoPath }}" class="logo-img" alt="Logo">
                    @endif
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

        <div class="report-title">BUKU REKAPITULASI PELAYANAN SAKRAMEN GEREJA</div>
        <div class="report-periode">Periode: {{ $periodeLabel }} @if($jenisSakramen) | Sakramen: {{ $jenisSakramen }} @endif</div>

        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 25px; text-align: center;">No</th>
                    <th style="width: 85px;">Jenis Sakramen</th>
                    <th>Nama Pemohon</th>
                    <th style="width: 100px;">Wilayah Sektor</th>
                    <th style="width: 65px; text-align: center;">Tgl Pengajuan</th>
                    <th style="width: 70px; text-align: center;">Tgl Pelaksanaan</th>
                    <th>Tempat Pelaksanaan</th>
                    <th style="width: 80px; text-align: center;">Status</th>
                    <th>Keterangan Tambahan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sakramen as $i => $item)
                    <tr>
                        <td style="text-align: center;">{{ $i + 1 }}</td>
                        <td style="font-weight: bold; color: #8C643E;">{{ $item->jenis_sakramen }}</td>
                        <td style="font-weight: bold;">{{ $item->jemaat->nama ?? '-' }}</td>
                        <td>{{ $item->jemaat?->sektor?->nama_wilayah ?? '-' }}</td>
                        <td style="text-align: center;">{{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y') }}</td>
                        <td style="text-align: center;">{{ $item->tanggal_pelaksanaan ? \Carbon\Carbon::parse($item->tanggal_pelaksanaan)->format('d/m/Y') : '-' }}</td>
                        <td>{{ $item->tempat ?? 'Gedung Gereja' }}</td>
                        <td style="text-align: center; font-weight: bold;">{{ $item->status }}</td>
                        <td>
                            @if($item->jenis_sakramen === 'Pernikahan' && $item->detailPernikahan)
                                Pasangan: {{ $item->detailPernikahan->nama_pasangan }}
                            @elseif($item->jenis_sakramen === 'Pemakaman' && $item->detailPemakaman)
                                Almarhum/ah: {{ $item->detailPemakaman->nama_almarhum }} (TPU: {{ $item->detailPemakaman->tempat_pemakaman ?? '-' }})
                            @else
                                {{ $item->catatan_verifikasi ?? '-' }}
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align: center; color: #94a3b8; padding: 15px;">Tidak ada data pelayanan sakramen pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- TANDA TANGAN --}}
        <table class="sig-table">
            <tr>
                <td>
                    Mengetahui,<br>
                    <strong>Ketua PHMJ GKI Betlehem</strong>
                    <br><br><br><br>
                    <strong>( .................................................. )</strong>
                </td>
                <td>
                    Jayapura, {{ now()->translatedFormat('d F Y') }}<br>
                    <strong>Sekretaris PHMJ</strong>
                    <br><br><br><br>
                    <strong>{{ Auth::user()->nama ?? '( .................................................. )' }}</strong>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
