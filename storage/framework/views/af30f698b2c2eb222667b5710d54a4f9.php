<nav class="navbar <?php echo e(Route::is('home') ? '' : 'scrolled force-scrolled'); ?>">
    <div class="navbar-container">
        <div class="navbar-brand">
            <a href="<?php echo e(route('home')); ?>" class="brand-link">
                
                <img src="<?php echo e(asset('images/1.png')); ?>" alt="GKI Betlehem Logo" class="brand-logo brand-logo-white">
                
                <img src="<?php echo e(asset('images/2.png')); ?>" alt="GKI Betlehem Logo" class="brand-logo brand-logo-dark">
            </a>
        </div>

        <button class="menu-toggle" id="menuToggle" aria-label="Toggle menu">
            <span class="hamburger"></span>
            <span class="hamburger"></span>
            <span class="hamburger"></span>
        </button>

        <ul class="nav-menu" id="navMenu">
            <li class="nav-item">
                <a href="<?php echo e(route('home')); ?>" class="nav-link">Beranda</a>
            </li>

            <!-- Updated About Us dropdown with new pages -->
            <li class="nav-item nav-dropdown">
                <button class="nav-link dropdown-toggle" data-dropdown="about">
                    Tentang Kami
                    <svg class="dropdown-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
                <ul class="dropdown-menu" id="about">
                    <li><a href="<?php echo e(route('about.history')); ?>" class="dropdown-link">Sejarah</a></li>
                    <li><a href="<?php echo e(route('about.mission')); ?>" class="dropdown-link">Visi & Misi</a></li>
                </ul>
            </li>

            <!-- Updated About Us dropdown with new pages -->
            <!-- Fungsionaris Dropdown -->
            <li class="nav-item nav-dropdown">
                <button class="nav-link dropdown-toggle" data-dropdown="functionaries">
                    Fungsionaris
                    <svg class="dropdown-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
                <ul class="dropdown-menu" id="functionaries">
                    <li><a href="<?php echo e(route('functionaries.phmj')); ?>" class="dropdown-link">PHMJ</a></li>
                    <li><a href="<?php echo e(route('functionaries.coordinator')); ?>" class="dropdown-link">Koordinator Sektor</a>
                    </li>
                    <li><a href="<?php echo e(route('functionaries.missionary')); ?>" class="dropdown-link">Unit Misioner</a></li>
                    <li><a href="<?php echo e(route('functionaries.categorical')); ?>" class="dropdown-link">Pelayanan
                            Kategorial</a></li>
                </ul>
            </li>

            <!-- Updated Information dropdown -->
            <li class="nav-item nav-dropdown">
                <button class="nav-link dropdown-toggle" data-dropdown="information">
                    Informasi
                    <svg class="dropdown-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
                <ul class="dropdown-menu" id="information">
                    <li><a href="<?php echo e(route('informations.news')); ?>" class="dropdown-link">Berita</a></li>
                    <li><a href="<?php echo e(route('informations.schedule')); ?>" class="dropdown-link">Jadwal Ibadah</a></li>
                    <li><a href="<?php echo e(route('informations.catechism')); ?>" class="dropdown-link">Katekisasi</a></li>
                    <li><a href="<?php echo e(route('informations.donation')); ?>" class="dropdown-link">Persembahan & Donasi</a>
                    </li>



                </ul>
            </li>

            <!-- Updated Downloads dropdown -->
            <li class="nav-item nav-dropdown">
                <button class="nav-link dropdown-toggle" data-dropdown="downloads">
                    Unduhan
                    <svg class="dropdown-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
                <ul class="dropdown-menu" id="downloads">
                    <li><a href="<?php echo e(route('downloads.news')); ?>" class="dropdown-link">Warta Jemaat</a></li>
                    <li><a href="<?php echo e(route('downloads.worship')); ?>" class="dropdown-link">Tata Ibadah</a></li>
                    <li><a href="<?php echo e(route('downloads.form')); ?>" class="dropdown-link">Formulir Lainnya</a></li>
                </ul>
            </li>

            <li class="nav-item mobile-login-only">
                <a href="<?php echo e(route('login')); ?>" class="btn-login">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                        <polyline points="10 17 15 12 10 7" />
                        <line x1="15" y1="12" x2="3" y2="12" />
                    </svg>
                    Login
                </a>
            </li>
        </ul>

        <div class="nav-login desktop-login-only">
            <a href="<?php echo e(route('login')); ?>" class="btn-login">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                    <polyline points="10 17 15 12 10 7" />
                    <line x1="15" y1="12" x2="3" y2="12" />
                </svg>
                Login
            </a>
        </div>
    </div>
</nav><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/components/navbar.blade.php ENDPATH**/ ?>