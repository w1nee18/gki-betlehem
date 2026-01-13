<nav class="navbar">
    <div class="navbar-container">
        <div class="navbar-brand">
            <a href="<?php echo e(route('home')); ?>" class="brand-link">
                <img src="<?php echo e(asset('images/logo.png')); ?>" alt="GKI Betlehem Logo" class="brand-logo">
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
                    <li><a href="<?php echo e(route('informations.donation')); ?>" class="dropdown-link">Persembahan & Donasi</a>
                    </li>
                    <li><a href="<?php echo e(route('informations.catechism')); ?>" class="dropdown-link">Katekisasi</a></li>
                    <li><a href="<?php echo e(route('informations.service')); ?>" class="dropdown-link">Pelayanan</a></li>
                    <li><a href="<?php echo e(route('informations.schedule')); ?>" class="dropdown-link">Jadwal Ibadah</a></li>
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

            <li class="nav-item">
                <a href="<?php echo e(route('gallery')); ?>" class="nav-link">Galeri</a>
            </li>

            <li class="nav-item">
                <a href="<?php echo e(route('login')); ?>" class="btn-login">
                    Masuk
                </a>
            </li>
        </ul>
    </div>
</nav><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/components/navbar.blade.php ENDPATH**/ ?>