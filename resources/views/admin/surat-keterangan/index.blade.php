@extends('layouts.admin')
@section('title', 'Surat Keterangan & Atestasi')
@section('content')
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 class="page-greeting" style="margin-bottom: 4px;">Surat Keterangan &amp; Atestasi</h2>
        <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Verifikasi permohonan surat jemaat, tetapkan nomor surat resmi, dan terbitkan berkas PDF</p>
    </div>
</div>

@if($errors->any())
    <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 12px 16px; border-radius: 10px; font-size: 0.86rem; margin-bottom: 18px;">
        <strong>Gagal menyimpan keputusan verifikasi:</strong>
        <ul style="margin: 4px 0 0 0; padding-left: 18px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Kartu Ringkasan --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #f59e0b; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Perlu Ditinjau (Menunggu)</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #d97706;">{{ $totalMenunggu }} Permohonan</div>
    </div>
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #10b981; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Disetujui &amp; Terbit</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #059669;">{{ $totalDisetujui }} Surat</div>
    </div>
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #ef4444; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Ditolak</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #dc2626;">{{ $totalDitolak }} Berkas</div>
    </div>
</div>

{{-- Filter --}}
<div class="admin-card" style="margin-bottom: 20px; padding: 16px 20px;">
    <form method="GET" action="{{ route('admin.surat-keterangan.index') }}" style="display: flex; gap: 14px; align-items: center; flex-wrap: wrap;">
        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Jenis:</label>
            <select name="jenis_surat" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem;" onchange="this.form.submit()">
                <option value="">Semua Jenis</option>
                <option value="Keterangan Aktif" {{ $jenisSurat == 'Keterangan Aktif' ? 'selected' : '' }}>Keterangan Aktif</option>
                <option value="Atestasi Keluar" {{ $jenisSurat == 'Atestasi Keluar' ? 'selected' : '' }}>Atestasi Keluar</option>
                <option value="Atestasi Masuk" {{ $jenisSurat == 'Atestasi Masuk' ? 'selected' : '' }}>Atestasi Masuk</option>
                <option value="Keterangan Belum Menikah" {{ $jenisSurat == 'Keterangan Belum Menikah' ? 'selected' : '' }}>Keterangan Belum Menikah</option>
                <option value="Keterangan Baptis / Sidi" {{ $jenisSurat == 'Keterangan Baptis / Sidi' ? 'selected' : '' }}>Keterangan Baptis / Sidi</option>
                <option value="Keterangan Aktif Pelayanan" {{ $jenisSurat == 'Keterangan Aktif Pelayanan' ? 'selected' : '' }}>Keterangan Aktif Pelayanan</option>
                <option value="Keterangan Lain" {{ $jenisSurat == 'Keterangan Lain' ? 'selected' : '' }}>Keterangan Lain</option>
            </select>
        </div>
        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Status:</label>
            <select name="status" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem;" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="Menunggu" {{ $status == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="Disetujui" {{ $status == 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
                <option value="Ditolak" {{ $status == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>
        @if($jenisSurat || $status)
            <a href="{{ route('admin.surat-keterangan.index') }}" style="color: #64748b; font-size: 0.85rem; text-decoration: none; padding: 6px 12px; background: #f1f5f9; border-radius: 6px;">
                <i class="fas fa-undo"></i> Reset
            </a>
        @endif
    </form>
</div>

{{-- Tabel --}}
<div class="admin-card">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">No</th>
                    <th style="width: 190px;">Jenis &amp; Nomor Surat</th>
                    <th>Nama Pemohon</th>
                    <th style="width: 130px;">Sektor</th>
                    <th style="width: 115px;">Tgl Pengajuan</th>
                    <th>Gereja / Keperluan</th>
                    <th style="width: 115px; text-align: center;">Status</th>
                    <th style="width: 110px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($suratList as $i => $item)
                    @php
                        $rawNik = $item->jemaat->nik ?? null;
                        $maskedNik = $rawNik ? (substr($rawNik, 0, 6) . str_repeat('*', max(strlen($rawNik) - 10, 4)) . substr($rawNik, -4)) : '-';
                        $suratPayload = [
                            'action_url'        => route('admin.surat-keterangan.verifikasi', $item),
                            'jenis_surat'       => $item->jenis_surat,
                            'nama'              => $item->jemaat->nama ?? '-',
                            'nik'               => $maskedNik,
                            'no_tlp'            => $item->jemaat->no_tlp ?? '-',
                            'status_anggota'    => $item->jemaat->status_keanggotaan ?? '-',
                            'sektor'            => $item->jemaat?->sektor?->nama_wilayah ?? '-',
                            'tgl'               => \Carbon\Carbon::parse($item->tanggal_pengajuan)->translatedFormat('d F Y'),
                            'tujuan'            => $item->tujuan_gereja ?? '-',
                            'asal'              => $item->asal_gereja ?? '-',
                            'keperluan'         => $item->keterangan ?? '-',
                            'nomor_surat'       => $item->nomor_surat ?? '',
                            'tanggal_terbit'    => $item->tanggal_terbit ? \Carbon\Carbon::parse($item->tanggal_terbit)->format('Y-m-d') : now()->format('Y-m-d'),
                            'status'            => $item->status,
                            'catatan'           => $item->catatan_verifikasi ?? '',
                            'diproses_oleh'     => $item->user->nama ?? 'Sekretariat',
                            'waktu_verifikasi'  => $item->updated_at ? $item->updated_at->translatedFormat('d F Y, H:i') . ' WIT' : '-',
                        ];
                    @endphp
                    <tr>
                        <td style="text-align: center;">{{ $suratList->firstItem() + $i }}</td>
                        <td>
                            <span style="font-weight: 600; color: #8C643E; font-size: 0.9rem;">{{ $item->jenis_surat }}</span>
                            @if($item->nomor_surat)
                                <div style="font-size: 0.74rem; color: #64748b; font-family: monospace; margin-top: 2px;">{{ $item->nomor_surat }}</div>
                            @endif
                        </td>
                        <td>
                            <div style="font-weight: 600; font-size: 0.92rem; color: #1e293b;">{{ $item->jemaat->nama ?? '-' }}</div>
                        </td>
                        <td style="font-size: 0.88rem; color: #475569;">{{ $item->jemaat?->sektor?->nama_wilayah ?? '-' }}</td>
                        <td style="font-size: 0.88rem; color: #64748b;">{{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y') }}</td>
                        <td style="font-size: 0.86rem; color: #334155;">
                            @if($item->jenis_surat === 'Atestasi Keluar')
                                <div><strong>Tujuan:</strong> {{ $item->tujuan_gereja ?? '-' }}</div>
                            @elseif($item->jenis_surat === 'Atestasi Masuk')
                                <div><strong>Asal:</strong> {{ $item->asal_gereja ?? '-' }}</div>
                            @endif
                            @if($item->keterangan)
                                <div style="color: #64748b; font-size: 0.82rem;">{{ \Illuminate\Support\Str::limit($item->keterangan, 60) }}</div>
                            @elseif(!in_array($item->jenis_surat, ['Atestasi Keluar', 'Atestasi Masuk']))
                                <span style="color: #94a3b8;">—</span>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            <span class="badge {{ match($item->status) {
                                'Disetujui' => 'green',
                                'Menunggu' => 'yellow',
                                'Ditolak' => 'red',
                                default => 'gray'
                            } }}">{{ $item->status }}</span>
                        </td>
                        <td class="action-cell" style="text-align: center;">
                            <div style="display: inline-flex; gap: 6px; align-items: center;">
                                <button type="button" class="btn-sm btn-edit" title="Detail & Verifikasi" onclick='openSuratModal(@json($suratPayload))'>
                                    <i class="fas fa-eye"></i>
                                </button>
                                @if($item->status === 'Disetujui' && $item->berkas_surat)
                                    <a href="{{ route('admin.surat-keterangan.download', $item) }}" class="btn-sm btn-info" title="Unduh PDF" style="text-decoration: none;">
                                        <i class="fas fa-file-pdf"></i>
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px; color: #94a3b8;">
                            <i class="fas fa-file-alt" style="font-size: 2rem; display: block; margin-bottom: 8px; opacity: 0.4;"></i>
                            Tidak ada permohonan surat keterangan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($suratList->hasPages())
        <div class="pagination-wrapper" style="padding: 16px;">
            {{ $suratList->links() }}
        </div>
    @endif
</div>

{{-- Modal Tinjau & Verifikasi Surat Keterangan --}}
<x-modal id="modalVerifikasiSurat" title="Tinjau & Verifikasi Surat Keterangan" icon="fas fa-file-signature" maxWidth="620px">
    <form id="formVerifikasiSurat" method="POST" action="">
        @csrf
        @method('PATCH')
        <div class="modal-body">
            <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px 16px; background: #faf7f4; border: 1px solid #efe6dc; border-radius: 10px; padding: 12px 14px; margin-bottom: 14px;">
                <div><div style="font-size: 0.72rem; color: #64748b;">Nama Pemohon</div><strong id="mdlSkNama" style="font-size: 0.88rem; color: #1e293b;">-</strong></div>
                <div><div style="font-size: 0.72rem; color: #64748b;">Sektor Pelayanan</div><strong id="mdlSkSektor" style="font-size: 0.88rem; color: #1e293b;">-</strong></div>
                <div><div style="font-size: 0.72rem; color: #64748b;">NIK</div><strong id="mdlSkNik" style="font-size: 0.85rem; font-family: monospace; color: #1e293b;">-</strong></div>
                <div><div style="font-size: 0.72rem; color: #64748b;">No. Telepon &amp; Status</div><strong id="mdlSkKontakStatus" style="font-size: 0.85rem; color: #1e293b;">-</strong></div>
                <div><div style="font-size: 0.72rem; color: #64748b;">Jenis Surat</div><strong id="mdlSkJenis" style="font-size: 0.88rem; color: #8C643E;">-</strong></div>
                <div><div style="font-size: 0.72rem; color: #64748b;">Tanggal Pengajuan</div><strong id="mdlSkTgl" style="font-size: 0.88rem; color: #1e293b;">-</strong></div>
                <div><div style="font-size: 0.72rem; color: #64748b;">Gereja Tujuan / Asal</div><strong id="mdlSkGereja" style="font-size: 0.88rem; color: #1e293b;">-</strong></div>
                <div><div style="font-size: 0.72rem; color: #64748b;">Keperluan / Keterangan</div><strong id="mdlSkKeperluan" style="font-size: 0.88rem; color: #1e293b;">-</strong></div>
            </div>

            <div id="mdlSkHistoryBox" style="display: none; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 10px 12px; margin-bottom: 14px; font-size: 0.8rem; color: #166534; line-height: 1.45;">
                <strong>Riwayat Verifikasi:</strong> Diproses oleh <strong id="mdlSkOleh">-</strong> pada <span id="mdlSkWaktu">-</span>
            </div>

            <div id="mdlSkAtestasiWarn" style="display: none; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 10px 12px; margin-bottom: 14px; font-size: 0.8rem; color: #1e40af; line-height: 1.45;">
                <strong>Perhatian Atestasi Keluar:</strong> Menyetujui permohonan ini akan otomatis mengubah status keanggotaan jemaat menjadi <strong>Pindah</strong>.
            </div>

            <div class="form-group" style="margin-bottom: 12px;">
                <label>Keputusan Verifikasi <span class="required">*</span></label>
                <select name="status" id="mdlSkStatus" class="form-control" required onchange="syncSuratDecisionFields()">
                    <option value="Disetujui">Disetujui &amp; Terbitkan Surat PDF</option>
                    <option value="Ditolak">Ditolak</option>
                </select>
            </div>

            <div id="mdlSkApproveFields" style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-bottom: 12px;">
                <div class="form-group" style="margin: 0;">
                    <label>Nomor Surat Resmi <span class="required">*</span></label>
                    <input type="text" name="nomor_surat" id="mdlSkNomor" class="form-control" placeholder="Contoh: 015/SK/GKI-BTL/2026" required>
                </div>
                <div class="form-group" style="margin: 0;">
                    <label>Tanggal Terbit <span class="required">*</span></label>
                    <input type="date" name="tanggal_terbit" id="mdlSkTanggalTerbit" class="form-control" required>
                </div>
            </div>

            <div class="form-group" style="margin: 0;">
                <label id="mdlSkCatatanLabel">Catatan Sekretaris untuk Jemaat</label>
                <textarea name="catatan_verifikasi" id="mdlSkCatatan" class="form-control" rows="3" placeholder="Tuliskan catatan persetujuan atau alasan penolakan..."></textarea>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-admin-secondary" onclick="closeModal('modalVerifikasiSurat')">Tutup</button>
            <button type="submit" class="btn-admin-primary">Simpan Keputusan</button>
        </div>
    </form>
</x-modal>

@push('scripts')
<script>
    function syncSuratDecisionFields() {
        const status = document.getElementById('mdlSkStatus').value;
        const approveFields = document.getElementById('mdlSkApproveFields');
        const nomorInput = document.getElementById('mdlSkNomor');
        const tglInput = document.getElementById('mdlSkTanggalTerbit');
        const catatanLabel = document.getElementById('mdlSkCatatanLabel');
        const catatanInput = document.getElementById('mdlSkCatatan');
        const jenis = document.getElementById('mdlSkJenis').textContent.trim();
        const atestasiWarn = document.getElementById('mdlSkAtestasiWarn');

        const isApproved = status === 'Disetujui';
        approveFields.style.display = isApproved ? 'grid' : 'none';
        nomorInput.required = isApproved;
        tglInput.required = isApproved;

        if (!isApproved) {
            catatanLabel.innerHTML = 'Alasan Penolakan <span class="required">*</span>';
            catatanInput.required = true;
            catatanInput.placeholder = 'Jelaskan alasan penolakan agar jemaat dapat memperbaikinya...';
        } else {
            catatanLabel.textContent = 'Catatan Sekretaris untuk Jemaat (Opsional)';
            catatanInput.required = false;
            catatanInput.placeholder = 'Tuliskan catatan tambahan jika diperlukan...';
        }

        atestasiWarn.style.display = (isApproved && jenis === 'Atestasi Keluar') ? 'block' : 'none';
    }

    function openSuratModal(data) {
        document.getElementById('formVerifikasiSurat').action = data.action_url;
        document.getElementById('mdlSkNama').textContent = data.nama;
        document.getElementById('mdlSkNik').textContent = data.nik || '-';
        document.getElementById('mdlSkKontakStatus').textContent = (data.no_tlp || '-') + ' • ' + (data.status_anggota || '-');
        document.getElementById('mdlSkSektor').textContent = data.sektor;
        document.getElementById('mdlSkJenis').textContent = data.jenis_surat;
        document.getElementById('mdlSkTgl').textContent = data.tgl;

        const historyBox = document.getElementById('mdlSkHistoryBox');
        if (data.status && data.status !== 'Menunggu') {
            document.getElementById('mdlSkOleh').textContent = data.diproses_oleh || 'Sekretariat';
            document.getElementById('mdlSkWaktu').textContent = data.waktu_verifikasi || '-';
            historyBox.style.display = 'block';
        } else {
            historyBox.style.display = 'none';
        }
        document.getElementById('mdlSkGereja').textContent = data.jenis_surat === 'Atestasi Keluar' ? data.tujuan : (data.jenis_surat === 'Atestasi Masuk' ? data.asal : '-');
        document.getElementById('mdlSkKeperluan').textContent = data.keperluan || '-';

        const initialStatus = (data.status === 'Ditolak') ? 'Ditolak' : 'Disetujui';
        document.getElementById('mdlSkStatus').value = initialStatus;
        document.getElementById('mdlSkNomor').value = data.nomor_surat || '';
        document.getElementById('mdlSkTanggalTerbit').value = data.tanggal_terbit || '';
        document.getElementById('mdlSkCatatan').value = data.catatan || '';

        syncSuratDecisionFields();
        openModal('modalVerifikasiSurat');
    }
</script>
@endpush
@endsection