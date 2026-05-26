@extends('layouts.app')

@section('title', 'Jadwal Ibadah - GKI Betlehem')

@section('content')
    <section class="hero hero-small">
        <div class="hero-content">
            <h1 class="hero-title">Jadwal Ibadah</h1>
            <p class="hero-subtitle">Mari Bersekutu dan Memuji Tuhan Bersama Kami</p>
        </div>
    </section>

    <section class="section">
        <div class="container">

            <!-- ===== IBADAH MINGGU (STATIS) ===== -->
            <div class="schedule-section-header">
                <h2 class="schedule-section-title">Ibadah Minggu</h2>
            </div>

            <div class="schedule-grid-3">
                <div class="schedule-card">
                    <h3 class="schedule-card-title">Ibadah Sekolah Minggu</h3>
                    <div class="schedule-card-time">07:00 WIT</div>
                    <div class="schedule-card-location">Ruang Utama Lantai 2</div>
                </div>
                <div class="schedule-card">
                    <h3 class="schedule-card-title">Ibadah Minggu Gabungan</h3>
                    <div class="schedule-card-time">09:00 WIT</div>
                    <div class="schedule-card-location">Ruang Utama Gereja</div>
                </div>
                <div class="schedule-card">
                    <h3 class="schedule-card-title">Ibadah Minggu Gabungan</h3>
                    <div class="schedule-card-time">16:00 WIT</div>
                    <div class="schedule-card-location">Ruang Utama Gereja</div>
                </div>
            </div>


            <!-- ===== IBADAH KATEGORIAL PER SEKTOR ===== -->
            <div class="schedule-section-header large" style="margin-top: 5rem;">
                <h2 class="schedule-section-title">Ibadah Pelayanan Kategorial Per Sektor</h2>
                <p class="schedule-section-desc">Jadwal persekutuan kategorial tingkat sektor yang diadakan secara rutin.
                    Pastikan untuk mencatat jadwal pelayanan Anda.</p>
            </div>

            @if(empty($jadwalBySektor))
                <div class="schedule-empty-notice">
                    <i class="fas fa-calendar-times"></i>
                    <p>Jadwal kategorial sedang diperbarui. Silakan hubungi sekretariat gereja untuk informasi lebih lanjut.</p>
                </div>
            @else
                <div class="sector-list">
                    @foreach($jadwalBySektor as $sektorName => $katGroups)
                        <div class="sector-card">
                            <div class="sector-header">
                                <div class="sector-header-left">
                                    <div class="sector-header-info">
                                        <span class="sector-eyebrow">Wilayah Pelayanan</span>
                                        <h3 class="sector-title">Sektor {{ $sektorName }}</h3>
                                    </div>
                                </div>
                            </div>

                            <div class="sector-content">
                                <div class="sector-jadwal-grid">
                                    @foreach($katGroups as $namaKat => $items)
                                        <div class="sector-kat-group">
                                            <div class="sector-kat-label">
                                                <span class="sector-kat-dot"></span>
                                                {{ $namaKat }}
                                            </div>
                                            <div class="sector-kat-items">
                                                @foreach($items as $kb)
                                                    <div class="sector-kat-item">
                                                        <div class="sector-kat-date">
                                                            {{ \Carbon\Carbon::parse($kb->tanggal_kebaktian)->locale('id')->isoFormat('dddd, D MMMM Y') }}
                                                            — {{ \Carbon\Carbon::parse($kb->tanggal_kebaktian)->format('H:i') }} WIT
                                                        </div>
                                                        <div class="sector-kat-keluarga">
                                                            <i class="fas fa-home"></i>
                                                            <span class="sector-kat-keluarga-label">Keluarga:</span>
                                                            <span class="sector-kat-keluarga-name">{{ $kb->tempat_kebaktian }}</span>
                                                        </div>
                                                        @if($kb->deskripsi)
                                                            <div class="sector-kat-desc">{{ $kb->deskripsi }}</div>
                                                        @endif
                                                        @if($kb->petugasKebaktian->isNotEmpty())
                                                            <div class="sector-kat-petugas">
                                                                @foreach($kb->petugasKebaktian as $pt)
                                                                    <span class="jadwal-petugas-badge">
                                                                        {{ $pt->phmj->nama ?? $pt->nama_petugas }}
                                                                        @if($pt->pelayanan) — {{ $pt->pelayanan }} @endif
                                                                    </span>
                                                                @endforeach
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>


@endsection