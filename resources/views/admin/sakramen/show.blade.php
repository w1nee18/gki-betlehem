@extends('layouts.admin')
@section('title', 'Detail Pengajuan Sakramen')
@section('content')

<div style="margin-bottom: 24px;">
    <div style="margin-bottom: 10px;">
        <a href="{{ route('admin.pengajuan-sakramen.index') }}" style="color: #8C643E; text-decoration: none; font-size: 0.88rem;">
            &larr; Kembali ke Daftar
        </a>
    </div>
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
        <div>
            <h2 class="page-greeting" style="margin-bottom: 4px;">{{ $pengajuanSakramen->jenis_sakramen }}</h2>
            <p style="color: #64748b; font-size: 0.88rem; margin: 0;">
                Diajukan {{ \Carbon\Carbon::parse($pengajuanSakramen->tanggal_pengajuan)->translatedFormat('d F Y') }}
                &mdash; {{ $pengajuanSakramen->jemaat->nama }}
            </p>
        </div>
        <div style="display: flex; align-items: center; gap: 12px;">
            @php
                $statusStyle = match($pengajuanSakramen->status) {
                    'Disetujui'           => 'background:#dcfce7; color:#166534;',
                    'Menunggu Verifikasi' => 'background:#fef9c3; color:#854d0e;',
                    'Ditolak'             => 'background:#fee2e2; color:#991b1b;',
                    default               => 'background:#f1f5f9; color:#64748b;',
                };
            @endphp
            <span style="{{ $statusStyle }} padding: 6px 18px; border-radius: 999px; font-size: 0.82rem; font-weight: 700;">
                {{ $pengajuanSakramen->status }}
            </span>
            @if($pengajuanSakramen->berkas_resmi)
                <a href="{{ route('admin.pengajuan-sakramen.download', $pengajuanSakramen) }}"
                    style="padding: 9px 18px; background: #f8fafc; border: 1px solid #e2e8f0; color: #475569; border-radius: 8px; font-size: 0.88rem; font-weight: 600; text-decoration: none;">
                    Unduh Sertifikat
                </a>
            @endif
            {{-- Tombol Verifikasi --}}
            <button onclick="document.getElementById('modalVerifikasi').style.display='flex'"
                style="padding: 9px 20px; background: #8C643E; color: #fff; border: none; border-radius: 8px; font-size: 0.88rem; font-weight: 600; cursor: pointer;">
                Verifikasi
            </button>
        </div>
    </div>
</div>

