@extends('layouts.app')

@section('title', 'Pelayanan Kategorial - GKI Betlehem')

@section('content')
    <section class="hero hero-small">
        <div class="hero-content">
            <h1 class="hero-title">Pelayanan Kategorial</h1>
            <p class="hero-subtitle">Wadah Persekutuan Sesuai Kategori Usia dan Peran</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="grid-cols-2">
                <!-- PAR -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Persekutuan Anak & Remaja (PAR)</h3>
                    </div>
                    <div class="card-body">
                        <p class="card-text">
                            Membina iman anak-anak mulai dari usia balita hingga remaja (kelas Alkitab).
                            Kegiatan meliputi Sekolah Minggu Ceria, Panggung Boneka, dan Ibadah Padang.
                        </p>
                    </div>
                </div>

                <!-- PAM -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Persekutuan Anggota Muda (PAM)</h3>
                    </div>
                    <div class="card-body">
                        <p class="card-text">
                            Wadah bagi pemuda dan pemudi gereja untuk bertumbuh, berekspresi, dan melayani.
                            Program mencakup Ibadah Kreatif, Retreat, Olahraga, dan Seni Musik.
                        </p>
                    </div>
                </div>

                <!-- PW -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Persekutuan Wanita (PW)</h3>
                    </div>
                    <div class="card-body">
                        <p class="card-text">
                            Kaum ibu yang setia berdoa dan melayani. Fokus pada pembinaan keluarga kristen, keterampilan,
                            dan diakonia.
                        </p>
                    </div>
                </div>

                <!-- PKB -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Persekutuan Kaum Bapak (PKB)</h3>
                    </div>
                    <div class="card-body">
                        <p class="card-text">
                            Kepala keluarga yang menjadi imam di tengah keluarga dan masyarakat.
                            Aktif dalam Ibadah Sektor, Vocal Group, dan Kerja Bakti Gereja.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection