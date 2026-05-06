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
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>

            
            <?php if(Auth::user()->role->nama_role === 'Admin'): ?>
                <div class="nav-label">Manajemen Akun</div>
                <a href="<?php echo e(route('admin.user.index')); ?>"
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.user.*') ? 'active' : ''); ?>">
                    <i class="fas fa-user-cog"></i> Manajemen User
                </a>
            <?php endif; ?>

            
            <?php if(Auth::user()->role->nama_role === 'Sekretaris'): ?>
                <div class="nav-label">Manajemen Utama</div>
                <a href="<?php echo e(route('admin.konten.index')); ?>"
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.konten.*') ? 'active' : ''); ?>">
                    <i class="fas fa-newspaper"></i> Publikasi Konten
                </a>
                <a href="<?php echo e(route('admin.kebaktian.index')); ?>"
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.kebaktian.*') ? 'active' : ''); ?>">
                    <i class="fas fa-pray"></i> Jadwal Kebaktian
                </a>
                <a href="<?php echo e(route('admin.kategorial.index')); ?>"
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.kategorial.*') ? 'active' : ''); ?>">
                    <i class="fas fa-layer-group"></i> Kategorial
                </a>
                <a href="<?php echo e(route('admin.phmj.index')); ?>"
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.phmj.*') ? 'active' : ''); ?>">
                    <i class="fas fa-id-badge"></i> Data PHMJ
                </a>
                <a href="<?php echo e(route('admin.phmj-jabatan.index')); ?>"
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.phmj-jabatan.*') ? 'active' : ''); ?>">
                    <i class="fas fa-briefcase"></i> Jabatan PHMJ
                </a>

                <div class="nav-label">Pengaturan</div>
                <a href="<?php echo e(route('admin.role.index')); ?>"
                    class="admin-menu-link <?php echo e(request()->routeIs('admin.role.*') ? 'active' : ''); ?>">
                    <i class="fas fa-user-shield"></i> Role Akses
                </a>
            <?php endif; ?>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="admin-main" id="adminMain">
        <header class="admin-header">
            <div class="header-left">
                <button class="sidebar-toggle-btn" id="toggleSidebarBtn"><i class="fas fa-bars"></i></button>
                <h1 class="header-title"><?php echo $__env->yieldContent('title'); ?></h1>
            </div>

            <div class="profile-menu">
                <button class="profile-btn" id="profileBtn">
                    <img src="https://ui-avatars.com/api/?name=<?php echo e(urlencode(Auth::user()->nama)); ?>&background=966838&color=fff"
                        alt="Profile" class="profile-img">
                    <span class="profile-name"><?php echo e(Auth::user()->nama); ?></span>
                    <i class="fas fa-chevron-down profile-dropdown-icon"></i>
                </button>
                <div class="profile-dropdown" id="profileDropdown">
                    <span class="dropdown-item profile-role-text">
                        <i class="fas fa-circle profile-role-indicator"></i>
                        <?php echo e(Auth::user()->role->nama_role); ?>

                    </span>
                    <a href="<?php echo e(route('home')); ?>" class="dropdown-item"><i class="fas fa-external-link-alt"></i> Ke
                        Beranda</a>
                    <hr class="profile-divider">
                    <form method="POST" action="<?php echo e(route('logout')); ?>" class="logout-form">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</button>
                    </form>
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

        profileBtn.addEventListener('click', (e) => { e.stopPropagation(); profileDropdown.classList.toggle('show'); });
        window.addEventListener('click', () => { profileDropdown.classList.remove('show'); });

        // ===== SweetAlert Flash Messages =====
        <?php if(session('success')): ?>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '<?php echo e(session('success')); ?>',
                confirmButtonColor: '#966838',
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
                confirmButtonColor: '#966838',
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
</body>

</html><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/layouts/admin.blade.php ENDPATH**/ ?>