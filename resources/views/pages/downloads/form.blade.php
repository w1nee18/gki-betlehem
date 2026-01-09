@extends('layouts.app')

@section('title', 'Formulir - GKI Betlehem')

@section('content')
    <section class="hero hero-small">
        <div class="hero-content">
            <h1 class="hero-title">Formulir Gereja</h1>
            <p class="hero-subtitle">Unduh Formulir Pelayanan dan Administrasi</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="card-grid">

                <div class="service-card">
                    <h3 class="service-title">Formulir Pernikahan</h3>
                    <p class="service-text">Syarat dan formulir pendaftaran pemberkatan nikah.</p>
                    <a href="#" class="btn btn-primary" style="margin-top: 1rem;">Download</a>
                </div>

                <div class="service-card">
                    <h3 class="service-title">Formulir Baptisan</h3>
                    <p class="service-text">Pendaftaran Baptisan Kudus Anak dan Dewasa.</p>
                    <a href="#" class="btn btn-primary" style="margin-top: 1rem;">Download</a>
                </div>

                <div class="service-card">
                    <h3 class="service-title">Formulir Sidi</h3>
                    <p class="service-text">Pendaftaran Katekisasi dan Peneguhan Sidi.</p>
                    <a href="#" class="btn btn-primary" style="margin-top: 1rem;">Download</a>
                </div>

                <div class="service-card">
                    <h3 class="service-title">Formulir Atestasi</h3>
                    <p class="service-text">Formulir perpindahan keanggotaan jemaat (Atestasi Masuk/Keluar).</p>
                    <a href="#" class="btn btn-primary" style="margin-top: 1rem;">Download</a>
                </div>

            </div>
        </div>
    </section>
@endsection