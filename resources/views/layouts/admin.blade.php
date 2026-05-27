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
            <a href="{{ route('admin.dashboard') }}"
                class="admin-menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i data-lucide="layout-dashboard"></i> Dashboard
            </a>

            {{-- Menu khusus Admin --}}
            @if(Auth::user()->role->nama_role === 'Admin')
                <div class="nav-label">Manajemen Akun</div>
                <a href="{{ route('admin.user.index') }}"
                    class="admin-menu-link {{ request()->routeIs('admin.user.*') ? 'active' : '' }}">
                    <i data-lucide="users"></i> Manajemen User
                </a>
                <a href="{{ route('admin.role.index') }}"
                    class="admin-menu-link {{ request()->routeIs('admin.role.*') ? 'active' : '' }}">
                    <i data-lucide="shield"></i> Role Akses
                </a>
            @endif

            {{-- Menu khusus Sekretaris --}}
            @if(Auth::user()->role->nama_role === 'Sekretaris')
                <div class="nav-label">Manajemen Utama</div>
                <a href="{{ route('admin.konten.index') }}"
                    class="admin-menu-link {{ request()->routeIs('admin.konten.*') ? 'active' : '' }}">
                    <i data-lucide="newspaper"></i> Publikasi Konten
                </a>
                <a href="{{ route('admin.kebaktian.index') }}"
                    class="admin-menu-link {{ request()->routeIs('admin.kebaktian.*') ? 'active' : '' }}">
                    <i data-lucide="calendar-days"></i> Jadwal Kebaktian
                </a>
                <a href="{{ route('admin.kategorial.index') }}"
                    class="admin-menu-link {{ request()->routeIs('admin.kategorial.*') ? 'active' : '' }}">
                    <i data-lucide="layers-3"></i> Kategorial
                </a>
                <a href="{{ route('admin.phmj.index') }}"
                    class="admin-menu-link {{ request()->routeIs('admin.phmj.*') ? 'active' : '' }}">
                    <i data-lucide="users"></i> Data PHMJ
                </a>
                <a href="{{ route('admin.phmj-jabatan.index') }}"
                    class="admin-menu-link {{ request()->routeIs('admin.phmj-jabatan.*') ? 'active' : '' }}">
                    <i data-lucide="briefcase"></i> Jabatan PHMJ
                </a>

                {{-- Menu Laporan Dropdown --}}
                <div class="admin-menu-dropdown {{ request()->routeIs('admin.laporan.*') ? 'open' : '' }}" id="laporanDropdown">
                    <a href="javascript:void(0)" class="admin-menu-link admin-menu-dropdown-header {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}" onclick="toggleLaporanMenu()">
                        <span style="display:flex; align-items:center; gap:12px;">
                            <i data-lucide="file-bar-chart"></i> Laporan
                        </span>
                        <i data-lucide="chevron-down" class="chevron-icon"></i>
                    </a>
                    <div class="admin-submenu">
                        <a href="{{ route('admin.laporan.kebaktian') }}"
                           class="admin-submenu-link {{ request()->routeIs('admin.laporan.kebaktian') ? 'active' : '' }}">
                            Kebaktian
                        </a>
                    </div>
                </div>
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
                        <div class="dropdown-user-info">
                            <span class="user-name">{{ Auth::user()->nama }}</span>
                            <span class="user-role">{{ Auth::user()->role->nama_role }}</span>
                        </div>
                        <hr class="profile-divider">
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
    @livewireScripts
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
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                confirmButtonColor: '#8C643E',
                confirmButtonText: 'OK',
                timer: 3000,
                timerProgressBar: true,
            });
        @endif
        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session('error') }}',
                confirmButtonColor: '#8C643E',
            });
        @endif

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
    @stack('scripts')
</body>
</html>