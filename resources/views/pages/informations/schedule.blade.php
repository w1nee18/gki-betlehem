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
            <div class="grid-cols-2">
                <!-- Sunday Service -->
                <div class="card">
                    <h3 class="card-title">Ibadah Minggu</h3>
                    <ul style="list-style: none; padding: 0;">
                        <li style="padding: 10px 0; border-bottom: 1px solid var(--bg-medium);">
                            <strong>Pukul 07:00 WIT</strong> - Ibadah Umum I (Bahasa Indonesia)
                        </li>
                        <li style="padding: 10px 0; border-bottom: 1px solid var(--bg-medium);">
                            <strong>Pukul 09:30 WIT</strong> - Ibadah Umum II (Bahasa Indonesia)
                        </li>
                        <li style="padding: 10px 0;">
                            <strong>Pukul 17:00 WIT</strong> - Ibadah Umum III (Bahasa Indonesia)
                        </li>
                    </ul>
                </div>

                <!-- Categorical Service -->
                <div class="card">
                    <h3 class="card-title">Ibadah Unsur</h3>
                    <ul style="list-style: none; padding: 0;">
                        <li style="padding: 10px 0; border-bottom: 1px solid var(--bg-medium);">
                            <strong>Sekolah Minggu (PAR)</strong> <br> Minggu, 07:00 & 09:30 WIT di Gedung Sekolah Minggu
                        </li>
                        <li style="padding: 10px 0; border-bottom: 1px solid var(--bg-medium);">
                            <strong>Persekutuan Wanita (PW)</strong> <br> Selasa, 16:00 WIT di Gedung Gereja
                        </li>
                        <li style="padding: 10px 0; border-bottom: 1px solid var(--bg-medium);">
                            <strong>Persekutuan Kaum Bapak (PKB)</strong> <br> Jumat, 18:00 WIT di Rumah Warga (Bergilir)
                        </li>
                        <li style="padding: 10px 0;">
                            <strong>Persekutuan Anggota Muda (PAM)</strong> <br> Sabtu, 17:00 WIT di Gedung Gereja
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
@endsection