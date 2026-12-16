<!DOCTYPE html>
<html lang="id">

<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="https://cdnjs.cloudflare.com">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - GKI Betlehem</title>
    <link rel="icon" type="image/png" href="{{ asset('images/gkiLogo.png') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ file_exists(public_path('css/admin.css')) ? filemtime(public_path('css/admin.css')) : 1 }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        /* ── Penyempurnaan UI/UX Sidebar GKI Betlehem ── */
        .admin-sidebar {
            background: #ffffff;
            border-right: 1px solid #ece5dc;
            display: flex;
            flex-direction: column;
        }
        .admin-sidebar-header {
            padding: 16px 20px;
            border-bottom: 1px solid #f2ece4;
        }
        .admin-nav {
            padding: 12px 12px 20px 12px;
            flex: 1;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: #dfd5c8 transparent;
        }
        .admin-nav::-webkit-scrollbar {
            width: 5px;
        }
        .admin-nav::-webkit-scrollbar-thumb {
            background: #dfd5c8;
            border-radius: 999px;
        }
        .nav-group-header {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 14px 10px 6px 10px;
            font-size: 0.68rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #9a8d7e;
        }
        .nav-group-header::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #f0e9e0;
        }
        .admin-menu-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 9px 12px;
            margin-bottom: 2px;
            border-radius: 10px;
            font-size: 0.86rem;
            font-weight: 500;
            color: #334155;
            text-decoration: none;
            transition: all 0.18s ease;
            position: relative;
        }
        .admin-menu-link-main {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
        }
        .admin-menu-link svg,
        .admin-menu-link i {
            width: 17px;
            height: 17px;
            color: #64748b;
            flex-shrink: 0;
            transition: color 0.18s ease;
        }
        .admin-menu-link:hover {
            background: #faf7f2;
            color: #7c5832;
        }
        .admin-menu-link:hover svg,
        .admin-menu-link:hover i {
            color: #7c5832;
        }
        .admin-menu-link.active {
            background: #f5efe6;
            color: #7c5832;
            font-weight: 700;
            box-shadow: inset 3px 0 0 #7c5832;
        }
        .admin-menu-link.active svg,
        .admin-menu-link.active i {
            color: #7c5832;
        }

        /* Badge Angka & Indikator Peringatan */
        .nav-count-pill {
            background: #dc2626;
            color: #ffffff;
            font-size: 0.68rem;
            font-weight: 700;
            padding: 1px 7px;
            border-radius: 999px;
            line-height: 1.4;
        }
        .sidebar-warning-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #ef4444;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.16);
            flex-shrink: 0;
        }

        /* Submenu Accordion */
        .admin-menu-dropdown {
            margin-bottom: 2px;
        }
        .admin-menu-dropdown-header .chevron-icon {
            width: 15px;
            height: 15px;
            transition: transform 0.2s ease;
        }
        .admin-menu-dropdown.open .admin-menu-dropdown-header .chevron-icon {
            transform: rotate(180deg);
        }
        .admin-menu-dropdown.open > .admin-menu-dropdown-header {
            color: #7c5832;
            font-weight: 600;
        }
        .admin-submenu {
            display: none;
            margin: 2px 0 4px 20px;
            padding-left: 12px;
            border-left: 1.5px solid #e6dfd5;
        }
        .admin-menu-dropdown.open .admin-submenu {
            display: block;
        }
        .admin-submenu-link {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 7px 10px;
            margin-bottom: 2px;
            border-radius: 8px;
            font-size: 0.82rem;
            font-weight: 500;
            color: #5b6472;
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .admin-submenu-link::before {
            content: "";
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: #cbd5e1;
            transition: background 0.15s ease;
        }
        .admin-submenu-link:hover {
            color: #7c5832;
            background: #faf7f2;
        }
        .admin-submenu-link.active {
            color: #7c5832;
            background: #f5efe6;
            font-weight: 700;
        }
        .admin-submenu-link.active::before {
            background: #7c5832;
        }

        /* Footer Role Sidebar */
        .admin-sidebar-footer {
            padding: 10px 14px;
            border-top: 1px solid #f2ece4;
            background: #faf7f2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.75rem;
            color: #64748b;
        }
        .role-chip {
            background: #f5efe6;
            color: #7c5832;
            border: 1px solid #e6dfd5;
            font-weight: 700;
            padding: 2px 9px;
            border-radius: 999px;
            font-size: 0.72rem;
        }
    </style>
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
            {{-- ── Hitung indikator & badge counter sidebar ─────────────────────────── --}}
            @php
                use App\Models\Jemaat as JemaatModel;
                use App\Models\SuratKeterangan as SuratModel;
                use App\Models\PengajuanSakramen as SakramenModel;
                use Carbon\Carbon;

                $sidebarUser = Auth::user();
                $sidebarRole = $sidebarUser->role->nama_role ?? '';

                $dotSakramen      = false;
                $countSurat       = 0;
                $countVerifikasi  = 0;

                if ($sidebarRole === 'Sekretaris') {
                    [$dotSakramen, $countSurat, $countVerifikasi] = \Illuminate\Support\Facades\Cache::remember('sidebar_badges_sekretaris', 30, function () {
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

                    $dotSakramen     = $hasPengajuanSakramen || $hasRekomendasiBaptis || $hasRekomendasiSidi;
                    $countSurat      = SuratModel::where('status', 'Menunggu')->count();
                    $countVerifikasi = JemaatModel::whereNotNull('id_user')
                        ->where(function ($q) {
                            $q->where('status_akun', 'Menunggu Verifikasi')
                              ->orWhere(function ($sub) {
                                  $sub->whereNull('status_akun')->where('status_keanggotaan', 'Menunggu Verifikasi');
                              });
                        })->count();
                    return [$dotSakramen, $countSurat, $countVerifikasi];
                    });
                }

                $dotJemaatStatus   = false;
                $dotJemaatSakramen = false;
                $dotJemaatSurat    = false;

                if ($sidebarRole === 'Jemaat') {
                    $unreadData = $sidebarUser->unreadNotifications->map(function ($n) {
                        return [
                            'url'   => $n->data['url'] ?? '',
                            'title' => $n->data['title'] ?? '',
                        ];
                    });

                    $dotJemaatStatus   = $unreadData->contains(fn($d) => str_contains($d['url'], 'status') || str_contains(strtolower($d['title']), 'verifikasi') || str_contains(strtolower($d['title']), 'keanggotaan'));
                    $dotJemaatSakramen = $unreadData->contains(fn($d) => str_contains($d['url'], 'sakramen') || str_contains(strtolower($d['title']), 'sakramen'));
                    $dotJemaatSurat    = $unreadData->contains(fn($d) => str_contains($d['url'], 'surat') || str_contains(strtolower($d['title']), 'surat'));
                }
            @endphp

            <a href="{{ route('admin.dashboard') }}" wire:navigate
                class="admin-menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="admin-menu-link-main">
                    <i data-lucide="layout-dashboard"></i>
                    <span>Dashboard</span>
                </span>
            </a>

            {{-- ══ MENU KHUSUS ADMIN ══ --}}
            @if($sidebarRole === 'Admin')
                <div class="nav-group-header">Manajemen Akun</div>
                <a href="{{ route('admin.user.index') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('admin.user.*') ? 'active' : '' }}">
                    <span class="admin-menu-link-main">
                        <i data-lucide="users"></i>
                        <span>Manajemen User</span>
                    </span>
                </a>
                <a href="{{ route('admin.role.index') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('admin.role.*') ? 'active' : '' }}">
                    <span class="admin-menu-link-main">
                        <i data-lucide="shield"></i>
                        <span>Role Akses</span>
                    </span>
                </a>
            @endif

            {{-- ══ MENU KHUSUS SEKRETARIS (TERSTRUKTUR & RINGKAS) ══ --}}
            @if($sidebarRole === 'Sekretaris')
                {{-- Grup 1: Keanggotaan & Organisasi --}}
                <div class="nav-group-header">Jemaat &amp; Organisasi</div>
                <a href="{{ route('admin.jemaat.index') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('admin.jemaat.*') ? 'active' : '' }}">
                    <span class="admin-menu-link-main">
                        <i data-lucide="users"></i>
                        <span>Data Jemaat</span>
                    </span>
                </a>
                <a href="{{ route('admin.verifikasi-jemaat.index') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('admin.verifikasi-jemaat.*') ? 'active' : '' }}">
                    <span class="admin-menu-link-main">
                        <i data-lucide="user-plus"></i>
                        <span>Pendaftaran Akun</span>
                    </span>
                    @if($countVerifikasi > 0)
                        <span class="nav-count-pill" title="{{ $countVerifikasi }} akun menunggu verifikasi">{{ $countVerifikasi }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.sektor.index') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('admin.sektor.*') ? 'active' : '' }}">
                    <span class="admin-menu-link-main">
                        <i data-lucide="map-pin"></i>
                        <span>Data Sektor</span>
                    </span>
                </a>
                <a href="{{ route('admin.kategorial.index') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('admin.kategorial.*') ? 'active' : '' }}">
                    <span class="admin-menu-link-main">
                        <i data-lucide="layers-3"></i>
                        <span>Kategorial</span>
                    </span>
                </a>

                @php $isPhmjOpen = request()->routeIs('admin.phmj.*') || request()->routeIs('admin.phmj-jabatan.*'); @endphp
                <div class="admin-menu-dropdown {{ $isPhmjOpen ? 'open' : '' }}">
                    <a href="javascript:void(0)" class="admin-menu-link admin-menu-dropdown-header" onclick="toggleSidebarDropdown(this)">
                        <span class="admin-menu-link-main">
                            <i data-lucide="briefcase"></i>
                            <span>Majelis PHMJ</span>
                        </span>
                        <i data-lucide="chevron-down" class="chevron-icon"></i>
                    </a>
                    <div class="admin-submenu">
                        <a href="{{ route('admin.phmj.index') }}" wire:navigate
                           class="admin-submenu-link {{ request()->routeIs('admin.phmj.*') ? 'active' : '' }}">
                            Pengurus PHMJ
                        </a>
                        <a href="{{ route('admin.phmj-jabatan.index') }}" wire:navigate
                           class="admin-submenu-link {{ request()->routeIs('admin.phmj-jabatan.*') ? 'active' : '' }}">
                            Jabatan PHMJ
                        </a>
                    </div>
                </div>

                {{-- Grup 2: Ibadah & Publikasi --}}
                <div class="nav-group-header">Ibadah &amp; Publikasi</div>
                <a href="{{ route('admin.kebaktian.index') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('admin.kebaktian.*') ? 'active' : '' }}">
                    <span class="admin-menu-link-main">
                        <i data-lucide="calendar-days"></i>
                        <span>Jadwal Kebaktian</span>
                    </span>
                </a>
                <a href="{{ route('admin.kegiatan.index') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('admin.kegiatan.*') ? 'active' : '' }}">
                    <span class="admin-menu-link-main">
                        <i data-lucide="calendar-check"></i>
                        <span>Kegiatan Gereja</span>
                    </span>
                </a>
                <a href="{{ route('admin.konten.index') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('admin.konten.*') ? 'active' : '' }}">
                    <span class="admin-menu-link-main">
                        <i data-lucide="newspaper"></i>
                        <span>Publikasi Konten</span>
                    </span>
                </a>

                {{-- Grup 3: Pelayanan & Aset --}}
                <div class="nav-group-header">Pelayanan &amp; Aset</div>
                <a href="{{ route('admin.pengajuan-sakramen.index') }}" wire:navigate
                    class="admin-menu-link {{ (request()->routeIs('admin.pengajuan-sakramen.*') || request()->routeIs('admin.rekomendasi.*')) ? 'active' : '' }}">
                    <span class="admin-menu-link-main">
                        <i data-lucide="file-check-2"></i>
                        <span>Data Sakramen</span>
                    </span>
                    @if($dotSakramen)
                        <span class="sidebar-warning-dot" title="Ada pengajuan menunggu atau rekomendasi baru"></span>
                    @endif
                </a>
                <a href="{{ route('admin.surat-keterangan.index') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('admin.surat-keterangan.*') ? 'active' : '' }}">
                    <span class="admin-menu-link-main">
                        <i data-lucide="file-text"></i>
                        <span>Pengajuan Surat</span>
                    </span>
                    @if($countSurat > 0)
                        <span class="nav-count-pill" title="{{ $countSurat }} surat menunggu diproses">{{ $countSurat }}</span>
                    @endif
                </a>

                @php $isInvOpen = request()->routeIs('admin.inventaris.*') || request()->routeIs('admin.kategori-inventaris.*'); @endphp
                <div class="admin-menu-dropdown {{ $isInvOpen ? 'open' : '' }}">
                    <a href="javascript:void(0)" class="admin-menu-link admin-menu-dropdown-header" onclick="toggleSidebarDropdown(this)">
                        <span class="admin-menu-link-main">
                            <i data-lucide="package"></i>
                            <span>Inventaris Gereja</span>
                        </span>
                        <i data-lucide="chevron-down" class="chevron-icon"></i>
                    </a>
                    <div class="admin-submenu">
                        <a href="{{ route('admin.inventaris.index') }}" wire:navigate
                           class="admin-submenu-link {{ request()->routeIs('admin.inventaris.*') ? 'active' : '' }}">
                            Data Barang
                        </a>
                        <a href="{{ route('admin.kategori-inventaris.index') }}" wire:navigate
                           class="admin-submenu-link {{ request()->routeIs('admin.kategori-inventaris.*') ? 'active' : '' }}">
                            Kategori Barang
                        </a>
                    </div>
                </div>

                {{-- Grup 4: Sistem & Laporan --}}
                <div class="nav-group-header">Sistem &amp; Laporan</div>
                <a href="{{ route('admin.migrasi.index') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('admin.migrasi.*') ? 'active' : '' }}">
                    <span class="admin-menu-link-main">
                        <i data-lucide="cloud-upload"></i>
                        <span>Migrasi Data</span>
                    </span>
                </a>
                <div class="admin-menu-dropdown {{ request()->routeIs('admin.laporan.*') ? 'open' : '' }}" id="laporanDropdown">
                    <a href="javascript:void(0)" class="admin-menu-link admin-menu-dropdown-header" onclick="toggleSidebarDropdown(this)">
                        <span class="admin-menu-link-main">
                            <i data-lucide="file-bar-chart"></i>
                            <span>Laporan</span>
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

            {{-- ══ MENU KHUSUS BENDAHARA ══ --}}
            @if($sidebarRole === 'Bendahara')
                <div class="nav-group-header">Keuangan Gereja</div>
                <a href="{{ route('admin.keuangan.index') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('admin.keuangan.*') ? 'active' : '' }}">
                    <span class="admin-menu-link-main">
                        <i data-lucide="wallet"></i>
                        <span>Transaksi Keuangan</span>
                    </span>
                </a>
                <a href="{{ route('admin.kategori-keuangan.index') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('admin.kategori-keuangan.*') ? 'active' : '' }}">
                    <span class="admin-menu-link-main">
                        <i data-lucide="tags"></i>
                        <span>Kategori Keuangan</span>
                    </span>
                </a>
                <a href="{{ route('admin.laporan.keuangan') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('admin.laporan.keuangan*') ? 'active' : '' }}">
                    <span class="admin-menu-link-main">
                        <i data-lucide="file-spreadsheet"></i>
                        <span>Laporan Keuangan</span>
                    </span>
                </a>
            @endif

            {{-- ══ MENU KHUSUS JEMAAT ══ --}}
            @if($sidebarRole === 'Jemaat')
                <div class="nav-group-header">Layanan Jemaat</div>
                <a href="{{ route('jemaat.status') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('jemaat.status') ? 'active' : '' }}">
                    <span class="admin-menu-link-main">
                        <i data-lucide="badge-check"></i>
                        <span>Status Keanggotaan</span>
                    </span>
                    @if($dotJemaatStatus)
                        <span class="sidebar-warning-dot" title="Ada informasi verifikasi belum dibaca"></span>
                    @endif
                </a>
                <a href="{{ route('jemaat.profil.index') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('jemaat.profil.*') ? 'active' : '' }}">
                    <span class="admin-menu-link-main">
                        <i data-lucide="user-cog"></i>
                        <span>Profil &amp; Password</span>
                    </span>
                </a>
                <a href="{{ route('jemaat.sakramen.index') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('jemaat.sakramen.*') ? 'active' : '' }}">
                    <span class="admin-menu-link-main">
                        <i data-lucide="file-check-2"></i>
                        <span>Pengajuan Sakramen</span>
                    </span>
                    @if($dotJemaatSakramen)
                        <span class="sidebar-warning-dot" title="Ada tanggapan belum dibaca"></span>
                    @endif
                </a>
                <a href="{{ route('jemaat.surat-keterangan.index') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('jemaat.surat-keterangan.*') ? 'active' : '' }}">
                    <span class="admin-menu-link-main">
                        <i data-lucide="file-text"></i>
                        <span>Pengajuan Surat</span>
                    </span>
                    @if($dotJemaatSurat)
                        <span class="sidebar-warning-dot" title="Ada tanggapan belum dibaca"></span>
                    @endif
                </a>
                <a href="{{ route('jemaat.kegiatan.index') }}" wire:navigate
                    class="admin-menu-link {{ request()->routeIs('jemaat.kegiatan.*') ? 'active' : '' }}">
                    <span class="admin-menu-link-main">
                        <i data-lucide="calendar-check"></i>
                        <span>Kegiatan Gereja</span>
                    </span>
                </a>
            @endif
        </nav>

        <div class="admin-sidebar-footer">
            <span>Hak Akses</span>
            <span class="role-chip">{{ $sidebarRole }}</span>
        </div>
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
    <script src="{{ asset('js/admin/layout.js') }}?v={{ file_exists(public_path('js/admin/layout.js')) ? filemtime(public_path('js/admin/layout.js')) : 1 }}"></script>
    @livewireScripts
    <script>
        window.toggleSidebarDropdown = function (el) {
            const parent = el.closest('.admin-menu-dropdown');
            if (parent) {
                parent.classList.toggle('open');
            }
        };
        window.toggleLaporanMenu = function () {
            const el = document.getElementById('laporanDropdown');
            if (el) el.classList.toggle('open');
        };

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
<script>window.toggleMaskedNik=function(b){const x=b.closest(".nik-mask-box");if(!x)return;const v=x.querySelector(".nik-value"),o=b.querySelector(".eye-open"),f=b.querySelector(".eye-off"),s=v.getAttribute("data-shown")==="1";v.textContent=s?v.getAttribute("data-masked"):v.getAttribute("data-full");v.setAttribute("data-shown",s?"0":"1");if(o)o.style.display=s?"inline":"none";if(f)f.style.display=s?"none":"inline";};</script>
</body>
</html>
