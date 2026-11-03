<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - GKI Betlehem</title>
    <link rel="icon" type="image/png" href="{{ asset('images/gkiLogo.png') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @stack('styles')
    @livewireStyles
</head>

<body class="admin-body">

    <!-- Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="admin-sidebar-header">
            <img src="{{ asset('images/2.png') }}" alt="GKI Betlehem" class="admin-sidebar-logo">
            <button class="mobile-close-btn" id="closeSidebarBtn"><i class="fas fa-times"></i></button>
        </div>

        <nav class="admin-nav">
            {{-- ── Hitung indikator warning dot sidebar ─────────────────────────── --}}
            @php
                use App\Models\Jemaat as JemaatModel;
                use App\Models\SuratKeterangan as SuratModel;
                use App\Models\PengajuanSakramen as SakramenModel;
                use Carbon\Carbon;

                $sidebarUser     = Auth::user();
                $sidebarRole     = $sidebarUser->role->nama_role ?? '';

                // Warning dot untuk Sekretaris
                $dotSakramen     = false;
                $dotSurat        = false;
                $dotVerifikasi   = false;

                if ($sidebarRole === 'Sekretaris') {
                    // Dot Sakramen: pengajuan sakramen menunggu ATAU ada rekomendasi sakramen baru yang belum ditindaklanjuti
                    $hasPengajuanSakramen = SakramenModel::where('status', 'Menunggu Verifikasi')->exists();
                    $hasRekomendasiBaptis = JemaatModel::where('status_keanggotaan', 'Aktif')
                        ->where('status_baptis', false)
                        ->whereNull('tindak_lanjut_baptis')
                        ->whereDoesntHave('pengajuanSakramen', fn($q) => $q->where('jenis_sakramen', 'Baptis')->whereIn('status', ['Menunggu Verifikasi', 'Disetujui']))
                        ->exists();
                    $hasRekomendasiSidi   = JemaatModel::where('status_keanggotaan', 'Aktif')
                        ->where('status_baptis', true)
                        ->where('status_sidi', false)
                        ->whereNotNull('tanggal_lahir')
                        ->whereDate('tanggal_lahir', '<=', Carbon::now()->subYears(17)->toDateString())
                        ->whereNull('tindak_lanjut_sidi')
                        ->whereDoesntHave('pengajuanSakramen', fn($q) => $q->where('jenis_sakramen', 'Sidi')->whereIn('status', ['Menunggu Verifikasi', 'Disetujui']))
                        ->exists();

                    $dotSakramen   = $hasPengajuanSakramen || $hasRekomendasiBaptis || $hasRekomendasiSidi;
                    $dotSurat      = SuratModel::where('status', 'Menunggu')->exists();
                    $dotVerifikasi = JemaatModel::whereNotNull('id_user')
                        ->where(function ($q) {
                            $q->where('status_akun', 'Menunggu Verifikasi')
                              ->orWhere(function ($sub) {
                                  $sub->whereNull('status_akun')->where('status_keanggotaan', 'Menunggu Verifikasi');
                              });
                        })->exists();
                }

                // Warning dot untuk Jemaat (notifikasi belum dibaca)
                $dotJemaatStatus   = false;
                $dotJemaatSakramen = false;
                $dotJemaatSurat    = false;

                if ($sidebarRole === 'Jemaat') {
                    $unreadData = $sidebarUser->unreadNotifications->map(function ($n) {
                        return [
                            'url'   => $n->data['url'] ?? '',
                            'title' => $n->data['title'] ?? '',
                            'msg'   => $n->data['message'] ?? '',
                        ];
                    });

                    $dotJemaatStatus   = $unreadData->contains(fn($d) => str_contains($d['url'], 'status') || str_contains(strtolower($d['title']), 'verifikasi') || str_contains(strtolower($d['title']), 'keanggotaan'));
                    $dotJemaatSakramen = $unreadData->contains(fn($d) => str_contains($d['url'], 'sakramen') || str_contains(strtolower($d['title']), 'sakramen'));
                    $dotJemaatSurat    = $unreadData->contains(fn($d) => str_contains($d['url'], 'surat') || str_contains(strtolower($d['title']), 'surat'));
                }
            @endphp

            <a href="{{ route('admin.dashboard') }}" wire:navigate
                class="admin-menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i data-lucide="layout-dashboard"></i> Dashboard
            </a>

            {{-- Menu khusus Admin --}}
            @if(Auth::user()->role->nama_role === 'Admin')
                <div class="nav-label">Manajemen Akun</div>
                <a href="{{ route('admin.user.index') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('admin.user.*') ? 'active' : '' }}">
                    <i data-lucide="users"></i> Manajemen User
                </a>
                <a href="{{ route('admin.role.index') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('admin.role.*') ? 'active' : '' }}">
                    <i data-lucide="shield"></i> Role Akses
                </a>
            @endif

            {{-- Menu khusus Sekretaris --}}
            @if(Auth::user()->role->nama_role === 'Sekretaris')
                <div class="nav-label">Manajemen Utama</div>
                <a href="{{ route('admin.konten.index') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('admin.konten.*') ? 'active' : '' }}">
                    <i data-lucide="newspaper"></i> Publikasi Konten
                </a>
                <a href="{{ route('admin.kebaktian.index') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('admin.kebaktian.*') ? 'active' : '' }}">
                    <i data-lucide="calendar-days"></i> Jadwal Kebaktian
                </a>
                <a href="{{ route('admin.kategorial.index') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('admin.kategorial.*') ? 'active' : '' }}">
                    <i data-lucide="layers-3"></i> Kategorial
                </a>
                <a href="{{ route('admin.phmj.index') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('admin.phmj.*') ? 'active' : '' }}">
                    <i data-lucide="users"></i> Data PHMJ
                </a>
                <a href="{{ route('admin.phmj-jabatan.index') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('admin.phmj-jabatan.*') ? 'active' : '' }}">
                    <i data-lucide="briefcase"></i> Jabatan PHMJ
                </a>
                <a href="{{ route('admin.sektor.index') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('admin.sektor.*') ? 'active' : '' }}">
                    <i data-lucide="map-pin"></i> Data Sektor
                </a>
                <a href="{{ route('admin.jemaat.index') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('admin.jemaat.*') ? 'active' : '' }}">
                    <i data-lucide="user-check"></i> Data Jemaat
                </a>

                <div class="nav-label">Inventaris Gereja</div>
                <a href="{{ route('admin.inventaris.index') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('admin.inventaris.*') ? 'active' : '' }}">
                    <i data-lucide="package"></i> Data Inventaris
                </a>
                <a href="{{ route('admin.kategori-inventaris.index') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('admin.kategori-inventaris.*') ? 'active' : '' }}">
                    <i data-lucide="boxes"></i> Kategori Inventaris
                </a>

                <div class="nav-label">Pelayanan & Kegiatan</div>
                <a href="{{ route('admin.pengajuan-sakramen.index') }}" wire:navigate
                    class="admin-menu-link {{ (request()->routeIs('admin.pengajuan-sakramen.*') || request()->routeIs('admin.rekomendasi.*')) ? 'active' : '' }}">
                    <i data-lucide="file-check-2"></i> Data Sakramen
                    @if($dotSakramen)
                        <span class="sidebar-warning-dot" title="Ada pengajuan menunggu atau rekomendasi belum ditindaklanjuti"></span>
                    @endif
                </a>
                <a href="{{ route('admin.surat-keterangan.index') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('admin.surat-keterangan.*') ? 'active' : '' }}">
                    <i data-lucide="file-text"></i> Pengajuan Surat
                    @if($dotSurat)
                        <span class="sidebar-warning-dot" title="Ada surat menunggu diproses"></span>
                    @endif
                </a>
                <a href="{{ route('admin.kegiatan.index') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('admin.kegiatan.*') ? 'active' : '' }}">
                    <i data-lucide="calendar-check"></i> Kegiatan Gereja
                </a>
                <a href="{{ route('admin.verifikasi-jemaat.index') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('admin.verifikasi-jemaat.*') ? 'active' : '' }}">
                    <i data-lucide="user-plus"></i> Verifikasi Jemaat
                    @if($dotVerifikasi)
                        <span class="sidebar-warning-dot" title="Ada pendaftaran menunggu verifikasi"></span>
                    @endif
                </a>
                {{-- Menu Laporan Dropdown --}}
                <div class="admin-menu-dropdown {{ request()->routeIs('admin.laporan.*') ? 'open' : '' }}" id="laporanDropdown">
                    <a href="javascript:void(0)" class="admin-menu-link admin-menu-dropdown-header" onclick="toggleLaporanMenu()">
                        <span style="display:flex; align-items:center; gap:12px;">
                            <i data-lucide="file-bar-chart"></i> Laporan
                        </span>
                        <i data-lucide="chevron-down" class="chevron-icon"></i>
                    </a>
                    <div class="admin-submenu">
                        <a href="{{ route('admin.laporan.kebaktian') }}" wire:navigate
                           class="admin-submenu-link {{ request()->routeIs('admin.laporan.kebaktian') ? 'active' : '' }}">
                            Kebaktian
                        </a>
                        <a href="{{ route('admin.laporan.sakramen') }}" wire:navigate
                           class="admin-submenu-link {{ request()->routeIs('admin.laporan.sakramen') ? 'active' : '' }}">
                            Sakramen Gereja
                        </a>
                    </div>
                </div>
            @endif

            {{-- Menu khusus Bendahara --}}
            @if(Auth::user()->role->nama_role === 'Bendahara')
                <div class="nav-label">Keuangan Gereja</div>
                <a href="{{ route('admin.keuangan.index') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('admin.keuangan.*') ? 'active' : '' }}">
                    <i data-lucide="wallet"></i> Transaksi Keuangan
                </a>
                <a href="{{ route('admin.kategori-keuangan.index') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('admin.kategori-keuangan.*') ? 'active' : '' }}">
                    <i data-lucide="tags"></i> Kategori Keuangan
                </a>
                <a href="{{ route('admin.laporan.keuangan') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('admin.laporan.keuangan*') ? 'active' : '' }}">
                    <i data-lucide="file-spreadsheet"></i> Laporan Keuangan
                </a>
            @endif

            {{-- Menu khusus Jemaat --}}
            @if(Auth::user()->role->nama_role === 'Jemaat')
                <div class="nav-label">Layanan Jemaat</div>
                <a href="{{ route('jemaat.status') }}"
                    class="admin-menu-link {{ request()->routeIs('jemaat.status') ? 'active' : '' }}">
                    <i data-lucide="badge-check"></i> Status Keanggotaan
                    @if($dotJemaatStatus)
                        <span class="sidebar-warning-dot" title="Ada informasi verifikasi belum dibaca"></span>
                    @endif
                </a>
                <a href="{{ route('jemaat.sakramen.index') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('jemaat.sakramen.*') ? 'active' : '' }}">
                    <i data-lucide="file-check-2"></i> Pengajuan Sakramen
                    @if($dotJemaatSakramen)
                        <span class="sidebar-warning-dot" title="Ada tanggapan belum dibaca"></span>
                    @endif
                </a>
                <a href="{{ route('jemaat.surat-keterangan.index') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('jemaat.surat-keterangan.*') ? 'active' : '' }}">
                    <i data-lucide="file-text"></i> Pengajuan Surat
                    @if($dotJemaatSurat)
                        <span class="sidebar-warning-dot" title="Ada tanggapan belum dibaca"></span>
                    @endif
                </a>
                <a href="{{ route('jemaat.kegiatan.index') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('jemaat.kegiatan.*') ? 'active' : '' }}">
                    <i data-lucide="calendar-check"></i> Kegiatan Gereja
                </a>
            @endif
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="admin-main" id="adminMain">
        <header class="admin-header">
            <div class="header-left">
                <button class="sidebar-toggle-btn" id="toggleSidebarBtn"><i data-lucide="menu"></i></button>
                @livewire('global-search')
            </div>

            <div class="header-right">
                <x-notification-dropdown />

                <div class="profile-menu">
                    <button class="profile-btn" id="profileBtn">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->nama) }}&background=8C643E&color=fff&bold=true"
                            alt="Profile" class="profile-img">
                        <span class="profile-name">{{ Auth::user()->nama }}</span>
                        <i data-lucide="chevron-down" class="profile-dropdown-icon" style="width: 14px; height: 14px; display: inline-block; vertical-align: middle;"></i>
                    </button>
                    <div class="profile-dropdown" id="profileDropdown">
                        <a href="{{ route('home') }}" class="dropdown-item"><i class="fas fa-external-link-alt"></i> Ke Beranda</a>
                        <hr class="profile-divider">
                        <form method="POST" action="{{ route('logout') }}" class="logout-form">
                            @csrf
                            <button type="submit" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <div class="admin-content">
            <div class="admin-content-inner">
                @yield('content')
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/admin/layout.js') }}?v={{ time() }}"></script>
    @livewireScripts
    <script>
        // ===== SweetAlert Flash Messages =====
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                html: {!! json_encode(html_entity_decode(session('success'), ENT_QUOTES, 'UTF-8')) !!},
                confirmButtonColor: '#8C643E',
                confirmButtonText: 'OK',
                timer: 4000,
                timerProgressBar: true,
            });
        @endif
        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                html: {!! json_encode(html_entity_decode(session('error'), ENT_QUOTES, 'UTF-8')) !!},
                confirmButtonColor: '#8C643E',
            });
        @endif
        @if(session('warning'))
            Swal.fire({
                icon: 'warning',
                title: 'Peringatan',
                html: {!! json_encode(html_entity_decode(session('warning'), ENT_QUOTES, 'UTF-8')) !!},
                confirmButtonColor: '#8C643E',
            });
        @endif
        @if(session('info'))
            Swal.fire({
                icon: 'info',
                title: 'Informasi',
                html: {!! json_encode(html_entity_decode(session('info'), ENT_QUOTES, 'UTF-8')) !!},
                confirmButtonColor: '#8C643E',
            });
        @endif
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
    </script>
    @stack('scripts')
</body>
</html>