{{-- Data Pemohon --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 20px;">
    <div class="admin-card" style="padding: 20px;">
        <div style="font-size: 0.75rem; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid #f1f5f9;">Identitas Pemohon</div>
        <table style="width: 100%; font-size: 0.88rem; border-collapse: collapse;">
            <tr>
                <td style="padding: 6px 0; color: #64748b; width: 40%;">Nama Lengkap</td>
                <td style="padding: 6px 0; font-weight: 600; color: #1e293b;">{{ $pengajuanSakramen->jemaat->nama }}</td>
            </tr>
            <tr>
                <td style="padding: 6px 0; color: #64748b;">Wilayah Sektor</td>
                <td style="padding: 6px 0; color: #334155;">{{ $pengajuanSakramen->jemaat->sektor?->nama_wilayah ?? '-' }}</td>
            </tr>
            <tr>
                <td style="padding: 6px 0; color: #64748b;">NIK</td>
                <td style="padding: 6px 0; font-family: monospace; color: #334155;"><x-masked-nik :nik="$pengajuanSakramen->jemaat->nik ?? null" /></td>
            </tr>
            <tr>
                <td style="padding: 6px 0; color: #64748b;">No. Telepon/WA</td>
                <td style="padding: 6px 0; color: #334155;">{{ $pengajuanSakramen->jemaat->no_tlp ?? '-' }}</td>
            </tr>
            <tr>
                <td style="padding: 6px 0; color: #64748b;">Alamat Domisili</td>
                <td style="padding: 6px 0; color: #334155;">{{ $pengajuanSakramen->jemaat->alamat ?? '-' }}</td>
            </tr>
            <tr>
                <td style="padding: 6px 0; color: #64748b;">Status Baptis / Sidi</td>
                <td style="padding: 6px 0; font-size: 0.85rem;">
                    <span style="color: {{ $pengajuanSakramen->jemaat->status_baptis ? '#059669' : '#94a3b8' }}; font-weight: 600; margin-right: 12px;">
                        Baptis: {{ $pengajuanSakramen->jemaat->status_baptis ? 'Sudah' : 'Belum' }}
                    </span>
                    <span style="color: {{ $pengajuanSakramen->jemaat->status_sidi ? '#059669' : '#94a3b8' }}; font-weight: 600;">
                        Sidi: {{ $pengajuanSakramen->jemaat->status_sidi ? 'Sudah' : 'Belum' }}
                    </span>
                </td>
            </tr>
        </table>
    </div>

    {{-- Detail Sakramen --}}
    <div>
        {{-- Pernikahan --}}
        @if($pengajuanSakramen->jenis_sakramen === 'Pernikahan' && $pengajuanSakramen->detailPernikahan)
            <div class="admin-card" style="padding: 20px; border-left: 3px solid #fed7aa;">
                <div style="font-size: 0.75rem; font-weight: 600; color: #92400e; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid #fef3c7;">Data Pasangan Pernikahan</div>
                <table style="width: 100%; font-size: 0.88rem; border-collapse: collapse;">
                    <tr>
                        <td style="padding: 6px 0; color: #64748b; width: 40%;">Nama Pasangan</td>
                        <td style="padding: 6px 0; font-weight: 600; color: #1e293b;">{{ $pengajuanSakramen->detailPernikahan->nama_pasangan }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 6px 0; color: #64748b;">NIK Pasangan</td>
                        <td style="padding: 6px 0; font-family: monospace;"><x-masked-nik :nik="$pengajuanSakramen->detailPernikahan->nik_pasangan ?? null" /></td>
                    </tr>
                    <tr>
                        <td style="padding: 6px 0; color: #64748b;">Alamat Pasangan</td>
                        <td style="padding: 6px 0;">{{ $pengajuanSakramen->detailPernikahan->alamat_pasangan ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        @endif

        {{-- Pemakaman --}}
        @if($pengajuanSakramen->jenis_sakramen === 'Pemakaman' && $pengajuanSakramen->detailPemakaman)
            <div class="admin-card" style="padding: 20px; border-left: 3px solid #cbd5e1;">
                <div style="font-size: 0.75rem; font-weight: 600; color: #475569; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid #f1f5f9;">Data Almarhum / Almarhumah</div>
                <table style="width: 100%; font-size: 0.88rem; border-collapse: collapse;">
                    <tr>
                        <td style="padding: 6px 0; color: #64748b; width: 40%;">Nama Almarhum/ah</td>
                        <td style="padding: 6px 0; font-weight: 600; color: #1e293b;">{{ $pengajuanSakramen->detailPemakaman->nama_almarhum }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 6px 0; color: #64748b;">Tanggal Wafat</td>
                        <td style="padding: 6px 0;">{{ \Carbon\Carbon::parse($pengajuanSakramen->detailPemakaman->tanggal_wafat)->translatedFormat('d F Y') }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 6px 0; color: #64748b;">Lokasi Pemakaman</td>
                        <td style="padding: 6px 0;">{{ $pengajuanSakramen->detailPemakaman->tempat_pemakaman ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        @endif

        {{-- Info umum untuk Baptis / Sidi --}}
        @if(in_array($pengajuanSakramen->jenis_sakramen, ['Baptis', 'Sidi']) && !$pengajuanSakramen->detailPernikahan && !$pengajuanSakramen->detailPemakaman)
            <div class="admin-card" style="padding: 20px; border-left: 3px solid #8C643E;">
                <div style="font-size: 0.75rem; font-weight: 600; color: #8C643E; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid #f8f3ee;">Rencana Pelaksanaan</div>
                <table style="width: 100%; font-size: 0.88rem; border-collapse: collapse;">
                    <tr>
                        <td style="padding: 6px 0; color: #64748b; width: 40%;">Tanggal Diusulkan</td>
                        <td style="padding: 6px 0; color: #334155;">
                            {{ $pengajuanSakramen->tanggal_pelaksanaan ? \Carbon\Carbon::parse($pengajuanSakramen->tanggal_pelaksanaan)->translatedFormat('d F Y') : 'Menunggu konfirmasi' }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 6px 0; color: #64748b;">Tempat Diusulkan</td>
                        <td style="padding: 6px 0; color: #334155;">{{ $pengajuanSakramen->tempat ?? 'Menunggu konfirmasi' }}</td>
                    </tr>
                </table>
            </div>
        @endif

        {{-- Hasil Verifikasi (jika sudah diproses) --}}
        @if($pengajuanSakramen->status !== 'Menunggu Verifikasi')
            <div class="admin-card" style="margin-top: 20px; padding: 20px; border-left: 3px solid #10b981;">
                <div style="font-size: 0.75rem; font-weight: 600; color: #065f46; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 12px; padding-bottom: 10px; border-bottom: 1px solid #f0fdf4;">Hasil Verifikasi</div>
                <div style="font-size: 0.88rem; color: #475569; line-height: 1.7;">
                    <div><span style="color: #94a3b8;">Verifikator:</span> <strong>{{ $pengajuanSakramen->verifikator->nama ?? 'Sekretariat' }}</strong></div>
                    <div><span style="color: #94a3b8;">Waktu Keputusan:</span> {{ $pengajuanSakramen->updated_at->translatedFormat('d F Y, H:i') }} WIT</div>
                    @if($pengajuanSakramen->catatan_verifikasi)
                        <div style="margin-top: 10px; background: #f8fafc; padding: 10px 14px; border-radius: 6px; border-left: 3px solid #e2e8f0; font-size: 0.85rem;">
                            <span style="color: #94a3b8; display: block; margin-bottom: 4px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">Catatan</span>
                            {{ $pengajuanSakramen->catatan_verifikasi }}
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>


{{-- ===== MODAL VERIFIKASI ===== --}}
<div id="modalVerifikasi"
    style="display: none; position: fixed; inset: 0; z-index: 1000; align-items: center; justify-content: center; background: rgba(15,23,42,0.45);"
    onclick="if(event.target===this) this.style.display='none'">

    <div style="background: #fff; border-radius: 12px; width: 100%; max-width: 480px; margin: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.18); overflow: hidden;">

        {{-- Modal Header --}}
        <div style="padding: 20px 24px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <div style="font-weight: 700; font-size: 1rem; color: #1e293b;">Keputusan Verifikasi</div>
                <div style="font-size: 0.8rem; color: #94a3b8; margin-top: 2px;">{{ $pengajuanSakramen->jenis_sakramen }} &mdash; {{ $pengajuanSakramen->jemaat->nama }}</div>
            </div>
            <button onclick="document.getElementById('modalVerifikasi').style.display='none'"
                style="background: none; border: none; color: #94a3b8; cursor: pointer; font-size: 1.2rem; line-height: 1; padding: 4px 8px;">&times;</button>
        </div>

        {{-- Modal Body --}}
        <form action="{{ route('admin.pengajuan-sakramen.verifikasi', $pengajuanSakramen) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <div style="padding: 24px;">

                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #475569; margin-bottom: 6px;">
                        Tindakan <span style="color: #dc2626;">*</span>
                    </label>
                    <select name="status" class="form-control" required>
                        <option value="Disetujui" {{ old('status', $pengajuanSakramen->status) == 'Disetujui' ? 'selected' : '' }}>Setujui Pengajuan</option>
                        <option value="Ditolak"   {{ old('status', $pengajuanSakramen->status) == 'Ditolak'   ? 'selected' : '' }}>Tolak Pengajuan</option>
                    </select>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 14px; margin-bottom: 16px;">
                    <div>
                        <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #475569; margin-bottom: 6px;">Tanggal Pelaksanaan</label>
                        <input type="date" name="tanggal_pelaksanaan" class="form-control"
                            value="{{ old('tanggal_pelaksanaan', $pengajuanSakramen->tanggal_pelaksanaan ? \Carbon\Carbon::parse($pengajuanSakramen->tanggal_pelaksanaan)->format('Y-m-d') : '') }}">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #475569; margin-bottom: 6px;">Tempat Pelaksanaan</label>
                        <input type="text" name="tempat" class="form-control"
                            placeholder="Nama tempat..."
                            value="{{ old('tempat', $pengajuanSakramen->tempat) }}">
                    </div>
                </div>

                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #475569; margin-bottom: 6px;">
                        Nomor Sertifikat
                    </label>
                    <input type="text" name="nomor_sertifikat" class="form-control"
                        placeholder="Contoh: GKI-BTL/BAP/2026/001"
                        value="{{ old('nomor_sertifikat', $pengajuanSakramen->nomor_sertifikat) }}">
                    <div style="font-size: 0.75rem; color: #94a3b8; margin-top: 4px;">Isi nomor sertifikat untuk otomatis generate PDF, atau unggah scan berkas resmi di bawah.</div>
                </div>

                @if($pengajuanSakramen->jenis_sakramen === 'Pemakaman')
                <div style="margin-bottom: 16px; background: #fffbeb; border: 1px solid #fde68a; padding: 12px; border-radius: 8px;">
                    <label style="display: block; font-size: 0.82rem; font-weight: 700; color: #92400e; margin-bottom: 6px;">Upload Bukti Surat Keterangan Kematian (RS / Kelurahan)</label>
                    <input type="file" name="doc_surat_kematian" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    <div style="font-size: 0.75rem; color: #78350f; margin-top: 4px; margin-bottom: 10px;">Diunggah oleh Sekretaris sebagai bukti pengajuan pemakaman (PDF/JPG/PNG, Maks. 5 MB).</div>
                    @php
                        $nikAlm = $pengajuanSakramen->detail_data['NIK Almarhum/ah'] ?? null;
                        $namaAlm = $pengajuanSakramen->detailPemakaman->nama_almarhum ?? null;
                        $matchedJemaat = ($nikAlm && $nikAlm !== '-')
                            ? $jemaatAktifList->firstWhere('nik', $nikAlm)
                            : ($namaAlm ? $jemaatAktifList->firstWhere('nama', $namaAlm) : null);
                    @endphp
                    <label style="display: flex; align-items: flex-start; gap: 8px; font-size: 0.81rem; color: #78350f; cursor: pointer; margin-bottom: 8px;">
                        <input type="checkbox" name="ubah_status_meninggal" value="1" {{ $matchedJemaat ? 'checked' : '' }} style="margin-top: 2px;">
                        <span>Ubah status keanggotaan jemaat almarhum/ah menjadi <strong>Meninggal</strong> saat pengajuan disetujui</span>
                    </label>
                    <select name="jemaat_almarhum_id" class="form-control" style="font-size: 0.82rem;">
                        <option value="">-- Otomatis cocokkan NIK/Nama atau pilih jemaat --</option>
                        @foreach($jemaatAktifList as $jm)
                            <option value="{{ $jm->id }}" {{ $matchedJemaat?->id === $jm->id ? 'selected' : '' }}>
                                {{ $jm->nama }} (NIK: {{ $jm->nik ?? '-' }})
                            </option>
                        @endforeach
                    </select>
                </div>
                @endif

                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #475569; margin-bottom: 6px;">Upload Sertifikat / Surat Resmi (Opsional)</label>
                    <input type="file" name="berkas_resmi" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    <div style="font-size: 0.75rem; color: #94a3b8; margin-top: 4px;">Format PDF, JPG, atau PNG (Maks. 5 MB).</div>
                </div>

                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 0.82rem; font-weight: 600; color: #475569; margin-bottom: 6px;">
                        Catatan / Alasan
                    </label>
                    <textarea name="catatan_verifikasi" class="form-control" rows="3"
                        placeholder="Catatan untuk jemaat, atau alasan jika ditolak...">{{ old('catatan_verifikasi', $pengajuanSakramen->catatan_verifikasi) }}</textarea>
                </div>

                @if(in_array($pengajuanSakramen->jenis_sakramen, ['Baptis', 'Sidi']))
                    <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 11px 14px; margin-bottom: 4px; font-size: 0.8rem; color: #1e40af; line-height: 1.5;">
                        Menyetujui pengajuan ini akan otomatis memperbarui status <strong>{{ $pengajuanSakramen->jenis_sakramen }}</strong> pada profil keanggotaan jemaat.
                    </div>
                @endif
            </div>

            {{-- Modal Footer --}}
            <div style="padding: 16px 24px; border-top: 1px solid #f1f5f9; display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button"
                    onclick="document.getElementById('modalVerifikasi').style.display='none'"
                    style="padding: 9px 20px; border: 1px solid #e2e8f0; background: #fff; color: #64748b; border-radius: 8px; font-size: 0.88rem; font-weight: 500; cursor: pointer;">
                    Batal
                </button>
                <button type="submit" class="btn-submit" style="padding: 9px 22px; border-radius: 8px; font-size: 0.88rem; font-weight: 600;">
                    Simpan Keputusan
                </button>
            </div>
        </form>
    </div>
</div>


{{-- Rincian Data Pelayanan & Berkas Lampiran Persyaratan --}}
@if(!empty($pengajuanSakramen->detail_data) || !empty($pengajuanSakramen->dokumen_lampiran))
<div class="admin-card" style="margin-top: 20px; padding: 24px;">
    <h3 style="font-size: 1.02rem; font-weight: 600; color: #8C643E; margin: 0 0 16px 0; border-bottom: 1px solid #f1f5f9; padding-bottom: 8px;">
        Rincian Data Pelayanan &amp; Berkas Persyaratan ({{ $pengajuanSakramen->jenis_sakramen }})
    </h3>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
        @if(!empty($pengajuanSakramen->detail_data))
        <div>
            <div style="font-size: 0.82rem; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 8px;">Data Isian Pemohon</div>
            <table style="width: 100%; border-collapse: collapse;">
                @foreach($pengajuanSakramen->detail_data as $key => $val)
                    <tr style="border-bottom: 1px solid #f8fafc;">
                        <td style="padding: 7px 0; color: #64748b; font-size: 0.86rem; width: 44%;">{{ $key }}</td>
                        <td style="padding: 7px 0; color: #1e293b; font-weight: 600; font-size: 0.88rem;">{{ $val ?: "-" }}</td>
                    </tr>
                @endforeach
            </table>
        </div>
        @endif

        @if(!empty($pengajuanSakramen->dokumen_lampiran))
        <div>
            <div style="font-size: 0.82rem; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 8px;">Dokumen Persyaratan Terlampir</div>
            <div style="display: flex; flex-direction: column; gap: 8px;">
                @foreach($pengajuanSakramen->dokumen_lampiran as $doc)
                    @php
                        $docPath = $doc["path"] ?? "";
                        $docLabel = $doc["label"] ?? "Dokumen Lampiran";
                    @endphp
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 9px 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; gap: 10px;">
                        <span style="font-size: 0.85rem; color: #334155; font-weight: 500;">{{ $docLabel }}</span>
                        @if($docPath && \Illuminate\Support\Facades\Storage::disk("public")->exists($docPath))
                            <a href="{{ asset("storage/" . $docPath) }}" target="_blank" class="btn-sm btn-info" style="padding: 4px 10px; font-size: 0.78rem; text-decoration: none; white-space: nowrap;">
                                Lihat Berkas
                            </a>
                        @else
                            <span class="badge gray" style="font-size: 0.75rem;">Tidak ditemukan</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endif
@endsection
