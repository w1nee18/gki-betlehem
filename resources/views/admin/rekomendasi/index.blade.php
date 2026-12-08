@extends('layouts.admin')
@section('title', 'Rekomendasi Pelayanan Sakramen')
@section('content')

@push('styles')
<style>
    .btn-rekom-surat {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 5px 12px;
        font-size: 0.8rem;
        font-weight: 600;
        color: #8C643E;
        background: #fcf9f5;
        border: 1px solid #e7ded3;
        border-radius: 8px;
        text-decoration: none;
        white-space: nowrap;
        transition: all 0.2s;
    }
    .btn-rekom-surat:hover {
        background: #8C643E;
        color: #ffffff;
        border-color: #8C643E;
    }

    .btn-rekom-sertifikat {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 5px 12px;
        font-size: 0.8rem;
        font-weight: 600;
        color: #1e40af;
        background: #f0f6ff;
        border: 1px solid #bfdbfe;
        border-radius: 8px;
        text-decoration: none;
        white-space: nowrap;
        transition: all 0.2s;
    }
    .btn-rekom-sertifikat:hover {
        background: #1e40af;
        color: #ffffff;
        border-color: #1e40af;
    }

    .btn-rekom-tindak {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 5px 11px;
        font-size: 0.8rem;
        font-weight: 600;
        border-radius: 8px;
        cursor: pointer;
        border: 1px solid transparent;
        transition: all 0.2s;
    }
    .btn-rekom-tindak.finish {
        color: #065f46;
        background: #d1fae5;
        border-color: #a7f3d0;
    }
    .btn-rekom-tindak.finish:hover {
        background: #10b981;
        color: #fff;
    }
    .btn-rekom-tindak.undo {
        color: #64748b;
        background: #f1f5f9;
        border-color: #cbd5e1;
    }
    .btn-rekom-tindak.undo:hover {
        background: #e2e8f0;
        color: #334155;
    }

    .tab-rekomendasi-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 18px;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 600;
        text-decoration: none;
        transition: all .2s;
    }
</style>
@endpush

{{-- Header --}}
<div style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 class="page-greeting" style="margin-bottom: 4px;">Data Pelayanan Sakramen</h2>
        <p style="color: #64748b; font-size: 0.9rem; margin: 0;">
            Rekomendasi warga jemaat yang memenuhi ketentuan gereja untuk pelayanan Baptis Kudus dan Peneguhan Sidi.
        </p>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="{{ route('admin.laporan.sakramen') }}" class="btn-admin-secondary" style="padding: 9px 16px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.88rem; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; color: #334155; background: #fff;">
            <i class="fas fa-file-invoice"></i> Laporan Sakramen
        </a>
    </div>
</div>

{{-- Tab Navigasi Modul Sakramen --}}
<div style="display: flex; gap: 8px; margin-bottom: 22px; border-bottom: 2px solid #e2e8f0; padding-bottom: 2px;">
    <a href="{{ route('admin.pengajuan-sakramen.index') }}"
       style="padding: 10px 18px; font-size: 0.92rem; font-weight: 600; text-decoration: none; border-bottom: 3px solid transparent; color: #64748b; margin-bottom: -3px; display: inline-flex; align-items: center; gap: 8px;">
        <i class="fas fa-file-signature"></i> Pengajuan Sakramen Jemaat
    </a>
    <a href="{{ route('admin.rekomendasi.index') }}"
       style="padding: 10px 18px; font-size: 0.92rem; font-weight: 600; text-decoration: none; border-bottom: 3px solid #8C643E; color: #8C643E; margin-bottom: -3px; display: inline-flex; align-items: center; gap: 8px;">
        <i class="fas fa-hand-holding-heart"></i> Rekomendasi Pelayanan Sakramen
        @if($statistik['total_belum_tindak_lanjut'] > 0)
            <span class="badge yellow" style="font-size: 0.75rem; padding: 2px 7px;">{{ $statistik['total_belum_tindak_lanjut'] }}</span>
        @endif
    </a>
</div>

