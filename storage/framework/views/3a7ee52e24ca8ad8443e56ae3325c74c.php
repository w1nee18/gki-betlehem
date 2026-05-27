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
            <a href="<?php echo e(route('admin.dashboard')); ?>"
                class="admin-menu-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                <i data-lucide="layout-dashboard"></i> Dashboard
            </a>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Auth::user()->role->nama_role === 'Admin'): ?>
                <div class="nav-label">Manajemen Akun</div>
                <a href="<?php echo e(route('admin.user.index')); ?>"
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.user.*') ? 'active' : ''); ?>">
                    <i data-lucide="users"></i> Manajemen User
                </a>
                <a href="<?php echo e(route('admin.role.index')); ?>"
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.role.*') ? 'active' : ''); ?>">
                    <i data-lucide="shield"></i> Role Akses
                </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Auth::user()->role->nama_role === 'Sekretaris'): ?>
                <div class="nav-label">Manajemen Utama</div>
                <a href="<?php echo e(route('admin.konten.index')); ?>"
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.konten.*') ? 'active' : ''); ?>">
                    <i data-lucide="newspaper"></i> Publikasi Konten
                </a>
                <a href="<?php echo e(route('admin.kebaktian.index')); ?>"
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.kebaktian.*') ? 'active' : ''); ?>">
                    <i data-lucide="calendar-days"></i> Jadwal Kebaktian
                </a>
                <a href="<?php echo e(route('admin.kategorial.index')); ?>"
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.kategorial.*') ? 'active' : ''); ?>">
                    <i data-lucide="layers-3"></i> Kategorial
                </a>
                <a href="<?php echo e(route('admin.phmj.index')); ?>"
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.phmj.*') ? 'active' : ''); ?>">
                    <i data-lucide="users"></i> Data PHMJ
                </a>
                <a href="<?php echo e(route('admin.phmj-jabatan.index')); ?>"
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.phmj-jabatan.*') ? 'active' : ''); ?>">
                    <i data-lucide="briefcase"></i> Jabatan PHMJ
                </a>

                
                <div class="admin-menu-dropdown <?php echo e(request()->routeIs('admin.laporan.*') ? 'open' : ''); ?>" id="laporanDropdown">
                    <a href="javascript:void(0)" class="admin-menu-link admin-menu-dropdown-header <?php echo e(request()->routeIs('admin.laporan.*') ? 'active' : ''); ?>" onclick="toggleLaporanMenu()">
                        <span style="display:flex; align-items:center; gap:12px;">
                            <i data-lucide="file-bar-chart"></i> Laporan
                        </span>
                        <i data-lucide="chevron-down" class="chevron-icon"></i>
                    </a>
                    <div class="admin-submenu">
                        <a href="<?php echo e(route('admin.laporan.kebaktian')); ?>"
                           class="admin-submenu-link <?php echo e(request()->routeIs('admin.laporan.kebaktian') ? 'active' : ''); ?>">
                            Kebaktian
                        </a>
                    </div>
                </div>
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
                        <div class="dropdown-user-info">
                            <span class="user-name"><?php echo e(Auth::user()->nama); ?></span>
                            <span class="user-role"><?php echo e(Auth::user()->role->nama_role); ?></span>
                        </div>
                        <hr class="profile-divider">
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
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

    <script>
        const sidebar = document.getElementById('adminSidebar');
        const main = document.getElementById('adminMain');
        const toggleBtn = document.getElementById('toggleSidebarBtn');
        const closeBtn = document.getElementById('closeSidebarBtn');
        const profileBtn = document.getElementById('profileBtn');
        const profileDropdown = document.getElementById('profileDropdown');

        function toggleSidebar() {
            if (window.innerWidth <= 768) {
                sidebar.classList.toggle('show');
            } else {
                sidebar.classList.toggle('collapsed');
                main.classList.toggle('expanded');
            }
        }
        toggleBtn.addEventListener('click', toggleSidebar);
        closeBtn.addEventListener('click', toggleSidebar);

        function toggleLaporanMenu() {
            const dropdown = document.getElementById('laporanDropdown');
            if (dropdown) {
                dropdown.classList.toggle('open');
            }
        }

        profileBtn.addEventListener('click', (e) => { e.stopPropagation(); profileDropdown.classList.toggle('show'); });
        window.addEventListener('click', () => { profileDropdown.classList.remove('show'); });

        // ===== SweetAlert Flash Messages =====
        <?php if(session('success')): ?>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '<?php echo e(session('success')); ?>',
                confirmButtonColor: '#8C643E',
                confirmButtonText: 'OK',
                timer: 3000,
                timerProgressBar: true,
            });
        <?php endif; ?>
        <?php if(session('error')): ?>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '<?php echo e(session('error')); ?>',
                confirmButtonColor: '#8C643E',
            });
        <?php endif; ?>

        // ===== Global Delete Confirmation =====
        function confirmDelete(form) {
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: 'Data yang dihapus tidak dapat dikembalikan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: '<i class="fas fa-trash"></i> Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }

        // ===== Cetak Laporan PDF Confirmation =====
        function confirmCetakPdf(url) {
            Swal.fire({
                title: 'Cetak Laporan?',
                text: 'Data laporan sesuai filter aktif akan dicetak ke PDF.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#8C643E',
                cancelButtonColor: '#6b7280',
                confirmButtonText: '<i class="fas fa-print"></i> Ya, Cetak!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open(url, '_blank');
                }
            });
            return false;
        }

        // ===== Global Modal Functions =====
        function openModal(id) {
            const el = typeof id === 'string' ? document.getElementById(id) : id;
            if (el) { el.classList.add('active'); document.body.style.overflow = 'hidden'; }
        }
        function closeModal(overlay) {
            const el = typeof overlay === 'string' ? document.getElementById(overlay) : overlay;
            if (el) { el.classList.remove('active'); document.body.style.overflow = ''; }
        }

        // Close modal when clicking outside (on overlay)
        document.addEventListener('click', e => {
            if (e.target.classList.contains('modal-overlay')) closeModal(e.target);
        });

        // Close modal on Escape key
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') {
                document.querySelectorAll('.modal-overlay.active').forEach(o => closeModal(o));
            }
        });
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/layouts/admin.blade.php ENDPATH**/ ?>