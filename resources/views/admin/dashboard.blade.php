@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

    {{-- 1. Header & Greeting Row --}}
    <div class="dash-header-row">
        <div>
            <h2 class="dash-greeting-title"><span>Welcome,</span> {{ auth()->user()->nama }}!</h2>
        </div>
        <div class="dash-header-meta">
            <div class="dash-date-pill-modern">
                <i data-lucide="calendar-days"></i>
                <span>{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</span>
            </div>
        </div>
    </div>

    {{-- 2. 4-Column Stats Grid (Disesuaikan per role) --}}
    <div class="saas-stats-grid">
        @if($userRole === 'Bendahara')
            <div class="saas-stat-card">
                <div class="saas-icon-box" style="background: #d1fae5; color: #059669;">
                    <i data-lucide="arrow-down-left"></i>
                </div>
                <div class="saas-stat-info">
                    <span class="saas-stat-label">Total Pemasukan Kas</span>
                    <span class="saas-stat-value" style="font-size: 1.1rem; color: #059669;">Rp {{ number_format($statistik['total_pemasukan'], 0, ',', '.') }}</span>
                </div>
            </div>
            <div class="saas-stat-card">
                <div class="saas-icon-box" style="background: #fee2e2; color: #dc2626;">
                    <i data-lucide="arrow-up-right"></i>
                </div>
                <div class="saas-stat-info">
                    <span class="saas-stat-label">Total Pengeluaran Kas</span>
                    <span class="saas-stat-value" style="font-size: 1.1rem; color: #dc2626;">Rp {{ number_format($statistik['total_pengeluaran'], 0, ',', '.') }}</span>
                </div>
            </div>
            <div class="saas-stat-card">
                <div class="saas-icon-box" style="background: #fef3c7; color: #8C643E;">
                    <i data-lucide="wallet"></i>
                </div>
                <div class="saas-stat-info">
                    <span class="saas-stat-label">Saldo Bersih Kas</span>
                    <span class="saas-stat-value" style="font-size: 1.1rem; color: #8C643E;">Rp {{ number_format($statistik['saldo_kas'], 0, ',', '.') }}</span>
                </div>
            </div>
            <div class="saas-stat-card">
                <div class="saas-icon-box" style="background: #e0e7ff; color: #4338ca;">
                    <i data-lucide="receipt"></i>
                </div>
                <div class="saas-stat-info">
                    <span class="saas-stat-label">Kategori Pos</span>
                    <span class="saas-stat-value">{{ \App\Models\KategoriKeuangan::count() }} Pos</span>
                </div>
            </div>

        @elseif($userRole === 'Admin')
            <div class="saas-stat-card">
                <div class="saas-icon-box users-bg">
                    <i data-lucide="users"></i>
                </div>
                <div class="saas-stat-info">
                    <span class="saas-stat-label">Total Akun Pengguna</span>
                    <span class="saas-stat-value">{{ number_format($statistik['total_users']) }}</span>
                </div>
            </div>
            <div class="saas-stat-card">
                <div class="saas-icon-box" style="background: #e0e7ff; color: #4338ca;">
                    <i data-lucide="shield"></i>
                </div>
                <div class="saas-stat-info">
                    <span class="saas-stat-label">Role Akses Sistem</span>
                    <span class="saas-stat-value">{{ \App\Models\Role::count() }} Role</span>
                </div>
            </div>
            <div class="saas-stat-card">
                <div class="saas-icon-box" style="background: #fef3c7; color: #8C643E;">
                    <i data-lucide="package"></i>
                </div>
                <div class="saas-stat-info">
                    <span class="saas-stat-label">Inventaris Barang</span>
                    <span class="saas-stat-value">{{ number_format($statistik['total_inventaris']) }} Unit</span>
                </div>
            </div>
            <div class="saas-stat-card">
                <div class="saas-icon-box" style="background: #dbeafe; color: #2563eb;">
                    <i data-lucide="boxes"></i>
                </div>
                <div class="saas-stat-info">
                    <span class="saas-stat-label">Kategori Inventaris</span>
                    <span class="saas-stat-value">{{ \App\Models\KategoriInventaris::count() }} Kategori</span>
                </div>
            </div>

        @elseif($userRole === 'Jemaat')
            <div class="saas-stat-card">
                <div class="saas-icon-box" style="background: #d1fae5; color: #059669;">
                    <i data-lucide="badge-check"></i>
                </div>
                <div class="saas-stat-info">
                    <span class="saas-stat-label">Status Keanggotaan</span>
                    <span class="saas-stat-value" style="font-size: 1rem; color: #059669;">{{ Auth::user()->jemaat?->status_keanggotaan ?? 'Aktif' }}</span>
                </div>
            </div>
            <div class="saas-stat-card">
                <div class="saas-icon-box" style="background: #fef3c7; color: #8C643E;">
                    <i data-lucide="file-check-2"></i>
                </div>
                <div class="saas-stat-info">
                    <span class="saas-stat-label">Pengajuan Sakramen</span>
                    <span class="saas-stat-value">{{ $statistik['jemaat_sakramen'] ?? 0 }} Berkas</span>
                </div>
            </div>
            <div class="saas-stat-card">
                <div class="saas-icon-box" style="background: #dbeafe; color: #2563eb;">
                    <i data-lucide="calendar-check"></i>
                </div>
                <div class="saas-stat-info">
                    <span class="saas-stat-label">Event Diikuti</span>
                    <span class="saas-stat-value">{{ $statistik['jemaat_event'] ?? 0 }} Kegiatan</span>
                </div>
            </div>
            <div class="saas-stat-card">
                <div class="saas-icon-box" style="background: #ede9fe; color: #7c3aed;">
                    <i data-lucide="heart-handshake"></i>
                </div>
                <div class="saas-stat-info">
                    <span class="saas-stat-label">Pokok Doa Terkirim</span>
                    <span class="saas-stat-value">{{ $statistik['jemaat_doa'] ?? 0 }} Pokok</span>
                </div>
            </div>

        @else {{-- Default Sekretaris --}}
            <div class="saas-stat-card">
                <div class="saas-icon-box users-bg">
                    <i data-lucide="user-check"></i>
                </div>
                <div class="saas-stat-info">
                    <span class="saas-stat-label">Total Data Jemaat</span>
                    <span class="saas-stat-value">{{ number_format($statistik['total_jemaat']) }}</span>
                </div>
            </div>
            <div class="saas-stat-card">
                <div class="saas-icon-box" style="background: #fef3c7; color: #d97706;">
                    <i data-lucide="file-check-2"></i>
                </div>
                <div class="saas-stat-info">
                    <span class="saas-stat-label">Sakramen Menunggu</span>
                    <span class="saas-stat-value">{{ number_format($statistik['total_sakramen']) }}</span>
                </div>
            </div>
            <div class="saas-stat-card">
                <div class="saas-icon-box" style="background: #dbeafe; color: #2563eb;">
                    <i data-lucide="calendar-check"></i>
                </div>
                <div class="saas-stat-info">
                    <span class="saas-stat-label">Event Berjalan</span>
                    <span class="saas-stat-value">{{ number_format($statistik['total_event']) }}</span>
                </div>
            </div>
            <div class="saas-stat-card">
                <div class="saas-icon-box" style="background: #fee2e2; color: #dc2626;">
                    <i data-lucide="heart-handshake"></i>
                </div>
                <div class="saas-stat-info">
                    <span class="saas-stat-label">Permohonan Doa Baru</span>
                    <span class="saas-stat-value">{{ number_format($statistik['total_doa']) }}</span>
                </div>
            </div>
        @endif
    </div>

    {{-- 3. Main Split Layout --}}
    <div class="saas-main-grid">
        
        {{-- LEFT COLUMN: Recent Publications --}}
        <div class="saas-panel-card">
            <div class="saas-panel-header">
                <div class="saas-panel-title-wrapper">
                    <div class="saas-panel-header-icon">
                        <i data-lucide="newspaper"></i>
                    </div>
                    <div>
                        <h3 class="saas-panel-title">Konten Terbaru</h3>
                        <p class="saas-panel-subtitle">5 publikasi terakhir yang ditambahkan</p>
                    </div>
                </div>
                <a href="{{ route('admin.konten.index') }}" class="saas-panel-action-btn">
                    Lihat Semua <i data-lucide="arrow-right"></i>
                </a>
            </div>

            @if($kontenTerbaru->count() > 0)
                <div class="saas-list-container">
                    @foreach($kontenTerbaru as $konten)
                        <div class="saas-list-row">
                            <div class="saas-dot-wrapper">
                                <div class="saas-list-dot" id="dot-konten-{{ $konten->id }}"
                                    style="{{ $konten->status == 'aktif' || $konten->status == 'publish' ? 'background-color:#10B981;' : 'background-color:#F59E0B;' }}">
                                </div>
                            </div>
                            
                            <div class="saas-list-content-wrapper">
                                <div class="saas-list-title" title="{{ $konten->judul_konten }}">{{ $konten->judul_konten }}</div>
                                <div class="saas-list-meta-info">
                                    <span class="saas-chip-pill">{{ $konten->jenis_konten }}</span>
                                    <span>
                                        <i data-lucide="calendar-days"></i>
                                        {{ \Carbon\Carbon::parse($konten->tanggal_konten)->format('d M Y') }}
                                    </span>
                                </div>
                            </div>
                            
                            @if(auth()->user()->role->nama_role === 'Sekretaris')
                                <select class="dash-status-select {{ $konten->status == 'aktif' || $konten->status == 'publish' ? 'published' : 'draft' }}" 
                                        onchange="window.updateDashboardKontenStatus(this, {{ $konten->id }})"
                                        data-url="{{ route('admin.konten.updateStatus', $konten->id) }}"
                                        data-original-val="{{ $konten->status == 'aktif' || $konten->status == 'publish' ? 'publish' : 'draft' }}">
                                    <option value="draft" {{ $konten->status == 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="publish" {{ $konten->status == 'publish' || $konten->status == 'aktif' ? 'selected' : '' }}>Publish</option>
                                </select>
                            @else
                                <span class="dash-status-badge {{ $konten->status == 'aktif' || $konten->status == 'publish' ? 'published' : 'draft' }}">
                                    {{ $konten->status == 'aktif' || $konten->status == 'publish' ? 'Published' : 'Draft' }}
                                </span>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="saas-empty-state">
                    <i data-lucide="inbox"></i>
                    <p>Belum ada konten publikasi.</p>
                </div>
            @endif
        </div>

        {{-- RIGHT COLUMN: Upcoming Worship Schedules --}}
        <div class="saas-panel-card">
            
            {{-- Upcoming Worship Panel --}}
            <div class="saas-panel-header">
                <div class="saas-panel-title-wrapper">
                    <div class="saas-panel-header-icon">
                        <i data-lucide="calendar-days"></i>
                    </div>
                    <div>
                        <h3 class="saas-panel-title">Kebaktian Terbaru</h3>
                        <p class="saas-panel-subtitle">Jadwal kebaktian terdekat</p>
                    </div>
                </div>
                <a href="{{ route('admin.kebaktian.index') }}" class="saas-panel-action-btn">
                    Kelola <i data-lucide="arrow-right"></i>
                </a>
            </div>

            @if($kebaktianTerdekat->count() > 0)
                <div class="saas-list-container">
                    @foreach($kebaktianTerdekat as $ibadah)
                        <div class="saas-list-row">
                            <div class="saas-date-badge-pill">
                                <span class="saas-date-day">{{ \Carbon\Carbon::parse($ibadah->tanggal_kebaktian)->format('d') }}</span>
                                <span class="saas-date-month">{{ \Carbon\Carbon::parse($ibadah->tanggal_kebaktian)->format('M') }}</span>
                            </div>
                            
                            <div class="saas-list-content-wrapper">
                                <div class="saas-list-title" style="font-size: 0.9rem; margin-bottom: 4px;">
                                    {{ $ibadah->kategorial->nama_kategorial ?? 'Ibadah Umum' }}
                                </div>
                                <div class="saas-list-meta-info" style="font-size: 0.74rem; gap: 12px;">
                                    <span>
                                        <i data-lucide="map-pin"></i> 
                                        {{ Str::limit($ibadah->tempat_kebaktian, 20) }}
                                    </span>
                                    @if($ibadah->sektor)
                                        <span class="saas-chip-pill" style="font-size: 0.65rem; padding: 2px 8px;">
                                            {{ is_object($ibadah->sektor) ? ($ibadah->sektor->nama_wilayah ?? '-') : $ibadah->sektor }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="saas-empty-state">
                    <i data-lucide="calendar-x"></i>
                    <p>Belum ada jadwal kebaktian.</p>
                </div>
            @endif
        </div>
        
    </div>

    @push('scripts')
        <script src="{{ asset('js/admin/dashboard.js') }}?v={{ time() }}"></script>
    @endpush
@endsection