{{-- Kartu Ringkasan --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #f59e0b; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Rekomendasi Baptis (Belum Ditindaklanjuti)</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #d97706;">
            {{ $statistik['total_rekomendasi_baptis'] }} Jemaat
        </div>
        <div style="font-size: 0.78rem; color: #94a3b8; margin-top: 2px;">Jemaat aktif, belum baptis</div>
    </div>
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #3b82f6; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Rekomendasi Sidi (Belum Ditindaklanjuti)</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #2563eb;">
            {{ $statistik['total_rekomendasi_sidi'] }} Jemaat
        </div>
        <div style="font-size: 0.78rem; color: #94a3b8; margin-top: 2px;">Usia ≥ 17 tahun, sudah baptis, belum sidi</div>
    </div>
    <div style="background: #ffffff; padding: 18px; border-radius: 12px; border-left: 4px solid #10b981; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
        <div style="font-size: 0.82rem; color: #64748b; font-weight: 500; margin-bottom: 4px;">Total Perlu Tindak Lanjut</div>
        <div style="font-size: 1.4rem; font-weight: 700; color: #059669;">
            {{ $statistik['total_belum_tindak_lanjut'] }} Jemaat
        </div>
        <div style="font-size: 0.78rem; color: #94a3b8; margin-top: 2px;">Perlu dibuatkan surat atau pembinaan</div>
    </div>
</div>

{{-- Sub-tab Baptis / Sidi --}}
<div style="display: flex; gap: 6px; background: #f1f5f9; border-radius: 10px; padding: 4px; width: fit-content; margin-bottom: 18px;">
    <a href="{{ route('admin.rekomendasi.index', ['tab' => 'baptis', 'tindak_lanjut' => $tindakLanjut, 'usia' => $kategoriUsia, 'search' => $search]) }}"
       class="tab-rekomendasi-btn"
       style="{{ $tab === 'baptis' ? 'background:#fff; color:#8C643E; box-shadow: 0 1px 4px rgba(0,0,0,.1);' : 'color:#64748b;' }}">
        Baptis Kudus
        <span style="font-size: 0.72rem; font-weight: 700; padding: 2px 8px; border-radius: 20px;
                     {{ $tab === 'baptis' ? 'background:#fef3c7; color:#92400e;' : 'background:#e2e8f0; color:#64748b;' }}">
            {{ $statistik['total_rekomendasi_baptis'] }}
        </span>
    </a>
    <a href="{{ route('admin.rekomendasi.index', ['tab' => 'sidi', 'tindak_lanjut' => $tindakLanjut, 'search' => $search]) }}"
       class="tab-rekomendasi-btn"
       style="{{ $tab === 'sidi' ? 'background:#fff; color:#2563eb; box-shadow: 0 1px 4px rgba(0,0,0,.1);' : 'color:#64748b;' }}">
        Peneguhan Sidi
        <span style="font-size: 0.72rem; font-weight: 700; padding: 2px 8px; border-radius: 20px;
                     {{ $tab === 'sidi' ? 'background:#dbeafe; color:#1e40af;' : 'background:#e2e8f0; color:#64748b;' }}">
            {{ $statistik['total_rekomendasi_sidi'] }}
        </span>
    </a>
</div>

{{-- Bar Filter --}}
<div class="admin-card" style="margin-bottom: 20px; padding: 14px 18px;">
    <form method="GET" action="{{ route('admin.rekomendasi.index') }}" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
        <input type="hidden" name="tab" value="{{ $tab }}">

        {{-- Filter Status Tindak Lanjut --}}
        <div style="display: flex; align-items: center; gap: 6px;">
            <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Status Rekomendasi:</label>
            <select name="tindak_lanjut" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem;" onchange="this.form.submit()">
                <option value="belum" {{ $tindakLanjut == 'belum' ? 'selected' : '' }}>Belum Ditindaklanjuti</option>
                <option value="sudah" {{ $tindakLanjut == 'sudah' ? 'selected' : '' }}>Sudah Ditindaklanjuti</option>
                <option value="semua" {{ $tindakLanjut == 'semua' ? 'selected' : '' }}>Semua Data</option>
            </select>
        </div>

        @if($tab === 'baptis')
            {{-- Filter Kategori Usia Baptis --}}
            <div style="display: flex; align-items: center; gap: 6px;">
                <label style="font-size: 0.85rem; color: #475569; font-weight: 600;">Kategori Usia:</label>
                <select name="usia" class="form-control" style="height: 36px; padding: 4px 10px; font-size: 0.85rem;" onchange="this.form.submit()">
                    <option value="dewasa" {{ $kategoriUsia == 'dewasa' ? 'selected' : '' }}>Pemuda/Dewasa (≥ 12 tahun)</option>
                    <option value="anak" {{ $kategoriUsia == 'anak' ? 'selected' : '' }}>Anak-anak (&lt; 12 tahun)</option>
                    <option value="semua" {{ $kategoriUsia == 'semua' ? 'selected' : '' }}>Semua Usia</option>
                </select>
            </div>
        @endif

        {{-- Input Pencarian --}}
        <div style="position: relative; flex: 1; min-width: 200px; max-width: 340px;">
            <input type="text" 
                   name="search" 
                   value="{{ $search }}"
                   placeholder="Cari nama jemaat..."
                   style="width: 100%; box-sizing: border-box; height: 36px; padding: 0 12px 0 32px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.85rem;">
            <i class="fas fa-search" style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 0.8rem;"></i>
        </div>

        <button type="submit" class="btn-admin-primary" style="height: 36px; padding: 0 16px; font-size: 0.85rem; border-radius: 8px; display: inline-flex; align-items: center; gap: 6px;">
            <i class="fas fa-filter"></i> Terapkan
        </button>

        @if($search || $tindakLanjut !== 'belum' || ($tab === 'baptis' && $kategoriUsia !== 'dewasa'))
            <a href="{{ route('admin.rekomendasi.index', ['tab' => $tab]) }}" style="font-size: 0.84rem; color: #64748b; text-decoration: none; padding: 6px 10px; background: #f1f5f9; border-radius: 6px;">
                Reset Filter
            </a>
        @endif
    </form>
</div>

{{-- Keterangan Kriteria --}}
@if($tab === 'baptis')
    <div style="background: #fffbeb; border: 1px solid #fde68a; border-radius: 10px; padding: 12px 16px; margin-bottom: 20px; font-size: 0.85rem; color: #92400e;">
        <strong>Ketentuan Evaluasi Kriteria Baptis:</strong> Jemaat aktif yang belum menerima Baptis Kudus. Gunakan cetak <em>Surat Undangan</em> untuk mengundang jemaat ke katekisasi, atau tandai <em>Sudah Ditindaklanjuti</em> jika jemaat telah dihubungi / mendaftar.
    </div>
@else
    <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 10px; padding: 12px 16px; margin-bottom: 20px; font-size: 0.85rem; color: #1e40af;">
        <strong>Ketentuan Evaluasi Kriteria Sidi:</strong> Jemaat aktif berusia <strong>≥ 17 tahun</strong> yang sudah dibaptis namun belum mengikuti Peneguhan Sidi. Cetak <em>Surat Undangan</em> atau tandai <em>Sudah Ditindaklanjuti</em> untuk mengelola daftar.
    </div>
@endif

{{-- Tabel Data Rekomendasi --}}
<div class="admin-card">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 45px; text-align: center;">No</th>
                    <th>Nama Jemaat</th>
                    <th style="width: 130px;">Sektor</th>
                    <th style="width: 120px;">Tgl Lahir</th>
                    <th style="width: 80px; text-align: center;">Usia</th>
                    @if($tab === 'baptis')
                        <th style="width: 100px;">Jenis Kelamin</th>
                    @else
                        <th style="width: 120px;">Tgl Baptis</th>
                    @endif
                    <th style="width: 120px; text-align: center;">Status Tindak Lanjut</th>
                    <th style="width: 260px; text-align: center;">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @php $list = $tab === 'baptis' ? $rekomendasiBaptis : $rekomendasiSidi; @endphp
                @forelse($list as $i => $jemaat)
                    @php
                        $usia = $jemaat->tanggal_lahir ? \Carbon\Carbon::parse($jemaat->tanggal_lahir)->age : null;
                        $isFollowedUp = $tab === 'baptis'
                            ? ($jemaat->tindak_lanjut_baptis !== null || $jemaat->pengajuanSakramen->where('jenis_sakramen', 'Baptis')->whereIn('status', ['Menunggu Verifikasi', 'Disetujui'])->count() > 0)
                            : ($jemaat->tindak_lanjut_sidi !== null || $jemaat->pengajuanSakramen->where('jenis_sakramen', 'Sidi')->whereIn('status', ['Menunggu Verifikasi', 'Disetujui'])->count() > 0);
                    @endphp
                    <tr>
                        <td style="text-align: center;">{{ $list->firstItem() + $i }}</td>
                        <td>
                            <div style="font-weight: 600; font-size: 0.92rem; color: #1e293b;">{{ $jemaat->nama }}</div>
                            <div style="font-size: 0.78rem; color: #94a3b8;">
                                NIK: <x-masked-nik :nik="$jemaat->nik" />
                                @if($jemaat->no_tlp) &bull; {{ $jemaat->no_tlp }} @endif
                            </div>
                        </td>
                        <td style="font-size: 0.86rem; color: #475569;">
                            {{ $jemaat->sektor->nama_wilayah ?? 'Jemaat Induk' }}
                        </td>
                        <td style="font-size: 0.86rem; color: #64748b;">
                            {{ $jemaat->tanggal_lahir ? \Carbon\Carbon::parse($jemaat->tanggal_lahir)->format('d/m/Y') : '-' }}
                        </td>
                        <td style="text-align: center;">
                            @if($usia !== null)
                                <span class="badge {{ $usia >= 17 ? 'blue' : ($usia >= 12 ? 'yellow' : 'gray') }}">
                                    {{ $usia }} thn
                                </span>
                            @else
                                <span style="color:#94a3b8;">-</span>
                            @endif
                        </td>
                        @if($tab === 'baptis')
                            <td style="font-size: 0.86rem; color: #475569;">
                                {{ $jemaat->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                            </td>
                        @else
                            <td style="font-size: 0.86rem; color: #475569;">
                                {{ $jemaat->tanggal_baptis ? \Carbon\Carbon::parse($jemaat->tanggal_baptis)->format('d/m/Y') : '-' }}
                            </td>
                        @endif
                        <td style="text-align: center;">
                            @if($isFollowedUp)
                                <span class="badge green" title="Sudah ditindaklanjuti">
                                    <i class="fas fa-check"></i> Selesai
                                </span>
                            @else
                                <span class="badge yellow" title="Belum ditindaklanjuti">
                                    <i class="fas fa-clock"></i> Belum
                                </span>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            <div style="display: flex; gap: 6px; align-items: center; justify-content: center; flex-wrap: nowrap;">
                                {{-- Cetak Dokumen Surat Undangan --}}
                                <a href="{{ route('admin.rekomendasi.undangan-pdf', ['jemaat' => $jemaat->id, 'jenis' => $tab, 'desain' => 'resmi']) }}"
                                   target="_blank"
                                   class="btn-rekom-surat"
                                   title="Cetak Surat Undangan Resmi PHMJ">
                                    <i class="fas fa-envelope-open-text"></i> Undangan
                                </a>

                                {{-- Cetak Dokumen Sertifikat --}}
                                <a href="{{ route('admin.rekomendasi.undangan-pdf', ['jemaat' => $jemaat->id, 'jenis' => $tab, 'desain' => 'sertifikat']) }}"
                                   target="_blank"
                                   class="btn-rekom-sertifikat"
                                   title="Cetak Format Sertifikat">
                                    <i class="fas fa-certificate"></i> Sertifikat
                                </a>

                                {{-- Tombol Tindak Lanjut --}}
                                @if(!$isFollowedUp)
                                    <form action="{{ route('admin.rekomendasi.tindak-lanjuti', $jemaat) }}" method="POST" style="margin: 0;">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="jenis" value="{{ $tab }}">
                                        <input type="hidden" name="action" value="selesai">
                                        <button type="submit" class="btn-rekom-tindak finish" title="Tandai sudah ditindaklanjuti">
                                            <i class="fas fa-check"></i> Selesai
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.rekomendasi.tindak-lanjuti', $jemaat) }}" method="POST" style="margin: 0;">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="jenis" value="{{ $tab }}">
                                        <input type="hidden" name="action" value="batal">
                                        <button type="submit" class="btn-rekom-tindak undo" title="Batalkan status tindak lanjut">
                                            <i class="fas fa-undo"></i> Batal
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px; color: #94a3b8;">
                            <i class="fas fa-clipboard-check" style="font-size: 2rem; display: block; margin-bottom: 8px; opacity: 0.4;"></i>
                            Tidak ada rekomendasi {{ $tab === 'baptis' ? 'Baptis' : 'Sidi' }} pada filter ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($list->hasPages())
        <div class="pagination-wrapper" style="padding: 16px;">
            {{ $list->links() }}
        </div>
    @endif
</div>
@endsection
