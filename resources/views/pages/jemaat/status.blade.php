@extends('layouts.admin')

@section('title', 'Status Keanggotaan - GKI Betlehem DOK II')

@section('content')
@php
    $user = Auth::user();
    $jemaatData = $jemaat ?? $user->jemaat ?? null;
    $statusAkun = strtolower((string) ($user->status_akun ?? $jemaatData->status_keanggotaan ?? 'aktif'));
    $isAktif = in_array($statusAkun, ['aktif', 'terverifikasi', 'disetujui'], true);
    $isDitolak = in_array($statusAkun, ['ditolak', 'nonaktif'], true);

    $namaSektor = $jemaatData?->sektor?->nama_wilayah
        ?? $jemaatData?->sektor?->nama_sektor
        ?? '-';

    $tglDaftar = $jemaatData?->created_at ?? $user->created_at;
@endphp

<style>
    .status-page-wrap {
        max-width: 1080px;
        margin: 0 auto;
    }
    .status-hero-banner {
        background: linear-gradient(135deg, #6E4D2B 0%, #8C643E 65%, #A2784E 100%);
        color: #FFFFFF;
        border-radius: 16px;
        padding: 20px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 18px;
        box-shadow: 0 12px 26px -12px rgba(94, 65, 35, 0.45);
    }
    .status-hero-left {
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .status-hero-logo {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.95);
        padding: 5px;
        object-fit: contain;
        flex-shrink: 0;
    }
    .status-hero-title {
        margin: 0 0 3px 0;
        font-size: 1.22rem;
        font-weight: 800;
        letter-spacing: -0.01em;
    }
    .status-hero-sub {
        margin: 0;
        font-size: 0.85rem;
        color: rgba(255, 255, 255, 0.9);
    }
    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 15px;
        border-radius: 999px;
        font-size: 0.82rem;
        font-weight: 700;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .status-pill.aktif {
        background: #DCFCE7;
        color: #166534;
        border: 1px solid #86EFAC;
    }
    .status-pill.menunggu {
        background: #FEF3C7;
        color: #92400E;
        border: 1px solid #FCD34D;
    }
    .status-pill.ditolak {
        background: #FEE2E2;
        color: #991B1B;
        border: 1px solid #FCA5A5;
    }

    .status-grid {
        display: grid;
        grid-template-columns: 1.35fr 1fr;
        gap: 18px;
        align-items: stretch;
    }
    .status-card {
        background: #FFFFFF;
        border: 1px solid #E5DDD2;
        border-radius: 16px;
        padding: 20px 22px;
        box-shadow: 0 6px 18px -8px rgba(60, 42, 24, 0.08);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .status-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-bottom: 12px;
        margin-bottom: 12px;
        border-bottom: 1px solid #F1ECE4;
    }
    .status-card-title {
        margin: 0;
        font-size: 0.95rem;
        font-weight: 700;
        color: #7C5832;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .info-table {
        width: 100%;
        border-collapse: collapse;
    }
    .info-table tr {
        border-bottom: 1px dashed #EFECE6;
    }
    .info-table tr:last-child {
        border-bottom: none;
    }
    .info-table th {
        text-align: left;
        padding: 9px 8px 9px 0;
        font-size: 0.83rem;
        font-weight: 600;
        color: #64748B;
        width: 42%;
    }
    .info-table td {
        padding: 9px 0;
        font-size: 0.88rem;
        font-weight: 600;
        color: #1E293B;
    }

    .notice-box {
        border-radius: 12px;
        padding: 14px 16px;
        font-size: 0.84rem;
        line-height: 1.55;
        margin-bottom: 16px;
    }
    .notice-box.aktif {
        background: #F0FDF4;
        border: 1px solid #BBF7D0;
        color: #166534;
    }
    .notice-box.menunggu {
        background: #FFFBEB;
        border: 1px solid #FDE68A;
        color: #92400E;
    }
    .notice-box.ditolak {
        background: #FEF2F2;
        border: 1px solid #FECACA;
        color: #991B1B;
    }
    .notice-box strong {
        display: block;
        font-size: 0.9rem;
        margin-bottom: 4px;
    }

    .quick-links {
        display: grid;
        gap: 9px;
    }
    .quick-link-btn {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 11px 14px;
        border-radius: 11px;
        background: #FAF7F2;
        border: 1px solid #E5DDD2;
        color: #1E293B;
        text-decoration: none;
        font-size: 0.84rem;
        font-weight: 600;
        transition: all 0.16s ease;
    }
    .quick-link-btn:hover {
        background: #F3ECE2;
        border-color: #8C643E;
        color: #7C5832;
        transform: translateX(2px);
    }

    @media (max-width: 860px) {
        .status-hero-banner {
            flex-direction: column;
            align-items: flex-start;
        }
        .status-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="status-page-wrap">
    {{-- Banner Header Ringkas --}}
    <div class="status-hero-banner">
        <div class="status-hero-left">
            <img src="{{ asset('images/gkiLogo.png') }}" alt="Logo GKI" class="status-hero-logo">
            <div>
                <h1 class="status-hero-title">Status Akun &amp; Keanggotaan</h1>
                <p class="status-hero-sub">
                    Halo, <strong>{{ $jemaatData->nama ?? $user->nama }}</strong> — GKI Betlehem RSUD DOK II Jayapura
                </p>
            </div>
        </div>

        @if($isAktif)
            <span class="status-pill aktif">
                <i data-lucide="check-circle-2" style="width:16px; height:16px;"></i>
                Akun Terverifikasi &amp; Aktif
            </span>
        @elseif($isDitolak)
            <span class="status-pill ditolak">
                <i data-lucide="x-circle" style="width:16px; height:16px;"></i>
                Pendaftaran Ditolak
            </span>
        @else
            <span class="status-pill menunggu">
                <i data-lucide="clock" style="width:16px; height:16px;"></i>
                Menunggu Verifikasi
            </span>
        @endif
    </div>

    {{-- Konten 2 Kolom Sejajar (Tanpa Scroll) --}}
    <div class="status-grid">
        {{-- Kolom Kiri: Identitas Keanggotaan --}}
        <div class="status-card">
            <div>
                <div class="status-card-header">
                    <h2 class="status-card-title">
                        <i data-lucide="id-card" style="width:18px; height:18px;"></i>
                        Rincian Data Keanggotaan
                    </h2>
                    <span style="font-size:0.76rem; color:#64748B;">Data Induk Jemaat</span>
                </div>

                <table class="info-table">
                    <tr>
                        <th>Nama Lengkap</th>
                        <td>{{ $jemaatData->nama ?? $user->nama ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Wilayah Sektor</th>
                        <td>{{ $namaSektor }}</td>
                    </tr>
                    <tr>
                        <th>NIK KTP</th>
                        <td><x-masked-nik :nik="$jemaatData->nik ?? null" /></td>
                    </tr>
                    <tr>
                        <th>Alamat Email</th>
                        <td>{{ $user->email ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Status Keanggotaan</th>
                        <td>
                            <span style="color: {{ $isAktif ? '#15803D' : ($isDitolak ? '#B91C1C' : '#B45309') }};">
                                {{ ucfirst($jemaatData->status_keanggotaan ?? $user->status_akun ?? 'Aktif') }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Tanggal Pendaftaran</th>
                        <td>{{ $tglDaftar ? \Carbon\Carbon::parse($tglDaftar)->translatedFormat('d F Y') : '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- Kolom Kanan: Keterangan Status & Akses Cepat Layanan --}}
        <div class="status-card">
            <div>
                <div class="status-card-header">
                    <h2 class="status-card-title">
                        <i data-lucide="shield-check" style="width:18px; height:18px;"></i>
                        Keterangan &amp; Layanan
                    </h2>
                </div>

                @if($isAktif)
                    <div class="notice-box aktif">
                        <strong>Selamat, Akun Anda Telah Aktif!</strong>
                        Pendaftaran akun Anda telah terverifikasi dengan data induk jemaat GKI Betlehem. Seluruh layanan mandiri jemaat kini dapat digunakan sepenuhnya.
                    </div>
                @elseif($isDitolak)
                    <div class="notice-box ditolak">
                        <strong>Pendaftaran Memerlukan Perbaikan</strong>
                        {{ $user->alasan_penolakan ?? 'Silakan hubungi Sekretariat PHMJ GKI Betlehem DOK II untuk pembaruan data induk Anda.' }}
                    </div>
                @else
                    <div class="notice-box menunggu">
                        <strong>Sedang Dalam Proses Verifikasi</strong>
                        Data pendaftaran Anda sedang diperiksa oleh Sekretariat GKI Betlehem. Anda akan menerima notifikasi setelah akun diaktifkan.
                    </div>
                @endif
            </div>

            @if($isAktif)
                <div class="quick-links">
                    <a href="{{ route('jemaat.sakramen.index') }}" wire:navigate class="quick-link-btn">
                        <span>Pengajuan Sakramen (Baptis / Sidi)</span>
                        <i data-lucide="arrow-right" style="width:16px; height:16px; color:#8C643E;"></i>
                    </a>
                    <a href="{{ route('jemaat.surat-keterangan.index') }}" wire:navigate class="quick-link-btn">
                        <span>Pengajuan Surat Keterangan</span>
                        <i data-lucide="arrow-right" style="width:16px; height:16px; color:#8C643E;"></i>
                    </a>
                    <a href="{{ route('jemaat.kegiatan.index') }}" wire:navigate class="quick-link-btn">
                        <span>Kegiatan &amp; Pelayanan Gereja</span>
                        <i data-lucide="arrow-right" style="width:16px; height:16px; color:#8C643E;"></i>
                    </a>
                    <a href="{{ route('jemaat.profil.index') }}" wire:navigate class="quick-link-btn">
                        <span>Profil &amp; Ubah Password Akun</span>
                        <i data-lucide="arrow-right" style="width:16px; height:16px; color:#8C643E;"></i>
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
