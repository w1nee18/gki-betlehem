@extends('layouts.app')

@section('title', 'Jenis Pelayanan - GKI Betlehem')

@section('content')
    <section class="hero hero-small">
        <div class="hero-content">
            <h1 class="hero-title">Pelayanan Gereja</h1>
            <p class="hero-subtitle">Melayani Tuhan dan Sesama</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="grid-cols-2">
                <div class="service-card" style="text-align: left;">
                    <h3 class="service-title">Pastoral Konseling</h3>
                    <p class="service-text">
                        Pelayanan percakapan pastoral bagi jemaat yang membutuhkan bimbingan rohani, penguatan, dan doa.
                        Tersedia setiap hari kerja (Selasa - Sabtu) di Kantor Gereja, atau dengan perjanjian.
                    </p>
                </div>

                <div class="service-card" style="text-align: left;">
                    <h3 class="service-title">Pelayanan Diakonia</h3>
                    <p class="service-text">
                        Pelayanan kasih bagi jemaat yang sakit, berduka, janda, duda, dan anak yatim piatu.
                        Termasuk kunjungan rumah sakit dan bantuan sosial.
                    </p>
                </div>

                <div class="service-card" style="text-align: left;">
                    <h3 class="service-title">Pemberkatan Nikah</h3>
                    <p class="service-text">
                        Melayani pemberkatan nikah bagi anggota sidi jemaat. Pendaftaran dilakukan minimal 3 bulan sebelum
                        hari pernikahan untuk mengikuti katekisasi pra-nikah.
                    </p>
                </div>

                <div class="service-card" style="text-align: left;">
                    <h3 class="service-title">Pelayanan Kedukaan</h3>
                    <p class="service-text">
                        Gereja siap melayani ibadah penghiburan dan pemakaman bagi keluarga jemaat yang berduka. Harap
                        segera menghubungi Koordinator Sektor atau Kantor Gereja.
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection