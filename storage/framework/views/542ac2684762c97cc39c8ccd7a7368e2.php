

<?php $__env->startSection('title', 'Pelayanan Kategorial - GKI Betlehem'); ?>

<?php $__env->startSection('content'); ?>
    <section class="hero hero-small">
        <div class="hero-content">
            <h1 class="hero-title">Pelayanan Kategorial</h1>
            <p class="hero-subtitle">Wadah Persekutuan Sesuai Kategori Usia dan Peran</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="categorical-grid">

                <!-- PKB -->
                <div class="categorical-card">
                    <div class="categorical-img-wrapper">
                        <img src="<?php echo e(asset('images/categorical/logo PKB.png')); ?>" alt="Logo PKB" class="categorical-img">
                    </div>
                    <div class="categorical-content">
                        <div>
                            <h3 class="categorical-title">Persekutuan Kaum Bapak (PKB)</h3>
                            <p class="categorical-desc">
                                Kepala keluarga yang menjadi imam di tengah keluarga dan masyarakat.
                                Aktif dalam Ibadah Sektor, Vocal Group, dan Kerja Bakti Gereja.
                            </p>
                        </div>
                        <span class="categorical-badge">Pria</span>
                    </div>
                </div>

                <!-- PW -->
                <div class="categorical-card">
                    <div class="categorical-img-wrapper">
                        <img src="<?php echo e(asset('images/categorical/logo PW.png')); ?>" alt="Logo PW" class="categorical-img">
                    </div>
                    <div class="categorical-content">
                        <div>
                            <h3 class="categorical-title">Persekutuan Wanita (PW)</h3>
                            <p class="categorical-desc">
                                Kaum ibu yang setia berdoa dan melayani. Fokus pada pembinaan keluarga kristen,
                                keterampilan,
                                dan diakonia.
                            </p>
                        </div>
                        <span class="categorical-badge">Wanita</span>
                    </div>
                </div>

                <!-- PAM -->
                <div class="categorical-card">
                    <div class="categorical-img-wrapper">
                        <img src="<?php echo e(asset('images/categorical/logo PAM.png')); ?>" alt="Logo PAM" class="categorical-img">
                    </div>
                    <div class="categorical-content">
                        <div>
                            <h3 class="categorical-title">Persekutuan Anggota Muda (PAM)</h3>
                            <p class="categorical-desc">
                                Wadah bagi pemuda dan pemudi gereja untuk bertumbuh, berekspresi, dan melayani.
                                Program mencakup Ibadah Kreatif, Retreat, Olahraga, dan Seni Musik.
                            </p>
                        </div>
                        <span class="categorical-badge">Pemuda</span>
                    </div>
                </div>

                <!-- PAR -->
                <div class="categorical-card">
                    <div class="categorical-img-wrapper">
                        <img src="<?php echo e(asset('images/categorical/logo PAR.png')); ?>" alt="Logo PAR" class="categorical-img">
                    </div>
                    <div class="categorical-content">
                        <div>
                            <h3 class="categorical-title">Persekutuan Anak & Remaja (PAR)</h3>
                            <p class="categorical-desc">
                                Membina iman anak-anak mulai dari usia balita hingga remaja (kelas Alkitab).
                                Kegiatan meliputi Sekolah Minggu Ceria, Panggung Boneka, dan Ibadah Padang.
                            </p>
                        </div>
                        <span class="categorical-badge">Anak & Remaja</span>
                    </div>
                </div>

            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views\pages\functionaries\categorical.blade.php ENDPATH**/ ?>