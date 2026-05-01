

<?php $__env->startSection('title', 'Beranda Dashboard'); ?>

<?php $__env->startSection('content'); ?>
    <div class="dashboard-header">
        <h2 class="page-greeting">Selamat Datang, <?php echo e(auth()->user()->username); ?> 👋</h2>
        <p class="page-subtitle">Ini adalah ringkasan data sistem GKI Betlehem saat ini.</p>
    </div>

    <!-- Statistik Cards -->
    <div class="stats-grid">

        <!-- Card User -->
        <div class="stat-card">
            <div class="stat-icon blue">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-info">
                <p>Total Pengguna</p>
                <h3><?php echo e(number_format($statistik['total_users'])); ?></h3>
            </div>
        </div>

        <!-- Card Konten -->
        <div class="stat-card">
            <div class="stat-icon green">
                <i class="fas fa-newspaper"></i>
            </div>
            <div class="stat-info">
                <p>Publikasi Konten</p>
                <h3><?php echo e(number_format($statistik['total_konten'])); ?></h3>
            </div>
        </div>

        <!-- Card Kebaktian -->
        <div class="stat-card">
            <div class="stat-icon orange">
                <i class="fas fa-place-of-worship"></i>
            </div>
            <div class="stat-info">
                <p>Jadwal Kebaktian</p>
                <h3><?php echo e(number_format($statistik['total_kebaktian'])); ?></h3>
            </div>
        </div>

        <!-- Card PHMJ -->
        <div class="stat-card">
            <div class="stat-icon purple">
                <i class="fas fa-id-card-alt"></i>
            </div>
            <div class="stat-info">
                <p>Anggota PHMJ</p>
                <h3><?php echo e(number_format($statistik['total_phmj'])); ?></h3>
            </div>
        </div>

    </div>

    <!-- Data Tables / Lists Preview -->
    <div class="tables-grid">

        <!-- Konten Terbaru -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h3>Konten Publikasi Terbaru</h3>
                <a href="#" class="link-primary">Lihat Semua &rarr;</a>
            </div>

            <?php if($kontenTerbaru->count() > 0): ?>
                <ul class="list-group">
                    <?php $__currentLoopData = $kontenTerbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $konten): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="list-item">
                            <div class="item-content">
                                <h4><?php echo e($konten->judul_konten); ?></h4>
                                <p class="item-meta">
                                    <span class="badge gray"><?php echo e($konten->jenis_konten); ?></span>
                                    <span><i class="far fa-calendar-alt"></i>
                                        <?php echo e(\Carbon\Carbon::parse($konten->tanggal_konten)->format('d M Y')); ?></span>
                                </p>
                            </div>
                            <span
                                class="badge <?php echo e($konten->status == 'aktif' || $konten->status == 'publish' ? 'green' : 'yellow'); ?>">
                                <?php echo e(ucfirst($konten->status)); ?>

                            </span>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>Belum ada konten publikasi yang ditambahkan.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Kebaktian Terdekat -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h3>Jadwal Kebaktian Mendatang</h3>
                <a href="#" class="link-primary">Kelola Jadwal &rarr;</a>
            </div>

            <?php if($kebaktianTerdekat->count() > 0): ?>
                <ul class="list-group">
                    <?php $__currentLoopData = $kebaktianTerdekat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ibadah): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="list-item flex-start">
                            <div class="date-box">
                                <span class="day"><?php echo e(\Carbon\Carbon::parse($ibadah->tanggal_kebaktian)->format('d')); ?></span>
                                <span class="month"><?php echo e(\Carbon\Carbon::parse($ibadah->tanggal_kebaktian)->format('M')); ?></span>
                            </div>
                            <div class="item-content" style="flex:1;">
                                <h4><?php echo e($ibadah->kategorial->nama_kategorial ?? 'Umum'); ?></h4>
                                <p class="item-meta">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <?php echo e($ibadah->tempat_kebaktian); ?>

                                    <?php if($ibadah->sektor): ?> (<?php echo e($ibadah->sektor); ?>) <?php endif; ?>
                                </p>
                            </div>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-calendar-times"></i>
                    <p>Belum ada jadwal kebaktian yang didaftarkan.</p>
                </div>
            <?php endif; ?>
        </div>

    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>