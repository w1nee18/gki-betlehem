@extends('layouts.app')

@section('title', 'Koordinator Sektor - GKI Betlehem')

@section('content')
    <section class="hero hero-small">
        <div class="hero-content">
            <h1 class="hero-title">Koordinator Sektor</h1>
            <p class="hero-subtitle">Pelayanan Berbasis Wilayah Tempat Tinggal Jemaat</p>
        </div>
    </section>

    <section class="section coord-section">
        <div class="container">

            <!-- Intro -->
            <div class="coord-intro">
                <p class="coord-intro-text">
                    GKI Betlehem membagi wilayah pelayanan menjadi <strong>5 Sektor</strong> untuk memastikan setiap
                    warga jemaat mendapatkan pelayanan pastoral yang maksimal dan terjangkau di lingkungan
                    tempat tinggal masing-masing.
                </p>

            </div>

            <!-- Sector Cards -->
            <div class="coord-grid">

                @foreach($sektorList as $sektor)
                    <div class="coord-card">
                        <div class="coord-card-header">
                            <div class="coord-sector-badge">{{ $sektor->kategori_wilayah ?? 'Rayon' }}</div>
                        </div>
                        <h3 class="coord-sector-name">{{ $sektor->nama_wilayah }}</h3>
                        @if($sektor->deskripsi)
                            <p class="coord-sector-desc">{{ $sektor->deskripsi }}</p>
                        @endif
                        <div class="coord-sector-footer">
                            <div class="coord-coordinator-label">
                                <i class="fas fa-user-tie"></i>
                                Koordinator Sektor
                            </div>
                            <div class="coord-coordinator-name">
                                @if($sektor->koordinator)
                                    {{ $sektor->koordinator->nama }}
                                @else
                                    <em style="color: #aaa;">Belum ditentukan</em>
                                @endif
                            </div>
                        </div>
                        <div class="coord-kategorial-chips">
                            <span class="coord-chip">PKB</span>
                            <span class="coord-chip">PW</span>
                            <span class="coord-chip">PAM</span>
                            <span class="coord-chip">KSP</span>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </section>
@endsection