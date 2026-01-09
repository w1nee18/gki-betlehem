<footer class="footer">
    <div class="footer-container">
        <div class="footer-section">
            <h3 class="footer-title">Church Community</h3>
            <p class="footer-text">Building faith, hope, and love together.</p>
        </div>
        
        <div class="footer-section">
            <h4 class="footer-heading">Quick Links</h4>
            <ul class="footer-links">
                <li><a href="{{ route('home') }}" class="footer-link">Beranda</a></li>
                <li><a href="{{ route('about.history') }}" class="footer-link">Tentang Kami</a></li>
                <li><a href="{{ route('gallery') }}" class="footer-link">Galeri</a></li>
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
            <p class="footer-text">Alamat: Jl. Sam Ratulangi No.1, Jayapura</p>
        </div>
    </div>
    
    <div class="footer-bottom">
        <p>&copy; {{ date('Y') }} Church Community. All rights reserved.</p>
    </div>
</footer>
