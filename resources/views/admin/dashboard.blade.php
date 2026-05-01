@extends('layouts.admin')

@section('title', 'Beranda Dashboard')

@section('content')
    <div class="dashboard-header">
        <h2 class="page-greeting">Selamat Datang, {{ auth()->user()->username }} 👋</h2>
        <p class="page-subtitle">Ini adalah ringkasan data sistem GKI Betlehem saat ini.</p>
    </div>

    <!-- Statistik Cards -->
    <div class="stats-grid">

        <!-- Card User -->
        <div class="stat-card">
            <div class="stat-icon blue">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-info">
                <p>Total Pengguna</p>
                <h3>{{ number_format($statistik['total_users']) }}</h3>
            </div>
        </div>

        <!-- Card Konten -->
        <div class="stat-card">
            <div class="stat-icon green">
                <i class="fas fa-newspaper"></i>
            </div>
            <div class="stat-info">
                <p>Publikasi Konten</p>
                <h3>{{ number_format($statistik['total_konten']) }}</h3>
            </div>
        </div>

        <!-- Card Kebaktian -->
        <div class="stat-card">
            <div class="stat-icon orange">
                <i class="fas fa-place-of-worship"></i>
            </div>
            <div class="stat-info">
                <p>Jadwal Kebaktian</p>
                <h3>{{ number_format($statistik['total_kebaktian']) }}</h3>
            </div>
        </div>

        <!-- Card PHMJ -->
        <div class="stat-card">
            <div class="stat-icon purple">
                <i class="fas fa-id-card-alt"></i>
            </div>
            <div class="stat-info">
                <p>Anggota PHMJ</p>
                <h3>{{ number_format($statistik['total_phmj']) }}</h3>
            </div>
        </div>

    </div>

    <!-- Data Tables / Lists Preview -->
    <div class="tables-grid">

        <!-- Konten Terbaru -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h3>Konten Publikasi Terbaru</h3>
                <a href="#" class="link-primary">Lihat Semua &rarr;</a>
            </div>

            @if($kontenTerbaru->count() > 0)
                <ul class="list-group">
                    @foreach($kontenTerbaru as $konten)
                        <li class="list-item">
                            <div class="item-content">
                                <h4>{{ $konten->judul_konten }}</h4>
                                <p class="item-meta">
                                    <span class="badge gray">{{ $konten->jenis_konten }}</span>
                                    <span><i class="far fa-calendar-alt"></i>
                                        {{ \Carbon\Carbon::parse($konten->tanggal_konten)->format('d M Y') }}</span>
                                </p>
                            </div>
                            <span
                                class="badge {{ $konten->status == 'aktif' || $konten->status == 'publish' ? 'green' : 'yellow' }}">
                                {{ ucfirst($konten->status) }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>Belum ada konten publikasi yang ditambahkan.</p>
                </div>
            @endif
        </div>

        <!-- Kebaktian Terdekat -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h3>Jadwal Kebaktian Mendatang</h3>
                <a href="#" class="link-primary">Kelola Jadwal &rarr;</a>
            </div>

            @if($kebaktianTerdekat->count() > 0)
                <ul class="list-group">
                    @foreach($kebaktianTerdekat as $ibadah)
                        <li class="list-item flex-start">
                            <div class="date-box">
                                <span class="day">{{ \Carbon\Carbon::parse($ibadah->tanggal_kebaktian)->format('d') }}</span>
                                <span class="month">{{ \Carbon\Carbon::parse($ibadah->tanggal_kebaktian)->format('M') }}</span>
                            </div>
                            <div class="item-content" style="flex:1;">
                                <h4>{{ $ibadah->kategorial->nama_kategorial ?? 'Umum' }}</h4>
                                <p class="item-meta">
                                    <i class="fas fa-map-marker-alt"></i>
                                    {{ $ibadah->tempat_kebaktian }}
                                    @if($ibadah->sektor) ({{ $ibadah->sektor }}) @endif
                                </p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="empty-state">
                    <i class="fas fa-calendar-times"></i>
                    <p>Belum ada jadwal kebaktian yang didaftarkan.</p>
                </div>
            @endif
        </div>

    </div>
@endsection