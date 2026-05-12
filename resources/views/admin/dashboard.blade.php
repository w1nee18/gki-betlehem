@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

    {{-- Welcome Header --}}
    <div class="dash-welcome">
        <div class="dash-welcome-left">
            <div class="dash-welcome-greeting">Selamat Datang 👋</div>
            <h2 class="dash-welcome-name">{{ auth()->user()->nama }}</h2>
            <p class="dash-welcome-sub">
                <i class="fas fa-circle" style="color:#22c55e; font-size:0.5rem; vertical-align:middle;"></i>
                {{ Auth::user()->role->nama_role }} &mdash;
                {{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}
            </p>
        </div>
        <div class="dash-welcome-right">
            <div class="dash-time-badge">
                <i class="fas fa-clock"></i>
                <span id="liveTime">--:--:-- WIT</span>
            </div>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="dash-stats-grid">

        <div class="dash-stat-card">
            <div class="dash-stat-icon" style="background:#eff6ff; color:#3b82f6;">
                <i class="fas fa-users"></i>
            </div>
            <div class="dash-stat-body">
                <div class="dash-stat-label">Total Pengguna</div>
                <div class="dash-stat-value">{{ number_format($statistik['total_users']) }}</div>
            </div>
            <div class="dash-stat-trend up">
                <i class="fas fa-arrow-up"></i>
            </div>
        </div>

        <div class="dash-stat-card">
            <div class="dash-stat-icon" style="background:#f0fdf4; color:#22c55e;">
                <i class="fas fa-newspaper"></i>
            </div>
            <div class="dash-stat-body">
                <div class="dash-stat-label">Publikasi Konten</div>
                <div class="dash-stat-value">{{ number_format($statistik['total_konten']) }}</div>
            </div>
            <div class="dash-stat-trend up">
                <i class="fas fa-arrow-up"></i>
            </div>
        </div>

        <div class="dash-stat-card">
            <div class="dash-stat-icon" style="background:#fff7ed; color:#f97316;">
                <i class="fas fa-place-of-worship"></i>
            </div>
            <div class="dash-stat-body">
                <div class="dash-stat-label">Jadwal Kebaktian</div>
                <div class="dash-stat-value">{{ number_format($statistik['total_kebaktian']) }}</div>
            </div>
            <div class="dash-stat-trend neutral">
                <i class="fas fa-minus"></i>
            </div>
        </div>

        <div class="dash-stat-card">
            <div class="dash-stat-icon" style="background:#faf5ff; color:#a855f7;">
                <i class="fas fa-id-card-alt"></i>
            </div>
            <div class="dash-stat-body">
                <div class="dash-stat-label">Anggota PHMJ</div>
                <div class="dash-stat-value">{{ number_format($statistik['total_phmj']) }}</div>
            </div>
            <div class="dash-stat-trend neutral">
                <i class="fas fa-minus"></i>
            </div>
        </div>

    </div>

    {{-- Content Row --}}
    <div class="dash-content-grid">

        {{-- Konten Terbaru --}}
        <div class="dash-panel">
            <div class="dash-panel-header">
                <div class="dash-panel-title">
                    <div class="dash-panel-icon" style="background:#f0fdf4; color:#22c55e;">
                        <i class="fas fa-newspaper"></i>
                    </div>
                    <div>
                        <div class="dash-panel-name">Konten Terbaru</div>
                        <div class="dash-panel-sub">5 publikasi terakhir</div>
                    </div>
                </div>
                <a href="{{ route('admin.konten.index') }}" class="dash-panel-link">
                    Lihat Semua <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            @if($kontenTerbaru->count() > 0)
                <div class="dash-list">
                    @foreach($kontenTerbaru as $konten)
                        <div class="dash-list-item">
                            <div class="dash-list-icon-dot"
                                style="{{ $konten->status == 'aktif' || $konten->status == 'publish' ? 'background:#22c55e;' : 'background:#f59e0b;' }}">
                            </div>
                            <div class="dash-list-content">
                                <div class="dash-list-title">{{ Str::limit($konten->judul_konten, 45) }}</div>
                                <div class="dash-list-meta">
                                    <span class="dash-chip">{{ $konten->jenis_konten }}</span>
                                    <span><i class="far fa-calendar-alt"></i>
                                        {{ \Carbon\Carbon::parse($konten->tanggal_konten)->format('d M Y') }}</span>
                                </div>
                            </div>
                            <span
                                class="dash-status-badge {{ $konten->status == 'aktif' || $konten->status == 'publish' ? 'published' : 'draft' }}">
                                {{ ucfirst($konten->status) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="dash-empty">
                    <i class="fas fa-inbox"></i>
                    <p>Belum ada konten publikasi.</p>
                </div>
            @endif
        </div>

        {{-- Kebaktian Mendatang --}}
        <div class="dash-panel">
            <div class="dash-panel-header">
                <div class="dash-panel-title">
                    <div class="dash-panel-icon" style="background:#fff7ed; color:#f97316;">
                        <i class="fas fa-pray"></i>
                    </div>
                    <div>
                        <div class="dash-panel-name">Jadwal Kebaktian</div>
                        <div class="dash-panel-sub">Kebaktian terbaru</div>
                    </div>
                </div>
                <a href="{{ route('admin.kebaktian.index') }}" class="dash-panel-link">
                    Kelola <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            @if($kebaktianTerdekat->count() > 0)
                <div class="dash-list">
                    @foreach($kebaktianTerdekat as $ibadah)
                        <div class="dash-list-item dash-list-item--schedule">
                            <div class="dash-date-pill">
                                <span
                                    class="dash-date-day">{{ \Carbon\Carbon::parse($ibadah->tanggal_kebaktian)->format('d') }}</span>
                                <span
                                    class="dash-date-month">{{ \Carbon\Carbon::parse($ibadah->tanggal_kebaktian)->format('M') }}</span>
                            </div>
                            <div class="dash-list-content">
                                <div class="dash-list-title">{{ $ibadah->kategorial->nama_kategorial ?? 'Ibadah Umum' }}</div>
                                <div class="dash-list-meta">
                                    <span><i class="fas fa-map-marker-alt"></i> {{ $ibadah->tempat_kebaktian }}</span>
                                    @if($ibadah->sektor)
                                        <span class="dash-chip">{{ $ibadah->sektor }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="dash-empty">
                    <i class="fas fa-calendar-times"></i>
                    <p>Belum ada jadwal kebaktian.</p>
                </div>
            @endif
        </div>

    </div>

    {{-- Quick Actions --}}
    <div class="dash-quickactions">
        <div class="dash-qa-header">
            <i class="fas fa-bolt"></i>
            Aksi Cepat
        </div>
        <div class="dash-qa-grid">
            @if(Auth::user()->role->nama_role === 'Sekretaris')
                <a href="{{ route('admin.kebaktian.index') }}" class="dash-qa-btn">
                    <i class="fas fa-plus-circle"></i>
                    <span>Tambah Kebaktian</span>
                </a>
                <a href="{{ route('admin.konten.index') }}" class="dash-qa-btn">
                    <i class="fas fa-edit"></i>
                    <span>Buat Konten</span>
                </a>
                <a href="{{ route('admin.phmj.index') }}" class="dash-qa-btn">
                    <i class="fas fa-id-badge"></i>
                    <span>Data PHMJ</span>
                </a>
            @endif
            @if(Auth::user()->role->nama_role === 'Admin')
                <a href="{{ route('admin.user.index') }}" class="dash-qa-btn">
                    <i class="fas fa-user-cog"></i>
                    <span>Manajemen User</span>
                </a>
            @endif
            <a href="{{ route('home') }}" class="dash-qa-btn" target="_blank">
                <i class="fas fa-external-link-alt"></i>
                <span>Lihat Website</span>
            </a>
        </div>
    </div>
    <script>
        // Live clock
        function updateTime() {
            const now = new Date();
            const options = { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false };
            document.getElementById('liveTime').textContent = now.toLocaleTimeString('id-ID', options) + ' WIT';
        }
        updateTime();
        setInterval(updateTime, 1000);
    </script>

@endsection