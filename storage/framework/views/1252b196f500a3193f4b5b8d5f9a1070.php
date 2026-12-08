<nav class="navbar <?php echo e(Route::is('home') ? '' : 'scrolled force-scrolled'); ?>">
    <div class="navbar-container">
        <div class="navbar-brand">
            <a href="<?php echo e(route('home')); ?>" class="brand-link" wire:navigate>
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
                <a href="<?php echo e(route('home')); ?>" class="nav-link" wire:navigate>Beranda</a>
            </li>

            <li class="nav-item nav-dropdown">
                <button class="nav-link dropdown-toggle" data-dropdown="about">
                    Tentang Kami
                    <svg class="dropdown-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
                <ul class="dropdown-menu" id="about">
                    <li><a href="<?php echo e(route('about.history')); ?>" class="dropdown-link" wire:navigate>Sejarah</a></li>
                    <li><a href="<?php echo e(route('about.mission')); ?>" class="dropdown-link" wire:navigate>Visi & Misi</a></li>
                </ul>
            </li>

            <li class="nav-item nav-dropdown">
                <button class="nav-link dropdown-toggle" data-dropdown="functionaries">
                    Fungsionaris
                    <svg class="dropdown-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
                <ul class="dropdown-menu" id="functionaries">
                    <li><a href="<?php echo e(route('functionaries.phmj')); ?>" class="dropdown-link" wire:navigate>PHMJ</a></li>
                    <li><a href="<?php echo e(route('functionaries.coordinator')); ?>" class="dropdown-link" wire:navigate>Koordinator Sektor</a>
                    </li>
                    <li><a href="<?php echo e(route('functionaries.categorical')); ?>" class="dropdown-link" wire:navigate>Pelayanan
                            Kategorial</a></li>
                </ul>
            </li>

            <li class="nav-item nav-dropdown">
                <button class="nav-link dropdown-toggle" data-dropdown="information">
                    Informasi
                    <svg class="dropdown-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
                <ul class="dropdown-menu" id="information">
                    <li><a href="<?php echo e(route('informations.news')); ?>" class="dropdown-link" wire:navigate>Berita</a></li>
                    <li><a href="<?php echo e(route('informations.kegiatan')); ?>" class="dropdown-link" wire:navigate>Kegiatan Gereja</a></li>
                    <li><a href="<?php echo e(route('informations.schedule')); ?>" class="dropdown-link" wire:navigate>Jadwal Ibadah</a></li>
                    <li><a href="<?php echo e(route('informations.donation')); ?>" class="dropdown-link" wire:navigate>Persembahan & Donasi</a></li>
                </ul>
            </li>
            
            <li class="nav-item nav-dropdown">
                <button class="nav-link dropdown-toggle" data-dropdown="downloads">
                    Unduhan
                    <svg class="dropdown-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
                <ul class="dropdown-menu" id="downloads">
                    <li><a href="<?php echo e(route('downloads.news')); ?>" class="dropdown-link" wire:navigate>Warta Jemaat</a></li>
                    <li><a href="<?php echo e(route('downloads.worship')); ?>" class="dropdown-link" wire:navigate>Tata Ibadah</a></li>
                    <li><a href="<?php echo e(route('downloads.form')); ?>" class="dropdown-link" wire:navigate>Formulir Lainnya</a></li>
                </ul>
            </li>

            <li class="nav-item mobile-login-only">
                <a href="<?php echo e(route('login')); ?>" class="btn-login">
                    MASUK
                </a>
            </li>
        </ul>

        <div class="nav-login desktop-login-only">
            <a href="<?php echo e(route('login')); ?>" class="btn-login">
                MASUK
            </a>
        </div>
    </div>
</nav><?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/components/navbar.blade.php ENDPATH**/ ?>