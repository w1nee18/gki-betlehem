@extends('layouts.admin')
@section('title', 'Detail & Verifikasi Sakramen')
@section('content')
<div style="margin-bottom: 24px;">
    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
        <a href="{{ route('admin.pengajuan-sakramen.index') }}" style="color: #8C643E; text-decoration: none; font-size: 0.9rem;">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Sakramen
        </a>
    </div>
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
        <div>
            <h2 class="page-greeting" style="margin-bottom: 4px;">
                Tinjauan Pengajuan: {{ $pengajuanSakramen->jenis_sakramen }}
            </h2>
            <p style="color: #64748b; font-size: 0.9rem; margin: 0;">
                Diajukan pada {{ \Carbon\Carbon::parse($pengajuanSakramen->tanggal_pengajuan)->translatedFormat('d F Y') }} oleh {{ $pengajuanSakramen->jemaat->nama }}
            </p>
        </div>
        <div>
            <span class="badge {{ match($pengajuanSakramen->status) {
                'Disetujui' => 'green',
                'Menunggu Verifikasi' => 'yellow',
                'Ditolak' => 'red',
                default => 'gray'
            } }}" style="font-size: 0.95rem; padding: 6px 16px;">
                Status: {{ $pengajuanSakramen->status }}
            </span>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 3fr 2fr; gap: 24px;">
    {{-- Kolom Kiri: Detail Permohonan & Pemohon --}}
    <div>
        {{-- Kartu Identitas Pemohon --}}
        <div class="admin-card" style="margin-bottom: 20px; padding: 20px;">
            <h3 style="font-size: 1rem; font-weight: 600; color: #1e293b; margin-bottom: 14px; border-bottom: 1px solid #f1f5f9; padding-bottom: 8px;">
                <i class="fas fa-user-circle" style="color: #8C643E;"></i> Identitas Pemohon
            </h3>
            <table style="width: 100%; font-size: 0.88rem; border-collapse: collapse;">
                <tr>
                    <td style="padding: 6px 0; color: #64748b; width: 35%;">Nama Lengkap:</td>
                    <td style="padding: 6px 0; font-weight: 600; color: #1e293b;">{{ $pengajuanSakramen->jemaat->nama }}</td>
                </tr>
                <tr>
                    <td style="padding: 6px 0; color: #64748b;">Wilayah Sektor:</td>
                    <td style="padding: 6px 0; font-weight: 500;">{{ $pengajuanSakramen->jemaat->sektor?->nama_wilayah ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="padding: 6px 0; color: #64748b;">NIK:</td>
                    <td style="padding: 6px 0; font-family: monospace;">{{ $pengajuanSakramen->jemaat->nik ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="padding: 6px 0; color: #64748b;">No. Telepon/WA:</td>
                    <td style="padding: 6px 0;">{{ $pengajuanSakramen->jemaat->no_tlp ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="padding: 6px 0; color: #64748b;">Alamat Domisili:</td>
                    <td style="padding: 6px 0;">{{ $pengajuanSakramen->jemaat->alamat ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="padding: 6px 0; color: #64748b;">Status Baptis / Sidi:</td>
                    <td style="padding: 6px 0;">
                        <span class="badge {{ $pengajuanSakramen->jemaat->status_baptis ? 'green' : 'gray' }}">
                            Baptis: {{ $pengajuanSakramen->jemaat->status_baptis ? 'Sudah' : 'Belum' }}
                        </span>
                        <span class="badge {{ $pengajuanSakramen->jemaat->status_sidi ? 'green' : 'gray' }}">
                            Sidi: {{ $pengajuanSakramen->jemaat->status_sidi ? 'Sudah' : 'Belum' }}
                        </span>
                    </td>
                </tr>
            </table>
        </div>

        {{-- Detail Khusus Sakramen --}}
        @if($pengajuanSakramen->jenis_sakramen === 'Pernikahan' && $pengajuanSakramen->detailPernikahan)
            <div class="admin-card" style="margin-bottom: 20px; padding: 20px;">
                <h3 style="font-size: 1rem; font-weight: 600; color: #1e293b; margin-bottom: 14px; border-bottom: 1px solid #f1f5f9; padding-bottom: 8px;">
                    <i class="fas fa-heart" style="color: #ea580c;"></i> Data Pasangan Pernikahan
                </h3>
                <table style="width: 100%; font-size: 0.88rem; border-collapse: collapse;">
                    <tr>
                        <td style="padding: 6px 0; color: #64748b; width: 35%;">Nama Pasangan:</td>
                        <td style="padding: 6px 0; font-weight: 600; color: #1e293b;">
                            {{ $pengajuanSakramen->detailPernikahan->nama_pasangan }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 6px 0; color: #64748b;">NIK Pasangan:</td>
                        <td style="padding: 6px 0; font-family: monospace;">
                            {{ $pengajuanSakramen->detailPernikahan->nik_pasangan ?? '-' }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 6px 0; color: #64748b;">Alamat Pasangan:</td>
                        <td style="padding: 6px 0;">
                            {{ $pengajuanSakramen->detailPernikahan->alamat_pasangan ?? '-' }}
                        </td>
                    </tr>
                </table>
            </div>
        @endif

        @if($pengajuanSakramen->jenis_sakramen === 'Pemakaman' && $pengajuanSakramen->detailPemakaman)
            <div class="admin-card" style="margin-bottom: 20px; padding: 20px;">
                <h3 style="font-size: 1rem; font-weight: 600; color: #1e293b; margin-bottom: 14px; border-bottom: 1px solid #f1f5f9; padding-bottom: 8px;">
                    <i class="fas fa-cross" style="color: #475569;"></i> Data Pelayanan Pemakaman
                </h3>
                <table style="width: 100%; font-size: 0.88rem; border-collapse: collapse;">
                    <tr>
                        <td style="padding: 6px 0; color: #64748b; width: 35%;">Nama Almarhum/ah:</td>
                        <td style="padding: 6px 0; font-weight: 600; color: #1e293b;">
                            {{ $pengajuanSakramen->detailPemakaman->nama_almarhum }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 6px 0; color: #64748b;">Tanggal Wafat:</td>
                        <td style="padding: 6px 0;">
                            {{ \Carbon\Carbon::parse($pengajuanSakramen->detailPemakaman->tanggal_wafat)->translatedFormat('d F Y') }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 6px 0; color: #64748b;">Lokasi TPU / Pemakaman:</td>
                        <td style="padding: 6px 0;">
                            {{ $pengajuanSakramen->detailPemakaman->tempat_pemakaman ?? '-' }}
                        </td>
                    </tr>
                </table>
            </div>
        @endif

        {{-- Riwayat Verifikasi Sebelumnya --}}
        @if($pengajuanSakramen->status !== 'Menunggu Verifikasi')
            <div class="admin-card" style="padding: 20px;">
                <h3 style="font-size: 1rem; font-weight: 600; color: #1e293b; margin-bottom: 12px;">
                    <i class="fas fa-stamp" style="color: #059669;"></i> Hasil Verifikasi
                </h3>
                <div style="font-size: 0.88rem; color: #475569; line-height: 1.6;">
                    <div><strong>Verifikator:</strong> {{ $pengajuanSakramen->verifikator->nama ?? 'Sekretariat' }}</div>
                    <div><strong>Waktu Keputusan:</strong> {{ $pengajuanSakramen->updated_at->translatedFormat('d F Y H:i') }} WIT</div>
                    @if($pengajuanSakramen->catatan_verifikasi)
                        <div style="margin-top: 6px; background: #f8fafc; padding: 10px; border-radius: 6px; border-left: 3px solid #cbd5e1;">
                            <strong>Catatan Verifikator:</strong><br>
                            {{ $pengajuanSakramen->catatan_verifikasi }}
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>

    {{-- Kolom Kanan: Formulir Verifikasi Sekretaris --}}
    <div>
        <div class="admin-card" style="padding: 24px; border-top: 4px solid #8C643E;">
            <h3 style="font-size: 1.05rem; font-weight: 600; color: #1e293b; margin-bottom: 16px;">
                <i class="fas fa-check-double" style="color: #8C643E;"></i> Keputusan Verifikasi
            </h3>

            <form action="{{ route('admin.pengajuan-sakramen.verifikasi', $pengajuanSakramen) }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="form-group" style="margin-bottom: 16px;">
                    <label style="font-weight: 600; font-size: 0.88rem; margin-bottom: 6px; display: block;">
                        Tindakan Keputusan <span class="required">*</span>
                    </label>
                    <select name="status" class="form-control" required style="font-weight: 600;">
                        <option value="Disetujui" {{ old('status', $pengajuanSakramen->status) == 'Disetujui' ? 'selected' : '' }}>
                            Setujui Pengajuan (Disetujui)
                        </option>
                        <option value="Ditolak" {{ old('status', $pengajuanSakramen->status) == 'Ditolak' ? 'selected' : '' }}>
                            Tolak Pengajuan (Ditolak)
                        </option>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 16px;">
                    <label style="font-weight: 600; font-size: 0.88rem; margin-bottom: 6px; display: block;">
                        Tanggal Pelaksanaan Resmi
                    </label>
                    <input type="date" name="tanggal_pelaksanaan" class="form-control"
                        value="{{ old('tanggal_pelaksanaan', $pengajuanSakramen->tanggal_pelaksanaan ? \Carbon\Carbon::parse($pengajuanSakramen->tanggal_pelaksanaan)->format('Y-m-d') : '') }}">
                </div>

                <div class="form-group" style="margin-bottom: 16px;">
                    <label style="font-weight: 600; font-size: 0.88rem; margin-bottom: 6px; display: block;">
                        Tempat Pelaksanaan Ibadah
                    </label>
                    <input type="text" name="tempat" class="form-control"
                        placeholder="Contoh: Gedung Gereja GKI Betlehem DOK II"
                        value="{{ old('tempat', $pengajuanSakramen->tempat) }}">
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="font-weight: 600; font-size: 0.88rem; margin-bottom: 6px; display: block;">
                        Catatan Verifikasi / Alasan Penolakan
                    </label>
                    <textarea name="catatan_verifikasi" class="form-control" rows="3"
                        placeholder="Tuliskan catatan pendampingan, persyaratan surat pindah/baptis yang perlu dilengkapi, atau alasan jika ditolak...">{{ old('catatan_verifikasi', $pengajuanSakramen->catatan_verifikasi) }}</textarea>
                </div>

                @if(in_array($pengajuanSakramen->jenis_sakramen, ['Baptis', 'Sidi']))
                    <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 12px; margin-bottom: 20px; font-size: 0.82rem; color: #1e40af;">
                        <i class="fas fa-info-circle"></i>
                        <strong>Catatan Otomatis:</strong> Menyetujui pengajuan ini akan secara otomatis memperbarui status <strong>{{ $pengajuanSakramen->jenis_sakramen }}</strong> pada profil keanggotaan jemaat bersangkutan.
                    </div>
                @endif

                <button type="submit" class="btn-submit" style="width: 100%; padding: 12px; font-weight: 600;">
                    <i class="fas fa-save"></i> Simpan Keputusan Verifikasi
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
