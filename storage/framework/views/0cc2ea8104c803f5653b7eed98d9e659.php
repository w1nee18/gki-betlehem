<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Admin Dashboard'); ?> - GKI Betlehem</title>
    <link rel="icon" type="image/png" href="<?php echo e(asset('images/gkiLogo.png')); ?>">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/admin.css')); ?>?v=<?php echo e(file_exists(public_path('css/admin.css')) ? filemtime(public_path('css/admin.css')) : 1); ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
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
    <?php echo $__env->yieldPushContent('styles'); ?>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

</head>

<body class="admin-body">

    <!-- Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="admin-sidebar-header">
            <img src="<?php echo e(asset('images/2.png')); ?>" alt="GKI Betlehem" class="admin-sidebar-logo">
            <button class="mobile-close-btn" id="closeSidebarBtn"><i class="fas fa-times"></i></button>
        </div>

        <nav class="admin-nav">
            
            <?php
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
            ?>

            <a href="<?php echo e(route('admin.dashboard')); ?>" wire:navigate
                class="admin-menu-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                <span class="admin-menu-link-main">
                    <i data-lucide="layout-dashboard"></i>
                    <span>Dashboard</span>
                </span>
            </a>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sidebarRole === 'Admin'): ?>
                <div class="nav-group-header">Manajemen Akun</div>
                <a href="<?php echo e(route('admin.user.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.user.*') ? 'active' : ''); ?>">
                    <span class="admin-menu-link-main">
                        <i data-lucide="users"></i>
                        <span>Manajemen User</span>
                    </span>
                </a>
                <a href="<?php echo e(route('admin.role.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.role.*') ? 'active' : ''); ?>">
                    <span class="admin-menu-link-main">
                        <i data-lucide="shield"></i>
                        <span>Role Akses</span>
                    </span>
                </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sidebarRole === 'Sekretaris'): ?>
                
                <div class="nav-group-header">Jemaat &amp; Organisasi</div>
                <a href="<?php echo e(route('admin.jemaat.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.jemaat.*') ? 'active' : ''); ?>">
                    <span class="admin-menu-link-main">
                        <i data-lucide="users"></i>
                        <span>Data Jemaat</span>
                    </span>
                </a>
                <a href="<?php echo e(route('admin.verifikasi-jemaat.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.verifikasi-jemaat.*') ? 'active' : ''); ?>">
                    <span class="admin-menu-link-main">
                        <i data-lucide="user-check"></i>
                        <span>Verifikasi Akun</span>
                    </span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($countVerifikasi > 0): ?>
                        <span class="nav-count-pill" title="<?php echo e($countVerifikasi); ?> akun menunggu verifikasi"><?php echo e($countVerifikasi); ?></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </a>
                <a href="<?php echo e(route('admin.sektor.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.sektor.*') ? 'active' : ''); ?>">
                    <span class="admin-menu-link-main">
                        <i data-lucide="map-pin"></i>
                        <span>Data Sektor</span>
                    </span>
                </a>
                <a href="<?php echo e(route('admin.kategorial.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.kategorial.*') ? 'active' : ''); ?>">
                    <span class="admin-menu-link-main">
                        <i data-lucide="layers-3"></i>
                        <span>Kategorial</span>
                    </span>
                </a>

                <?php $isPhmjOpen = request()->routeIs('admin.phmj.*') || request()->routeIs('admin.phmj-jabatan.*'); ?>
                <div class="admin-menu-dropdown <?php echo e($isPhmjOpen ? 'open' : ''); ?>">
                    <a href="javascript:void(0)" class="admin-menu-link admin-menu-dropdown-header" onclick="toggleSidebarDropdown(this)">
                        <span class="admin-menu-link-main">
                            <i data-lucide="briefcase"></i>
                            <span>Majelis PHMJ</span>
                        </span>
                        <i data-lucide="chevron-down" class="chevron-icon"></i>
                    </a>
                    <div class="admin-submenu">
                        <a href="<?php echo e(route('admin.phmj.index')); ?>" wire:navigate
                           class="admin-submenu-link <?php echo e(request()->routeIs('admin.phmj.*') ? 'active' : ''); ?>">
                            Pengurus PHMJ
                        </a>
                        <a href="<?php echo e(route('admin.phmj-jabatan.index')); ?>" wire:navigate
                           class="admin-submenu-link <?php echo e(request()->routeIs('admin.phmj-jabatan.*') ? 'active' : ''); ?>">
                            Jabatan PHMJ
                        </a>
                    </div>
                </div>

                
                <div class="nav-group-header">Ibadah &amp; Publikasi</div>
                <a href="<?php echo e(route('admin.kebaktian.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.kebaktian.*') ? 'active' : ''); ?>">
                    <span class="admin-menu-link-main">
                        <i data-lucide="calendar-days"></i>
                        <span>Jadwal Kebaktian</span>
                    </span>
                </a>
                <a href="<?php echo e(route('admin.kegiatan.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.kegiatan.*') ? 'active' : ''); ?>">
                    <span class="admin-menu-link-main">
                        <i data-lucide="calendar-check"></i>
                        <span>Kegiatan Gereja</span>
                    </span>
                </a>
                <a href="<?php echo e(route('admin.konten.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.konten.*') ? 'active' : ''); ?>">
                    <span class="admin-menu-link-main">
                        <i data-lucide="newspaper"></i>
                        <span>Publikasi Konten</span>
                    </span>
                </a>

                
                <div class="nav-group-header">Pelayanan &amp; Aset</div>
                <a href="<?php echo e(route('admin.pengajuan-sakramen.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e((request()->routeIs('admin.pengajuan-sakramen.*') || request()->routeIs('admin.rekomendasi.*')) ? 'active' : ''); ?>">
                    <span class="admin-menu-link-main">
                        <i data-lucide="file-check-2"></i>
                        <span>Data Sakramen</span>
                    </span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dotSakramen): ?>
                        <span class="sidebar-warning-dot" title="Ada pengajuan menunggu atau rekomendasi baru"></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </a>
                <a href="<?php echo e(route('admin.surat-keterangan.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.surat-keterangan.*') ? 'active' : ''); ?>">
                    <span class="admin-menu-link-main">
                        <i data-lucide="file-text"></i>
                        <span>Pengajuan Surat</span>
                    </span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($countSurat > 0): ?>
                        <span class="nav-count-pill" title="<?php echo e($countSurat); ?> surat menunggu diproses"><?php echo e($countSurat); ?></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </a>

                <?php $isInvOpen = request()->routeIs('admin.inventaris.*') || request()->routeIs('admin.kategori-inventaris.*'); ?>
                <div class="admin-menu-dropdown <?php echo e($isInvOpen ? 'open' : ''); ?>">
                    <a href="javascript:void(0)" class="admin-menu-link admin-menu-dropdown-header" onclick="toggleSidebarDropdown(this)">
                        <span class="admin-menu-link-main">
                            <i data-lucide="package"></i>
                            <span>Inventaris Gereja</span>
                        </span>
                        <i data-lucide="chevron-down" class="chevron-icon"></i>
                    </a>
                    <div class="admin-submenu">
                        <a href="<?php echo e(route('admin.inventaris.index')); ?>" wire:navigate
                           class="admin-submenu-link <?php echo e(request()->routeIs('admin.inventaris.*') ? 'active' : ''); ?>">
                            Data Barang
                        </a>
                        <a href="<?php echo e(route('admin.kategori-inventaris.index')); ?>" wire:navigate
                           class="admin-submenu-link <?php echo e(request()->routeIs('admin.kategori-inventaris.*') ? 'active' : ''); ?>">
                            Kategori Barang
                        </a>
                    </div>
                </div>

                
                <div class="nav-group-header">Sistem &amp; Laporan</div>
                <a href="<?php echo e(route('admin.migrasi.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.migrasi.*') ? 'active' : ''); ?>">
                    <span class="admin-menu-link-main">
                        <i data-lucide="cloud-upload"></i>
                        <span>Migrasi Data</span>
                    </span>
                </a>
                <div class="admin-menu-dropdown <?php echo e(request()->routeIs('admin.laporan.*') ? 'open' : ''); ?>" id="laporanDropdown">
                    <a href="javascript:void(0)" class="admin-menu-link admin-menu-dropdown-header" onclick="toggleSidebarDropdown(this)">
                        <span class="admin-menu-link-main">
                            <i data-lucide="file-bar-chart"></i>
                            <span>Laporan</span>
                        </span>
                        <i data-lucide="chevron-down" class="chevron-icon"></i>
                    </a>
                    <div class="admin-submenu">
                        <a href="<?php echo e(route('admin.laporan.kebaktian')); ?>" wire:navigate
                           class="admin-submenu-link <?php echo e(request()->routeIs('admin.laporan.kebaktian') ? 'active' : ''); ?>">
                            Kebaktian
                        </a>
                        <a href="<?php echo e(route('admin.laporan.sakramen')); ?>" wire:navigate
                           class="admin-submenu-link <?php echo e(request()->routeIs('admin.laporan.sakramen') ? 'active' : ''); ?>">
                            Sakramen Gereja
                        </a>
                    </div>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sidebarRole === 'Bendahara'): ?>
                <div class="nav-group-header">Keuangan Gereja</div>
                <a href="<?php echo e(route('admin.keuangan.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.keuangan.*') ? 'active' : ''); ?>">
                    <span class="admin-menu-link-main">
                        <i data-lucide="wallet"></i>
                        <span>Transaksi Keuangan</span>
                    </span>
                </a>
                <a href="<?php echo e(route('admin.kategori-keuangan.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.kategori-keuangan.*') ? 'active' : ''); ?>">
                    <span class="admin-menu-link-main">
                        <i data-lucide="tags"></i>
                        <span>Kategori Keuangan</span>
                    </span>
                </a>
                <a href="<?php echo e(route('admin.laporan.keuangan')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.laporan.keuangan*') ? 'active' : ''); ?>">
                    <span class="admin-menu-link-main">
                        <i data-lucide="file-spreadsheet"></i>
                        <span>Laporan Keuangan</span>
                    </span>
                </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($sidebarRole === 'Jemaat'): ?>
                <div class="nav-group-header">Layanan Jemaat</div>
                <a href="<?php echo e(route('jemaat.status')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('jemaat.status') ? 'active' : ''); ?>">
                    <span class="admin-menu-link-main">
                        <i data-lucide="badge-check"></i>
                        <span>Status Keanggotaan</span>
                    </span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dotJemaatStatus): ?>
                        <span class="sidebar-warning-dot" title="Ada informasi verifikasi belum dibaca"></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </a>
                <a href="<?php echo e(route('jemaat.sakramen.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('jemaat.sakramen.*') ? 'active' : ''); ?>">
                    <span class="admin-menu-link-main">
                        <i data-lucide="file-check-2"></i>
                        <span>Pengajuan Sakramen</span>
                    </span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dotJemaatSakramen): ?>
                        <span class="sidebar-warning-dot" title="Ada tanggapan belum dibaca"></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </a>
                <a href="<?php echo e(route('jemaat.surat-keterangan.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('jemaat.surat-keterangan.*') ? 'active' : ''); ?>">
                    <span class="admin-menu-link-main">
                        <i data-lucide="file-text"></i>
                        <span>Pengajuan Surat</span>
                    </span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dotJemaatSurat): ?>
                        <span class="sidebar-warning-dot" title="Ada tanggapan belum dibaca"></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </a>
                <a href="<?php echo e(route('jemaat.kegiatan.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('jemaat.kegiatan.*') ? 'active' : ''); ?>">
                    <span class="admin-menu-link-main">
                        <i data-lucide="calendar-check"></i>
                        <span>Kegiatan Gereja</span>
                    </span>
                </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </nav>

        <div class="admin-sidebar-footer">
            <span>Hak Akses</span>
            <span class="role-chip"><?php echo e($sidebarRole); ?></span>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="admin-main" id="adminMain">
        <header class="admin-header">
            <div class="header-left">
                <button class="sidebar-toggle-btn" id="toggleSidebarBtn"><i data-lucide="menu"></i></button>
                <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('global-search');

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-2480459488-2', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key, $__componentSlots);

