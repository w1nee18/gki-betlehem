@extends('layouts.app')

@section('title', 'Katekisasi - GKI Betlehem')

@section('content')
    <section class="hero hero-small">
        <div class="hero-content">
            <h1 class="hero-title">Katekisasi</h1>
            <p class="hero-subtitle">Mempersiapkan Diri Menerima Tanggung Jawab Iman</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="doc-content">
                <div class="doc-item">
                    <h3 class="doc-heading">Jadwal Kelas Katekisasi</h3>
                    <p class="doc-text">
                        Kelas Katekisasi Reguler dilaksanakan setiap hari <strong>Minggu, pukul 11:00 WIT</strong> (setelah
                        Ibadah Kedua) bertempat di Ruang Kelas Sekolah Minggu.
                    </p>
                </div>

                <div class="doc-item">
                    <h3 class="doc-heading">Syarat Pendaftaran</h3>
                    <ul class="doc-list">
                        <li>Berusia minimal 16 tahun.</li>
                        <li>Membawa fotokopi Surat Baptis Anak.</li>
                        <li>Membawa surat pengantar dari koordinator sektor/rayon.</li>
                        <li>Mengisi formulir pendaftaran yang tersedia di kantor gereja atau <a
                                href="{{ route('downloads.form') }}">unduh disini</a>.</li>
                    </ul>
                </div>

                <div class="doc-item">
                    <h3 class="doc-heading">Materi Pembelajaran</h3>
                    <p class="doc-text">
                        Peserta katekisasi akan dibimbing untuk memahami dasar-dasar iman Kristen, sejarah gereja, tata
                        gereja GKI Di Tanah Papua, dan pemahaman Alkitab. Masa bimbingan berlangsung selama kurang lebih
                        9-12 bulan sebelum diteguhkan sebagai anggota sidi jemaat.
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection