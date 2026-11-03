<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Admin Dashboard'); ?> - GKI Betlehem</title>
    <link rel="icon" type="image/png" href="<?php echo e(asset('images/gkiLogo.png')); ?>">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/admin.css')); ?>?v=<?php echo e(time()); ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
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
            ?>

            <a href="<?php echo e(route('admin.dashboard')); ?>" wire:navigate
                class="admin-menu-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                <i data-lucide="layout-dashboard"></i> Dashboard
            </a>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Auth::user()->role->nama_role === 'Admin'): ?>
                <div class="nav-label">Manajemen Akun</div>
                <a href="<?php echo e(route('admin.user.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.user.*') ? 'active' : ''); ?>">
                    <i data-lucide="users"></i> Manajemen User
                </a>
                <a href="<?php echo e(route('admin.role.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.role.*') ? 'active' : ''); ?>">
                    <i data-lucide="shield"></i> Role Akses
                </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Auth::user()->role->nama_role === 'Sekretaris'): ?>
                <div class="nav-label">Manajemen Utama</div>
                <a href="<?php echo e(route('admin.konten.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.konten.*') ? 'active' : ''); ?>">
                    <i data-lucide="newspaper"></i> Publikasi Konten
                </a>
                <a href="<?php echo e(route('admin.kebaktian.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.kebaktian.*') ? 'active' : ''); ?>">
                    <i data-lucide="calendar-days"></i> Jadwal Kebaktian
                </a>
                <a href="<?php echo e(route('admin.kategorial.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.kategorial.*') ? 'active' : ''); ?>">
                    <i data-lucide="layers-3"></i> Kategorial
                </a>
                <a href="<?php echo e(route('admin.phmj.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.phmj.*') ? 'active' : ''); ?>">
                    <i data-lucide="users"></i> Data PHMJ
                </a>
                <a href="<?php echo e(route('admin.phmj-jabatan.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.phmj-jabatan.*') ? 'active' : ''); ?>">
                    <i data-lucide="briefcase"></i> Jabatan PHMJ
                </a>
                <a href="<?php echo e(route('admin.sektor.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.sektor.*') ? 'active' : ''); ?>">
                    <i data-lucide="map-pin"></i> Data Sektor
                </a>
                <a href="<?php echo e(route('admin.jemaat.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.jemaat.*') ? 'active' : ''); ?>">
                    <i data-lucide="user-check"></i> Data Jemaat
                </a>

                <div class="nav-label">Inventaris Gereja</div>
                <a href="<?php echo e(route('admin.inventaris.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.inventaris.*') ? 'active' : ''); ?>">
                    <i data-lucide="package"></i> Data Inventaris
                </a>
                <a href="<?php echo e(route('admin.kategori-inventaris.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.kategori-inventaris.*') ? 'active' : ''); ?>">
                    <i data-lucide="boxes"></i> Kategori Inventaris
                </a>

                <div class="nav-label">Pelayanan & Kegiatan</div>
                <a href="<?php echo e(route('admin.pengajuan-sakramen.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e((request()->routeIs('admin.pengajuan-sakramen.*') || request()->routeIs('admin.rekomendasi.*')) ? 'active' : ''); ?>">
                    <i data-lucide="file-check-2"></i> Data Sakramen
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dotSakramen): ?>
                        <span class="sidebar-warning-dot" title="Ada pengajuan menunggu atau rekomendasi belum ditindaklanjuti"></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </a>
                <a href="<?php echo e(route('admin.surat-keterangan.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.surat-keterangan.*') ? 'active' : ''); ?>">
                    <i data-lucide="file-text"></i> Pengajuan Surat
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dotSurat): ?>
                        <span class="sidebar-warning-dot" title="Ada surat menunggu diproses"></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </a>
                <a href="<?php echo e(route('admin.kegiatan.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.kegiatan.*') ? 'active' : ''); ?>">
                    <i data-lucide="calendar-check"></i> Kegiatan Gereja
                </a>
                <a href="<?php echo e(route('admin.verifikasi-jemaat.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.verifikasi-jemaat.*') ? 'active' : ''); ?>">
                    <i data-lucide="user-plus"></i> Verifikasi Jemaat
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dotVerifikasi): ?>
                        <span class="sidebar-warning-dot" title="Ada pendaftaran menunggu verifikasi"></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </a>
                
                <div class="admin-menu-dropdown <?php echo e(request()->routeIs('admin.laporan.*') ? 'open' : ''); ?>" id="laporanDropdown">
                    <a href="javascript:void(0)" class="admin-menu-link admin-menu-dropdown-header" onclick="toggleLaporanMenu()">
                        <span style="display:flex; align-items:center; gap:12px;">
                            <i data-lucide="file-bar-chart"></i> Laporan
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

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Auth::user()->role->nama_role === 'Bendahara'): ?>
                <div class="nav-label">Keuangan Gereja</div>
                <a href="<?php echo e(route('admin.keuangan.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.keuangan.*') ? 'active' : ''); ?>">
                    <i data-lucide="wallet"></i> Transaksi Keuangan
                </a>
                <a href="<?php echo e(route('admin.kategori-keuangan.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.kategori-keuangan.*') ? 'active' : ''); ?>">
                    <i data-lucide="tags"></i> Kategori Keuangan
                </a>
                <a href="<?php echo e(route('admin.laporan.keuangan')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.laporan.keuangan*') ? 'active' : ''); ?>">
                    <i data-lucide="file-spreadsheet"></i> Laporan Keuangan
                </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Auth::user()->role->nama_role === 'Jemaat'): ?>
                <div class="nav-label">Layanan Jemaat</div>
                <a href="<?php echo e(route('jemaat.status')); ?>"
                    class="admin-menu-link <?php echo e(request()->routeIs('jemaat.status') ? 'active' : ''); ?>">
                    <i data-lucide="badge-check"></i> Status Keanggotaan
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dotJemaatStatus): ?>
                        <span class="sidebar-warning-dot" title="Ada informasi verifikasi belum dibaca"></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </a>
                <a href="<?php echo e(route('jemaat.sakramen.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('jemaat.sakramen.*') ? 'active' : ''); ?>">
                    <i data-lucide="file-check-2"></i> Pengajuan Sakramen
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dotJemaatSakramen): ?>
                        <span class="sidebar-warning-dot" title="Ada tanggapan belum dibaca"></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </a>
                <a href="<?php echo e(route('jemaat.surat-keterangan.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('jemaat.surat-keterangan.*') ? 'active' : ''); ?>">
                    <i data-lucide="file-text"></i> Pengajuan Surat
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dotJemaatSurat): ?>
                        <span class="sidebar-warning-dot" title="Ada tanggapan belum dibaca"></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </a>
                <a href="<?php echo e(route('jemaat.kegiatan.index')); ?>" wire:navigate
                    class="admin-menu-link <?php echo e(request()->routeIs('jemaat.kegiatan.*') ? 'active' : ''); ?>">
                    <i data-lucide="calendar-check"></i> Kegiatan Gereja
                </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </nav>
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

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-1224816259-0', $__key);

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
    <script src="<?php echo e(asset('js/admin/layout.js')); ?>?v=<?php echo e(time()); ?>"></script>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

    <script>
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
</body>
</html><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/layouts/admin.blade.php ENDPATH**/ ?>