<?php $__env->startSection('title', 'Pelayanan Kategorial - GKI Betlehem'); ?>

<?php $__env->startSection('content'); ?>
    <section class="hero hero-small">
        <div class="hero-content">
            <h1 class="hero-title">Pelayanan Kategorial</h1>
            <p class="hero-subtitle">Wadah Persekutuan Sesuai Kategori Usia dan Peran</p>
        </div>
    </section>

    <section class="section cat-section">
        <div class="container">



            <!-- Category Cards -->
            <div class="cat-grid">

                <!-- PKB -->
                <div class="cat-card">
                    <div class="cat-card-img-wrap">
                        <img src="<?php echo e(asset('images/categorical/logo PKB.png')); ?>" alt="Logo PKB" class="cat-card-img">
                    </div>
                    <div class="cat-card-body">
                        <div class="cat-card-badge male">
                            <i class="fas fa-male"></i> Pria
                        </div>
                        <h3 class="cat-card-title">Persekutuan Kaum Bapak</h3>
                        <p class="cat-card-abbr">PKB</p>
                        <p class="cat-card-desc">
                            Kepala keluarga yang menjadi imam di tengah keluarga dan masyarakat.
                            Aktif dalam Ibadah Sektor, Vocal Group, dan Kerja Bakti Gereja.
                        </p>

                    </div>
                </div>

                <!-- PW -->
                <div class="cat-card">
                    <div class="cat-card-img-wrap">
                        <img src="<?php echo e(asset('images/categorical/logo PW.png')); ?>" alt="Logo PW" class="cat-card-img">
                    </div>
                    <div class="cat-card-body">
                        <div class="cat-card-badge female">
                            <i class="fas fa-female"></i> Wanita
                        </div>
                        <h3 class="cat-card-title">Persekutuan Wanita</h3>
                        <p class="cat-card-abbr">PW</p>
                        <p class="cat-card-desc">
                            Kaum ibu yang setia berdoa dan melayani. Fokus pada pembinaan keluarga kristen,
                            keterampilan, dan diakonia sosial jemaat.
                        </p>

                    </div>
                </div>

                <!-- PAM -->
                <div class="cat-card">
                    <div class="cat-card-img-wrap">
                        <img src="<?php echo e(asset('images/categorical/logo PAM.png')); ?>" alt="Logo PAM" class="cat-card-img">
                    </div>
                    <div class="cat-card-body">
                        <div class="cat-card-badge youth">
                            <i class="fas fa-bolt"></i> Pemuda
                        </div>
                        <h3 class="cat-card-title">Persekutuan Anggota Muda</h3>
                        <p class="cat-card-abbr">PAM</p>
                        <p class="cat-card-desc">
                            Wadah bagi pemuda dan pemudi gereja untuk bertumbuh, berekspresi, dan melayani.
                            Program mencakup Ibadah Kreatif, Retreat, Olahraga, dan Seni Musik.
                        </p>

                    </div>
                </div>

                <!-- PAR -->
                <div class="cat-card">
                    <div class="cat-card-img-wrap">
                        <img src="<?php echo e(asset('images/categorical/logo PAR.png')); ?>" alt="Logo PAR" class="cat-card-img">
                    </div>
                    <div class="cat-card-body">
                        <div class="cat-card-badge children">
                            <i class="fas fa-child"></i> Anak & Remaja
                        </div>
                        <h3 class="cat-card-title">Persekutuan Anak & Remaja</h3>
                        <p class="cat-card-abbr">PAR</p>
                        <p class="cat-card-desc">
                            Membina iman anak-anak mulai dari usia balita hingga remaja (kelas Alkitab).
                            Kegiatan meliputi Sekolah Minggu Ceria, Panggung Boneka, dan Ibadah Padang.
                        </p>

                    </div>
                </div>

            </div>



        </div>
    </section>


<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/pages/functionaries/categorical.blade.php ENDPATH**/ ?>