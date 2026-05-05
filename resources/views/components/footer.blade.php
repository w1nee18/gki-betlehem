<footer class="footer">
    <div class="footer-container">
        <div class="footer-section">
            <a href="{{ route('home') }}">
                <img src="{{ asset('images/2.png') }}" alt="Church Community Logo" class="footer-logo">
            </a>
        </div>

        <div class="footer-section">
            <h4 class="footer-heading">Quick Links</h4>
            <ul class="footer-links">
                <li><a href="{{ route('home') }}" class="footer-link">Beranda</a></li>
                <li><a href="{{ route('about.history') }}" class="footer-link">Tentang Kami</a></li>
                <li><a href="{{ route('informations.donation') }}" class="footer-link">Kontak & Donasi</a></li>
            </ul>
        </div>

        <div class="footer-section">
            <h4 class="footer-heading">Informasi</h4>
            <ul class="footer-links">
                <li><a href="{{ route('informations.schedule') }}" class="footer-link">Jadwal Ibadah</a></li>
                <li><a href="{{ route('downloads.news') }}" class="footer-link">Warta Jemaat</a></li>
            </ul>
        </div>

        <div class="footer-section">
            <h4 class="footer-heading">Hubungi Kami</h4>
            <p class="footer-text">Email: gkibetlehem@gmail.com</p>
            <p class="footer-text">Telepon: (0967) 533633</p>
            <p class="footer-text">Alamat: Jayapura, Kompl PTC Bl C/15, Bayangkara, Kec. Jayapura Utara, Kota Jayapura,
                Papua 99112</p>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; {{ date('Y') }} GKI Betlehem Jayapura. All rights reserved.</p>
    </div>
</footer>