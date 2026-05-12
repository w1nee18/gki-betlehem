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

                @php
                    $sectors = [
                        [
                            'number' => 'I',
                            'name' => 'Sikhem',
                            'color' => 'blue',
                            'icon' => 'fas fa-map-pin',
                            'desc' => 'Meliputi wilayah perumahan dan RT sekitar Sikhem dengan pelayanan kategorial aktif.'
                        ],
                        [
                            'number' => 'II',
                            'name' => 'Moria',
                            'color' => 'green',
                            'icon' => 'fas fa-map-pin',
                            'desc' => 'Wilayah Moria dengan komunitas jemaat yang aktif dalam setiap persekutuan.'
                        ],
                        [
                            'number' => 'III',
                            'name' => 'Galilea',
                            'color' => 'purple',
                            'icon' => 'fas fa-map-pin',
                            'desc' => 'Sektor Galilea mencakup lingkungan perumahan di kawasan barat kota.'
                        ],
                        [
                            'number' => 'IV',
                            'name' => 'Kalvari',
                            'color' => 'orange',
                            'icon' => 'fas fa-map-pin',
                            'desc' => 'Sektor Kalvari bertugas melayani jemaat di kawasan Kalvari dan sekitarnya.'
                        ],
                        [
                            'number' => 'V',
                            'name' => 'Betania',
                            'color' => 'teal',
                            'icon' => 'fas fa-map-pin',
                            'desc' => 'Sektor Betania meliputi wilayah timur dengan pelayanan berbasis keluarga.'
                        ],
                    ];
                @endphp

                @foreach($sectors as $sector)
                    <div class="coord-card coord-card--{{ $sector['color'] }}">
                        <div class="coord-card-header">
                            <div class="coord-sector-badge">Sektor {{ $sector['number'] }}</div>

                        </div>
                        <h3 class="coord-sector-name">{{ $sector['name'] }}</h3>
                        <p class="coord-sector-desc">{{ $sector['desc'] }}</p>
                        <div class="coord-sector-footer">
                            <div class="coord-coordinator-label">
                                <i class="fas fa-user-tie"></i>
                                Koordinator Sektor
                            </div>
                            <div class="coord-coordinator-name">Pnt. [Nama Koordinator]</div>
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