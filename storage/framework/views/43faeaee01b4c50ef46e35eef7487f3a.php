

<?php $__env->startSection('title', 'Pelayanan Kategorial - GKI Betlehem'); ?>

<?php $__env->startSection('content'); ?>
    <section class="hero hero-small">
        <div class="hero-content">
            <h1 class="hero-title">Pelayanan Kategorial</h1>
            <p class="hero-subtitle">Membangun Persekutuan yang Kokoh dalam Setiap Jenjang Usia</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <!-- Description Section -->
            <div style="max-width: 900px; margin: 0 auto; text-align: center; margin-bottom: var(--spacing-xxl);">
                <p style="font-size: 1.1rem; line-height: 1.8; color: var(--text-medium);">
                    Pelayanan Kategorial di GKI Betlehem merupakan wadah pembinaan dan pelayanan bagi warga jemaat
                    berdasarkan kategori usia dan peran.
                    Melalui persekutuan ini, gereja hadir untuk memperlengkapi setiap anggota jemaat—mulai dari anak-anak
                    hingga kaum lanjut usia—agar
                    bertumbuh dalam iman, membangun karakter Kristiani, dan mengambil peran aktif dalam misi pelayanan
                    gereja di tengah dunia.
                </p>
                <div
                    style="width: 80px; height: 4px; background-color: var(--primary-color); margin: var(--spacing-lg) auto 0; border-radius: 2px;">
                </div>
            </div>

            <!-- Logos Grid -->
            <div
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: var(--spacing-xl); text-align: center; align-items: end;">

                <!-- PAR (Anak & Remaja) -->
                <div class="categorical-item"
                    style="display: flex; flex-direction: column; align-items: center; gap: var(--spacing-md);">
                    <div
                        style="height: 180px; display: flex; align-items: center; justify-content: center; margin-bottom: var(--spacing-sm);">
                        <img src="<?php echo e(asset('images/categorical/par.jpg')); ?>" alt="Logo PAR"
                            style="max-height: 100%; max-width: 100%; object-fit: contain;">
                    </div>
                    <h3 style="font-size: 1.25rem; color: var(--text-dark); margin: 0;">PAR</h3>
                    <p style="color: var(--text-muted); font-size: 0.95rem;">Persekutuan Anak & Remaja</p>
                </div>

                <!-- PAM (Anak Muda) -->
                <div class="categorical-item"
                    style="display: flex; flex-direction: column; align-items: center; gap: var(--spacing-md);">
                    <div
                        style="height: 180px; display: flex; align-items: center; justify-content: center; margin-bottom: var(--spacing-sm);">
                        <img src="<?php echo e(asset('images/categorical/pam.jpg')); ?>" alt="Logo PAM"
                            style="max-height: 100%; max-width: 100%; object-fit: contain;">
                    </div>
                    <h3 style="font-size: 1.25rem; color: var(--text-dark); margin: 0;">PAM</h3>
                    <p style="color: var(--text-muted); font-size: 0.95rem;">Persekutuan Anak Muda</p>
                </div>

                <!-- PW (Wanita) -->
                <div class="categorical-item"
                    style="display: flex; flex-direction: column; align-items: center; gap: var(--spacing-md);">
                    <div
                        style="height: 180px; display: flex; align-items: center; justify-content: center; margin-bottom: var(--spacing-sm);">
                        <img src="<?php echo e(asset('images/categorical/pw.jpg')); ?>" alt="Logo PW"
                            style="max-height: 100%; max-width: 100%; object-fit: contain;">
                    </div>
                    <h3 style="font-size: 1.25rem; color: var(--text-dark); margin: 0;">PW</h3>
                    <p style="color: var(--text-muted); font-size: 0.95rem;">Persekutuan Wanita</p>
                </div>

                <!-- PKB (Kaum Bapak) -->
                <div class="categorical-item"
                    style="display: flex; flex-direction: column; align-items: center; gap: var(--spacing-md);">
                    <div
                        style="height: 180px; display: flex; align-items: center; justify-content: center; margin-bottom: var(--spacing-sm);">
                        <img src="<?php echo e(asset('images/categorical/pkb.jpg')); ?>" alt="Logo PKB"
                            style="max-height: 100%; max-width: 100%; object-fit: contain;">
                    </div>
                    <h3 style="font-size: 1.25rem; color: var(--text-dark); margin: 0;">PKB</h3>
                    <p style="color: var(--text-muted); font-size: 0.95rem;">Persekutuan Kaum Bapak</p>
                </div>

            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/functionaries/categorical.blade.php ENDPATH**/ ?>