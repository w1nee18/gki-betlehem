@extends('layouts.admin')
@section('title', 'Kelola Pengajuan Sakramen')
@section('content')

<style>
    .adm-sakramen-wrap { max-width: 1280px; margin: 0 auto; }
    .adm-sakramen-hero {
        background: linear-gradient(135deg, #6F4E2E 0%, #8C643E 60%, #A67B52 100%);
        border-radius: 16px;
        padding: 22px 26px;
        color: #ffffff;
        margin-bottom: 22px;
        box-shadow: 0 10px 24px -8px rgba(140, 100, 62, 0.32);
    }
    .adm-sakramen-hero h2 { margin: 0 0 4px 0; font-size: 1.38rem; font-weight: 700; color: #fff; }
    .adm-sakramen-hero p { margin: 0; font-size: 0.88rem; color: rgba(255,255,255,0.88); }

    .adm-stat-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 20px;
    }
    .adm-stat-card {
        background: #ffffff;
        border: 1px solid #eadfd3;
        border-radius: 14px;
        padding: 18px 20px;
        box-shadow: 0 3px 10px rgba(30, 41, 59, 0.04);
    }
    .adm-filter-bar {
        background: #ffffff;
        border: 1px solid #eadfd3;
        border-radius: 14px;
        padding: 16px 20px;
        margin-bottom: 20px;
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: center;
        justify-content: space-between;
    }
    .adm-filter-inputs { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; }
    .adm-table-card {
        background: #ffffff;
        border: 1px solid #eadfd3;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 4px 14px rgba(30, 41, 59, 0.04);
    }
    .adm-table { width: 100%; border-collapse: collapse; }
    .adm-table th {
        background: #faf7f4;
        color: #64748b;
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 12px 14px;
        border-bottom: 1px solid #efe6dc;
        text-align: left;
        white-space: nowrap;
    }
    .adm-table td {
        padding: 13px 14px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.86rem;
        color: #334155;
        vertical-align: middle;
    }
    .adm-table tbody tr:hover { background: #fcfaf8; }

    .adm-btn-aksi {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 0.79rem;
        font-weight: 600;
        white-space: nowrap;
        border: 1px solid #8C643E;
        background: #8C643E;
        color: #ffffff;
        cursor: pointer;
        transition: background 0.15s;
    }
    .adm-btn-aksi:hover { background: #735030; color: #fff; }

    .adm-btn-pdf {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 6px 10px;
        border-radius: 8px;
        font-size: 0.78rem;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        border: 1px solid #059669;
        background: #ecfdf5;
        color: #065f46;
    }

    .mdl-sec-title {
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #8C643E;
        margin: 0 0 10px 0;
        padding-bottom: 6px;
        border-bottom: 1px solid #efe6dc;
    }
    .mdl-kv-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px 16px;
        background: #faf7f4;
        border: 1px solid #efe6dc;
        border-radius: 10px;
        padding: 12px 14px;
        margin-bottom: 16px;
    }
    .mdl-kv-item label {
        display: block;
        font-size: 0.72rem;
        color: #64748b;
        margin-bottom: 2px;
    }
    .mdl-kv-item span {
        font-size: 0.85rem;
        font-weight: 600;
        color: #1e293b;
    }
    .mdl-doc-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-bottom: 16px;
    }
    .mdl-doc-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding: 9px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #ffffff;
        font-size: 0.83rem;
    }
    .adm-mobile-list { display: none; }

    @media (max-width: 768px) {
        .adm-stat-grid { grid-template-columns: 1fr; gap: 12px; }
        .adm-desktop-table { display: none; }
        .adm-mobile-list { display: flex; flex-direction: column; gap: 12px; }
        .adm-mobile-card {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px;
            background: #fcfaf8;
        }
        .mdl-kv-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="adm-sakramen-wrap">
    <div class="adm-sakramen-hero" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
        <div>
            <h2>Verifikasi Pengajuan Sakramen &amp; Dokumen Jemaat</h2>
            <p>Tinjau dokumen persyaratan sakramen yang diunggah jemaat, berikan persetujuan, dan terbitkan sertifikat resmi dalam satu tampilan modal.</p>
        </div>
        <a href="{{ route('admin.rekomendasi.index') }}" style="display: inline-flex; align-items: center; gap: 8px; background: #ffffff; color: #6F4E2E; font-weight: 700; font-size: 0.85rem; padding: 10px 16px; border-radius: 10px; text-decoration: none; box-shadow: 0 4px 12px rgba(0,0,0,0.12);">
            <i class="fas fa-hand-holding-heart"></i> Lihat Rekomendasi Baptis &amp; Sidi
        </a>
    </div>

    @if(session('success'))
        <div style="margin-bottom: 18px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 12px 16px; border-radius: 10px; font-size: 0.88rem;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="margin-bottom: 18px; background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; padding: 12px 16px; border-radius: 10px; font-size: 0.86rem;">
            <strong>Gagal memproses verifikasi:</strong>
            <ul style="margin: 6px 0 0 18px;">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Ringkasan Status --}}
    <div class="adm-stat-grid">
        <div class="adm-stat-card" style="border-left: 4px solid #f59e0b;">
            <div style="font-size: 0.78rem; font-weight: 600; color: #64748b; text-transform: uppercase;">Menunggu Persetujuan</div>
            <div style="font-size: 1.65rem; font-weight: 800; color: #d97706; margin-top: 4px;">{{ $totalMenunggu }}</div>
        </div>
        <div class="adm-stat-card" style="border-left: 4px solid #10b981;">
            <div style="font-size: 0.78rem; font-weight: 600; color: #64748b; text-transform: uppercase;">Disetujui / Selesai</div>
            <div style="font-size: 1.65rem; font-weight: 800; color: #059669; margin-top: 4px;">{{ $totalDisetujui }}</div>
        </div>
        <div class="adm-stat-card" style="border-left: 4px solid #ef4444;">
            <div style="font-size: 0.78rem; font-weight: 600; color: #64748b; text-transform: uppercase;">Ditolak</div>
            <div style="font-size: 1.65rem; font-weight: 800; color: #dc2626; margin-top: 4px;">{{ $totalDitolak }}</div>
        </div>
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('admin.pengajuan-sakramen.index') }}" class="adm-filter-bar">
        <div class="adm-filter-inputs">
            <select name="jenis_sakramen" class="form-control" style="height: 38px; font-size: 0.85rem; min-width: 190px;" onchange="this.form.submit()">
                <option value="">Semua Jenis Pelayanan</option>
                <option value="Baptis" {{ $jenisSakramen == 'Baptis' ? 'selected' : '' }}>1. Baptisan Kudus</option>
                <option value="Sidi" {{ $jenisSakramen == 'Sidi' ? 'selected' : '' }}>2. Peneguhan Sidi</option>
                <option value="Pernikahan" {{ $jenisSakramen == 'Pernikahan' ? 'selected' : '' }}>3. Pemberkatan Pernikahan</option>
                <option value="Pemakaman" {{ $jenisSakramen == 'Pemakaman' ? 'selected' : '' }}>4. Pelayanan Kedukaan</option>
            </select>

            <select name="status" class="form-control" style="height: 38px; font-size: 0.85rem; min-width: 190px;" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="Menunggu Verifikasi" {{ $status == 'Menunggu Verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="Disetujui" {{ $status == 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
                <option value="Ditolak" {{ $status == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>

            @if($jenisSakramen || $status)
                <a href="{{ route('admin.pengajuan-sakramen.index') }}" style="font-size: 0.83rem; color: #8C643E; font-weight: 600; text-decoration: none; padding: 6px 10px;">
                    Reset Filter
                </a>
            @endif
        </div>
        <div style="font-size: 0.82rem; color: #64748b;">
            Menampilkan <strong>{{ $pengajuanList->count() }}</strong> dari <strong>{{ $pengajuanList->total() }}</strong> data
        </div>
    </form>

    {{-- Tabel & Mobile List --}}
    <div class="adm-table-card">
        <div class="adm-desktop-table" style="overflow-x: auto;">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th style="width: 48px; text-align: center;">No</th>
                        <th>Pemohon &amp; Sektor</th>
                        <th>Jenis Pelayanan</th>
                        <th>Dokumen Jemaat</th>
                        <th>Tgl Pengajuan</th>
                        <th style="text-align: center;">Status</th>
                        <th style="text-align: center; width: 210px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengajuanList as $i => $item)
                        @php
                            $dokList = is_array($item->dokumen_lampiran) ? $item->dokumen_lampiran : [];
                            $jumlahDok = count($dokList);
                            $badgeClass = match($item->status) {
                                'Disetujui' => 'green',
                                'Ditolak'   => 'red',
                                default     => 'yellow',
                            };
                            $modalPayload = [
                                'id'                  => $item->id,
                                'action_url'          => route('admin.pengajuan-sakramen.verifikasi', $item),
                                'nama'                => $item->jemaat->nama ?? '-',
                                'nik'                 => $item->jemaat->nik ?? '-',
                                'sektor'              => $item->jemaat->sektor?->nama_wilayah ?? '-',
                                'no_hp'               => $item->jemaat->no_tlp ?? ($item->jemaat->user?->no_hp ?? '-'),
                                'jenis_sakramen'      => $item->jenis_sakramen,
                                'tanggal_pengajuan'   => $item->tanggal_pengajuan ? \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y') : '-',
                                'tanggal_pelaksanaan' => $item->tanggal_pelaksanaan ? \Carbon\Carbon::parse($item->tanggal_pelaksanaan)->format('Y-m-d') : '',
                                'tempat'              => $item->tempat ?? 'GKI Betlehem DOK II Jayapura',
                                'nomor_sertifikat'    => $item->nomor_sertifikat ?? '',
                                'status'              => $item->status,
                                'catatan_verifikasi'  => $item->catatan_verifikasi ?? '',
                                'detail_data'         => is_array($item->detail_data) ? $item->detail_data : [],
                                'dokumen'             => collect($dokList)->map(fn($d) => [
                                    'label' => $d['label'] ?? 'Dokumen Lampiran',
                                    'url'   => !empty($d['path']) ? asset('storage/' . $d['path']) : null,
                                ])->values()->all(),
                                'berkas_resmi_url'    => $item->berkas_resmi ? route('admin.pengajuan-sakramen.download', $item) : null,
                            ];
                        @endphp
                        <tr>
                            <td style="text-align: center; font-weight: 600; color: #64748b;">{{ $pengajuanList->firstItem() + $i }}</td>
                            <td>
                                <div style="font-weight: 700; color: #1e293b;">{{ $item->jemaat->nama ?? '-' }}</div>
                                <div style="font-size: 0.78rem; color: #64748b;">Sektor: {{ $item->jemaat->sektor?->nama_wilayah ?? '-' }}</div>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: #1e293b;">{{ $item->jenis_sakramen }}</div>
                                @if($item->nomor_sertifikat)
                                    <div style="font-size: 0.74rem; color: #8C643E; font-family: monospace;">{{ $item->nomor_sertifikat }}</div>
                                @endif
                            </td>
                            <td>
                                <span style="display: inline-block; padding: 3px 9px; border-radius: 999px; font-size: 0.75rem; font-weight: 600; background: #f1f5f9; color: #334155;">
                                    {{ $jumlahDok }} Dokumen
                                </span>
                            </td>
                            <td style="white-space: nowrap; color: #475569;">
                                {{ $item->tanggal_pengajuan ? \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y') : '-' }}
                            </td>
                            <td style="text-align: center;">
                                <span class="badge {{ $badgeClass }}">{{ $item->status }}</span>
                            </td>
                            <td style="text-align: center;">
                                <div style="display: inline-flex; gap: 6px; align-items: center;">
                                    <button type="button" class="adm-btn-aksi" onclick='openSakramenModal(@json($modalPayload))'>
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    @if($item->berkas_resmi)
                                        <a href="{{ route('admin.pengajuan-sakramen.download', $item) }}" class="adm-btn-pdf" title="Unduh Sertifikat">
                                            PDF
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 38px; color: #94a3b8;">
                                Tidak ada pengajuan sakramen yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Tampilan HP --}}
        <div class="adm-mobile-list">
            @forelse($pengajuanList as $item)
                @php
                    $dokList = is_array($item->dokumen_lampiran) ? $item->dokumen_lampiran : [];
                    $badgeClass = match($item->status) {
                        'Disetujui' => 'green',
                        'Ditolak'   => 'red',
                        default     => 'yellow',
                    };
                    $modalPayload = [
                        'id'                  => $item->id,
                        'action_url'          => route('admin.pengajuan-sakramen.verifikasi', $item),
                        'nama'                => $item->jemaat->nama ?? '-',
                        'nik'                 => $item->jemaat->nik ?? '-',
                        'sektor'              => $item->jemaat->sektor?->nama_wilayah ?? '-',
                        'no_hp'               => $item->jemaat->no_tlp ?? ($item->jemaat->user?->no_hp ?? '-'),
                        'jenis_sakramen'      => $item->jenis_sakramen,
                        'tanggal_pengajuan'   => $item->tanggal_pengajuan ? \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y') : '-',
                        'tanggal_pelaksanaan' => $item->tanggal_pelaksanaan ? \Carbon\Carbon::parse($item->tanggal_pelaksanaan)->format('Y-m-d') : '',
                        'tempat'              => $item->tempat ?? 'GKI Betlehem DOK II Jayapura',
                        'nomor_sertifikat'    => $item->nomor_sertifikat ?? '',
                        'status'              => $item->status,
                        'catatan_verifikasi'  => $item->catatan_verifikasi ?? '',
                        'detail_data'         => is_array($item->detail_data) ? $item->detail_data : [],
                        'dokumen'             => collect($dokList)->map(fn($d) => [
                            'label' => $d['label'] ?? 'Dokumen Lampiran',
                            'url'   => !empty($d['path']) ? asset('storage/' . $d['path']) : null,
                        ])->values()->all(),
                        'berkas_resmi_url'    => $item->berkas_resmi ? route('admin.pengajuan-sakramen.download', $item) : null,
                    ];
                @endphp
                <div class="adm-mobile-card">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; margin-bottom: 8px;">
                        <div>
                            <div style="font-weight: 700; color: #1e293b;">{{ $item->jemaat->nama ?? '-' }}</div>
                            <div style="font-size: 0.78rem; color: #64748b;">{{ $item->jenis_sakramen }} &bull; {{ count($dokList) }} Dokumen</div>
                        </div>
                        <span class="badge {{ $badgeClass }}">{{ $item->status }}</span>
                    </div>
                    <div style="display: flex; gap: 8px; margin-top: 10px;">
                        <button type="button" class="adm-btn-aksi" style="flex: 1; justify-content: center;" onclick='openSakramenModal(@json($modalPayload))'>
                            Tinjau &amp; Verifikasi
                        </button>
                        @if($item->berkas_resmi)
                            <a href="{{ route('admin.pengajuan-sakramen.download', $item) }}" class="adm-btn-pdf">
                                Sertifikat PDF
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div style="text-align: center; padding: 26px; color: #94a3b8;">Tidak ada data pengajuan.</div>
            @endforelse
        </div>

        @if($pengajuanList->hasPages())
            <div class="pagination-wrapper" style="padding-top: 16px;">{{ $pengajuanList->links() }}</div>
        @endif
    </div>
</div>

{{-- Modal Tinjau Dokumen & Verifikasi Sakramen --}}
<x-modal id="modalVerifikasiSakramen" title="Tinjau Dokumen & Verifikasi Sakramen" icon="fas fa-church" maxWidth="720px">
    <form id="formVerifikasiSakramen" method="POST" action="" enctype="multipart/form-data">
        @csrf
        @method('PATCH')
        <div class="modal-body" style="max-height: 75vh; overflow-y: auto;">
            <h4 class="mdl-sec-title">1. Informasi Pemohon &amp; Pelayanan</h4>
            <div class="mdl-kv-grid">
                <div class="mdl-kv-item"><label>Nama Jemaat</label><span id="mdlSakNama">-</span></div>
                <div class="mdl-kv-item"><label>Sektor / Kontak</label><span id="mdlSakSektor">-</span></div>
                <div class="mdl-kv-item"><label>Jenis Pelayanan</label><span id="mdlSakJenis">-</span></div>
                <div class="mdl-kv-item"><label>Tanggal Pengajuan</label><span id="mdlSakTgl">-</span></div>
            </div>

            <div id="mdlSakDetailWrap" style="display: none; margin-bottom: 16px;">
                <h4 class="mdl-sec-title">2. Rincian Formulir Pengajuan</h4>
                <div id="mdlSakDetailGrid" class="mdl-kv-grid"></div>
            </div>

            <h4 class="mdl-sec-title">3. Dokumen Persyaratan yang Diunggah Jemaat</h4>
            <div id="mdlSakDokList" class="mdl-doc-list"></div>

            <h4 class="mdl-sec-title">4. Keputusan Persetujuan Sekretaris</h4>
            <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-bottom: 12px;">
                <div class="form-group" style="margin: 0;">
                    <label>Status Persetujuan <span class="required">*</span></label>
                    <select name="status" id="mdlSakStatus" class="form-control" required>
                        <option value="Menunggu Verifikasi">Menunggu Verifikasi</option>
                        <option value="Disetujui">Disetujui (Sah)</option>
                        <option value="Ditolak">Ditolak</option>
                    </select>
                </div>
                <div class="form-group" style="margin: 0;">
                    <label>Tanggal Pelaksanaan</label>
                    <input type="date" name="tanggal_pelaksanaan" id="mdlSakTglPelaksanaan" class="form-control">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-bottom: 12px;">
                <div class="form-group" style="margin: 0;">
                    <label>Tempat Pelaksanaan</label>
                    <input type="text" name="tempat" id="mdlSakTempat" class="form-control" placeholder="Contoh: Gedung Gereja GKI Betlehem">
                </div>
                <div class="form-group" style="margin: 0;">
                    <label>Nomor Sertifikat (Otomatis dibuat jika dikosongkan)</label>
                    <input type="text" name="nomor_sertifikat" id="mdlSakNoSertifikat" class="form-control" placeholder="Contoh: 012/SB/GKI-BTL/2026">
                </div>
            </div>

            <div class="form-group" id="mdlSakSuratKematianWrap" style="display: none; margin-bottom: 12px; background: #fffbeb; border: 1px solid #fde68a; padding: 12px; border-radius: 8px;">
                <label style="color: #92400e; font-weight: 700;">Unggah Bukti Surat Keterangan Kematian (RS / Kelurahan)</label>
                <input type="file" name="doc_surat_kematian" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                <small style="display: block; color: #78350f; margin-top: 4px; margin-bottom: 10px; font-size: 0.76rem;">Bukti lampiran pemakaman yang diunggah oleh Sekretaris (PDF/JPG/PNG, Maks. 5 MB).</small>
                <label style="display: flex; align-items: flex-start; gap: 8px; font-size: 0.8rem; color: #78350f; cursor: pointer; margin-bottom: 8px;">
                    <input type="checkbox" name="ubah_status_meninggal" id="mdlSakUbahMeninggal" value="1" checked style="margin-top: 2px;">
                    <span>Ubah status keanggotaan jemaat almarhum/ah menjadi <strong>Meninggal</strong> saat disetujui</span>
                </label>
                <select name="jemaat_almarhum_id" id="mdlSakJemaatAlmarhum" class="form-control" style="font-size: 0.82rem;">
                    <option value="">-- Otomatis cocokkan NIK/Nama atau pilih jemaat --</option>
                    @foreach($jemaatAktifList as $jm)
                        <option value="{{ $jm->id }}" data-nik="{{ $jm->nik }}" data-nama="{{ strtolower($jm->nama) }}">
                            {{ $jm->nama }} (NIK: {{ $jm->nik ?? '-' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 10px 12px; margin-bottom: 12px; font-size: 0.8rem; color: #166534; line-height: 1.45;">
                <i class="fas fa-certificate"></i> <strong>Sertifikat Otomatis:</strong> Saat status diubah menjadi <strong>Disetujui</strong>, sistem akan langsung membuat nomor &amp; file PDF sertifikat resmi secara otomatis (sama seperti Rekomendasi Sakramen).
            </div>

            <div class="form-group" style="margin: 0;">
                <label>Catatan Verifikasi untuk Jemaat</label>
                <textarea name="catatan_verifikasi" id="mdlSakCatatan" class="form-control" rows="2" placeholder="Tuliskan jadwal pembekalan, kekurangan berkas, atau catatan persetujuan..."></textarea>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-admin-secondary" onclick="closeModal('modalVerifikasiSakramen')">Tutup</button>
            <button type="submit" class="btn-admin-primary">Simpan Keputusan Verifikasi</button>
        </div>
    </form>
</x-modal>

@push('scripts')
<script>
    function openSakramenModal(data) {
        document.getElementById('formVerifikasiSakramen').action = data.action_url;
        document.getElementById('mdlSakNama').textContent = data.nama;
        document.getElementById('mdlSakSektor').textContent = data.sektor + ' • ' + data.no_hp;
        document.getElementById('mdlSakJenis').textContent = data.jenis_sakramen;
        const skWrap = document.getElementById('mdlSakSuratKematianWrap');
        if (skWrap) {
            skWrap.style.display = data.jenis_sakramen === 'Pemakaman' ? 'block' : 'none';
            const selAlm = document.getElementById('mdlSakJemaatAlmarhum');
            const chkAlm = document.getElementById('mdlSakUbahMeninggal');
            if (selAlm && data.jenis_sakramen === 'Pemakaman') {
                selAlm.value = '';
                const nikAlm = (data.detail_data && data.detail_data['NIK Almarhum/ah']) ? data.detail_data['NIK Almarhum/ah'] : '';
                const namaAlm = (data.detail_data && data.detail_data['Nama Almarhum/ah']) ? data.detail_data['Nama Almarhum/ah'].toLowerCase() : '';
                for (const opt of selAlm.options) {
                    if ((nikAlm && nikAlm !== '-' && opt.dataset.nik === nikAlm) || (namaAlm && opt.dataset.nama === namaAlm)) {
                        selAlm.value = opt.value;
                        break;
                    }
                }
                if (chkAlm) chkAlm.checked = selAlm.value !== '';
            }
        }
        document.getElementById('mdlSakTgl').textContent = data.tanggal_pengajuan;

        document.getElementById('mdlSakStatus').value = data.status || 'Menunggu Verifikasi';
        document.getElementById('mdlSakTglPelaksanaan').value = data.tanggal_pelaksanaan || '';
        document.getElementById('mdlSakTempat').value = data.tempat || '';
        document.getElementById('mdlSakNoSertifikat').value = data.nomor_sertifikat || '';
        document.getElementById('mdlSakCatatan').value = data.catatan_verifikasi || '';

        // Rincian formulir
        const detailWrap = document.getElementById('mdlSakDetailWrap');
        const detailGrid = document.getElementById('mdlSakDetailGrid');
        detailGrid.innerHTML = '';
        const entries = Object.entries(data.detail_data || {});
        if (entries.length > 0) {
            detailWrap.style.display = 'block';
            entries.forEach(([k, v]) => {
                const div = document.createElement('div');
                div.className = 'mdl-kv-item';
                div.innerHTML = `<label>${k}</label><span>${v || '-'}</span>`;
                detailGrid.appendChild(div);
            });
        } else {
            detailWrap.style.display = 'none';
        }

        // Dokumen lampiran
        const dokContainer = document.getElementById('mdlSakDokList');
        dokContainer.innerHTML = '';
        if (data.dokumen && data.dokumen.length > 0) {
            data.dokumen.forEach((doc) => {
                const row = document.createElement('div');
                row.className = 'mdl-doc-row';
                row.innerHTML = `
                    <span style="font-weight:600; color:#1e293b;"><i class="fas fa-file-alt" style="color:#8C643E; margin-right:6px;"></i>${doc.label}</span>
                    ${doc.url ? `<a href="${doc.url}" target="_blank" class="btn-sm btn-info" style="text-decoration:none; padding:4px 10px; font-size:0.78rem;">Buka Berkas</a>` : '<span style="color:#94a3b8;">File tidak tersedia</span>'}
                `;
                dokContainer.appendChild(row);
            });
        } else {
            dokContainer.innerHTML = '<div style="font-size:0.83rem; color:#64748b; padding:10px; background:#f8fafc; border-radius:8px;">Belum ada dokumen lampiran yang diunggah.</div>';
        }

        openModal('modalVerifikasiSakramen');
    }
</script>
@endpush
@endsection