echo $__html;

unset($__html);
unset($__key);
$__key = $__keyOuter;
unset($__keyOuter);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
?>
            </div>

            <div class="header-right">
                <?php if (isset($component)) { $__componentOriginal0676521d0d1386b8a24fdc18016b8d4a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0676521d0d1386b8a24fdc18016b8d4a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.notification-dropdown','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('notification-dropdown'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0676521d0d1386b8a24fdc18016b8d4a)): ?>
<?php $attributes = $__attributesOriginal0676521d0d1386b8a24fdc18016b8d4a; ?>
<?php unset($__attributesOriginal0676521d0d1386b8a24fdc18016b8d4a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0676521d0d1386b8a24fdc18016b8d4a)): ?>
<?php $component = $__componentOriginal0676521d0d1386b8a24fdc18016b8d4a; ?>
<?php unset($__componentOriginal0676521d0d1386b8a24fdc18016b8d4a); ?>
<?php endif; ?>

                <div class="profile-menu">
                    <button class="profile-btn" id="profileBtn">
                        <img src="https://ui-avatars.com/api/?name=<?php echo e(urlencode(Auth::user()->nama)); ?>&background=8C643E&color=fff&bold=true"
                            alt="Profile" class="profile-img">
                        <span class="profile-name"><?php echo e(Auth::user()->nama); ?></span>
                        <i data-lucide="chevron-down" class="profile-dropdown-icon" style="width: 14px; height: 14px; display: inline-block; vertical-align: middle;"></i>
                    </button>
                    <div class="profile-dropdown" id="profileDropdown">
                        <a href="<?php echo e(route('home')); ?>" class="dropdown-item"><i class="fas fa-external-link-alt"></i> Ke Beranda</a>
                        <hr class="profile-divider">
                        <form method="POST" action="<?php echo e(route('logout')); ?>" class="logout-form">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <div class="admin-content">
            <div class="admin-content-inner">
                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="<?php echo e(asset('js/admin/layout.js')); ?>?v=<?php echo e(file_exists(public_path('js/admin/layout.js')) ? filemtime(public_path('js/admin/layout.js')) : 1); ?>"></script>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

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
        <?php if(session('success')): ?>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                html: <?php echo json_encode(html_entity_decode(session('success'), ENT_QUOTES, 'UTF-8')); ?>,
                confirmButtonColor: '#8C643E',
                confirmButtonText: 'OK',
                timer: 4000,
                timerProgressBar: true,
            });
        <?php endif; ?>
        <?php if(session('error')): ?>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                html: <?php echo json_encode(html_entity_decode(session('error'), ENT_QUOTES, 'UTF-8')); ?>,
                confirmButtonColor: '#8C643E',
            });
        <?php endif; ?>
        <?php if(session('warning')): ?>
            Swal.fire({
                icon: 'warning',
                title: 'Peringatan',
                html: <?php echo json_encode(html_entity_decode(session('warning'), ENT_QUOTES, 'UTF-8')); ?>,
                confirmButtonColor: '#8C643E',
            });
        <?php endif; ?>
        <?php if(session('info')): ?>
            Swal.fire({
                icon: 'info',
                title: 'Informasi',
                html: <?php echo json_encode(html_entity_decode(session('info'), ENT_QUOTES, 'UTF-8')); ?>,
                confirmButtonColor: '#8C643E',
            });
        <?php endif; ?>
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
<script>window.toggleMaskedNik=function(b){const x=b.closest(".nik-mask-box");if(!x)return;const v=x.querySelector(".nik-value"),o=b.querySelector(".eye-open"),f=b.querySelector(".eye-off"),s=v.getAttribute("data-shown")==="1";v.textContent=s?v.getAttribute("data-masked"):v.getAttribute("data-full");v.setAttribute("data-shown",s?"0":"1");if(o)o.style.display=s?"inline":"none";if(f)f.style.display=s?"none":"inline";};</script>
</body>
</html>
<?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/layouts/admin.blade.php ENDPATH**/ ?>