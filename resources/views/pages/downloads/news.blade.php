@extends('layouts.app')

@section('title', 'Warta Jemaat - GKI Betlehem')

@section('content')
    <section class="hero hero-small">
        <div class="hero-content">
            <h1 class="hero-title">Warta Jemaat</h1>
            <p class="hero-subtitle">Informasi Pelayanan dan Keuangan Minggu Ini</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="card-grid">
                <!-- Warta Item -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Warta Minggu, 12 Januari 2025</h3>
                    </div>
                    <div class="card-body">
                        <p class="card-text">
                            Silahkan unduh warta jemaat edisi minggu ini untuk mengetahui jadwal pelayanan sepekan, laporan
                            keuangan, dan berita keluarga jemaat.
                        </p>
                        <a href="#" class="btn btn-primary" style="margin-top: 1rem;">Download PDF</a>
                    </div>
                </div>

                <!-- Warta Item -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Warta Minggu, 05 Januari 2025</h3>
                    </div>
                    <div class="card-body">
                        <p class="card-text">
                            Warta jemaat edisi awal tahun baru. Program kerja tahunan dan rencana anggaran.
                        </p>
                        <a href="#" class="btn btn-secondary" style="margin-top: 1rem;">Download PDF</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection