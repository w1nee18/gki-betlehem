@extends('layouts.admin')
@section('title', 'Surat Keterangan & Atestasi')
@section('content')
<div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 class="page-greeting" style="margin-bottom: 4px;">Surat Keterangan &amp; Atestasi</h2>
        <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Kelola permohonan surat keterangan dan atestasi pindah jemaat secara langsung</p>
    </div>
</div>

{{-- Kartu Ringkasan --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #f59e0b; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Menunggu</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #d97706;">{{ $totalMenunggu }} Permohonan</div>
    </div>
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #10b981; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Disetujui</div>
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
                <option value="Atestasi Keluar" {{ $jenisSurat == 'Atestasi Keluar' ? 'selected' : '' }}>Atestasi Keluar</option>
                <option value="Atestasi Masuk" {{ $jenisSurat == 'Atestasi Masuk' ? 'selected' : '' }}>Atestasi Masuk</option>
                <option value="Keterangan Aktif" {{ $jenisSurat == 'Keterangan Aktif' ? 'selected' : '' }}>Keterangan Aktif</option>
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
                    <th style="width: 150px;">Jenis Surat</th>
                    <th>Nama Pemohon</th>
                    <th style="width: 130px;">Sektor</th>
                    <th style="width: 120px;">Tgl Pengajuan</th>
                    <th>Gereja Terkait</th>
                    <th style="width: 120px; text-align: center;">Status</th>
                    <th style="width: 150px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($suratList as $i => $item)
                    @php
                        $suratPayload = [
                            'action_url'   => route('admin.surat-keterangan.verifikasi', $item),
                            'download_url' => $item->status === 'Disetujui' ? route('admin.surat-keterangan.download', $item) : null,
                            'jenis_surat'  => $item->jenis_surat,
                            'nama'         => $item->jemaat->nama ?? '-',
                            'sektor'       => $item->jemaat?->sektor?->nama_wilayah ?? '-',
                            'tgl'          => \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y'),
                            'tujuan'       => $item->tujuan_gereja ?? '-',
                            'asal'         => $item->asal_gereja ?? '-',
                            'keperluan'    => $item->keperluan ?? $item->keterangan ?? '-',
                            'nomor_surat'  => $item->nomor_surat ?? '',
                            'status'       => $item->status,
                            'catatan'      => $item->catatan_admin ?? $item->catatan ?? '',
                        ];
                    @endphp
                    <tr>
                        <td style="text-align: center;">{{ $suratList->firstItem() + $i }}</td>
                        <td>
                            <span style="font-weight: 600; color: #8C643E; font-size: 0.9rem;">{{ $item->jenis_surat }}</span>
                            @if($item->nomor_surat)
                                <div style="font-size: 0.74rem; color: #64748b; font-family: monospace;">{{ $item->nomor_surat }}</div>
                            @endif
                        </td>
                        <td>
                            <div style="font-weight: 600; font-size: 0.92rem; color: #1e293b;">{{ $item->jemaat->nama ?? '-' }}</div>
                        </td>
                        <td style="font-size: 0.88rem; color: #475569;">{{ $item->jemaat?->sektor?->nama_wilayah ?? '-' }}</td>
                        <td style="font-size: 0.88rem; color: #64748b;">{{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y') }}</td>
                        <td style="font-size: 0.88rem; color: #334155;">
                            @if($item->jenis_surat === 'Atestasi Keluar')
                                Tujuan: {{ $item->tujuan_gereja ?? '-' }}
                            @elseif($item->jenis_surat === 'Atestasi Masuk')
                                Asal: {{ $item->asal_gereja ?? '-' }}
                            @else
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
                                <button type="button" class="btn-sm btn-edit" title="Tinjau & Proses" onclick='openSuratModal(@json($suratPayload))'>
                                    <i class="fas fa-eye"></i> Tinjau
                                </button>
                                @if($item->status === 'Disetujui')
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
<x-modal id="modalVerifikasiSurat" title="Tinjau Permohonan Surat Keterangan" icon="fas fa-file-signature" maxWidth="620px">
    <form id="formVerifikasiSurat" method="POST" action="">
        @csrf
        @method('PATCH')
        <div class="modal-body">
            <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px 16px; background: #faf7f4; border: 1px solid #efe6dc; border-radius: 10px; padding: 12px 14px; margin-bottom: 16px;">
                <div><div style="font-size: 0.72rem; color: #64748b;">Nama Pemohon</div><strong id="mdlSkNama" style="font-size: 0.88rem; color: #1e293b;">-</strong></div>
                <div><div style="font-size: 0.72rem; color: #64748b;">Sektor Pelayanan</div><strong id="mdlSkSektor" style="font-size: 0.88rem; color: #1e293b;">-</strong></div>
                <div><div style="font-size: 0.72rem; color: #64748b;">Jenis Surat</div><strong id="mdlSkJenis" style="font-size: 0.88rem; color: #8C643E;">-</strong></div>
                <div><div style="font-size: 0.72rem; color: #64748b;">Tanggal Pengajuan</div><strong id="mdlSkTgl" style="font-size: 0.88rem; color: #1e293b;">-</strong></div>
                <div><div style="font-size: 0.72rem; color: #64748b;">Gereja Tujuan / Asal</div><strong id="mdlSkGereja" style="font-size: 0.88rem; color: #1e293b;">-</strong></div>
                <div><div style="font-size: 0.72rem; color: #64748b;">Keperluan</div><strong id="mdlSkKeperluan" style="font-size: 0.88rem; color: #1e293b;">-</strong></div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-bottom: 12px;">
                <div class="form-group" style="margin: 0;">
                    <label>Status Keputusan <span class="required">*</span></label>
                    <select name="status" id="mdlSkStatus" class="form-control" required>
                        <option value="Menunggu">Menunggu</option>
                        <option value="Disetujui">Disetujui &amp; Terbitkan Surat</option>
                        <option value="Ditolak">Ditolak</option>
                    </select>
                </div>
                <div class="form-group" style="margin: 0;">
                    <label>Nomor Surat Resmi</label>
                    <input type="text" name="nomor_surat" id="mdlSkNomor" class="form-control" placeholder="Contoh: 015/SK/GKI-BTL/2026">
                </div>
            </div>

            <div class="form-group" style="margin: 0;">
                <label>Catatan Sekretaris untuk Jemaat</label>
                <textarea name="catatan" id="mdlSkCatatan" class="form-control" rows="3" placeholder="Tuliskan catatan persetujuan atau alasan penolakan..."></textarea>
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
    function openSuratModal(data) {
        document.getElementById('formVerifikasiSurat').action = data.action_url;
        document.getElementById('mdlSkNama').textContent = data.nama;
        document.getElementById('mdlSkSektor').textContent = data.sektor;
        document.getElementById('mdlSkJenis').textContent = data.jenis_surat;
        document.getElementById('mdlSkTgl').textContent = data.tgl;
        document.getElementById('mdlSkGereja').textContent = data.jenis_surat === 'Atestasi Keluar' ? data.tujuan : (data.jenis_surat === 'Atestasi Masuk' ? data.asal : '-');
        document.getElementById('mdlSkKeperluan').textContent = data.keperluan || '-';
        document.getElementById('mdlSkStatus').value = data.status || 'Menunggu';
        document.getElementById('mdlSkNomor').value = data.nomor_surat || '';
        document.getElementById('mdlSkCatatan').value = data.catatan || '';
        openModal('modalVerifikasiSurat');
    }
</script>
@endpush
@endsection
