<?php $__env->startSection('title', 'Warta Jemaat - GKI Betlehem'); ?>

<?php $__env->startSection('content'); ?>
    <section class="hero hero-small">
        <div class="hero-content">
            <h1 class="hero-title">Warta Jemaat</h1>
            <p class="hero-subtitle">Arsip Informasi Pelayanan dan Keuangan Mingguan</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            
            <div class="dl-calendar-wrapper">
                <div class="dl-calendar" id="wartaCalendar">
                    <div class="dl-calendar-header">
                        <button type="button" class="dl-calendar-nav" id="prevMonth" aria-label="Bulan sebelumnya">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"></polyline></svg>
                        </button>
                        <h3 class="dl-calendar-title" id="calendarTitle"></h3>
                        <button type="button" class="dl-calendar-nav" id="nextMonth" aria-label="Bulan selanjutnya">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                        </button>
                    </div>
                    <div class="dl-calendar-grid">
                        <div class="dl-calendar-day-header">Min</div>
                        <div class="dl-calendar-day-header">Sen</div>
                        <div class="dl-calendar-day-header">Sel</div>
                        <div class="dl-calendar-day-header">Rab</div>
                        <div class="dl-calendar-day-header">Kam</div>
                        <div class="dl-calendar-day-header">Jum</div>
                        <div class="dl-calendar-day-header">Sab</div>
                    </div>
                    <div class="dl-calendar-body" id="calendarBody"></div>
                </div>
            </div>

            
            <div class="dl-results-section">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $warta; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div class="dl-result-item">
                        <div class="dl-result-info">
                            <h3 class="dl-result-title"><?php echo e(strtoupper($item->judul_konten)); ?></h3>
                            <p class="dl-result-date">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: var(--primary-color);"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                <?php echo e(\Carbon\Carbon::parse($item->tanggal_konten)->translatedFormat('d F Y')); ?>

                            </p>
                        </div>
                        <div class="dl-result-action">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->dokumen): ?>
                                <a href="<?php echo e(asset('storage/' . $item->dokumen)); ?>" target="_blank" class="btn-dl-download">
                                    <span>Unduh</span>
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                </a>
                            <?php else: ?>
                                <button class="btn-dl-download btn-dl-disabled" disabled>Belum Ada</button>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <div class="dl-empty-state">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color: var(--text-muted); margin-bottom: 1rem;">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/>
                        </svg>
                        <p>Belum ada arsip warta jemaat untuk periode ini.</p>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div class="pagination-wrapper" style="margin-top: 2rem;">
                <?php echo e($warta->appends(request()->query())->links()); ?>

            </div>
        </div>
    </section>

    <script>
        (function() {
            const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

            let currentMonth = <?php echo e($currentMonth); ?> - 1; // JS months are 0-indexed
            let currentYear = <?php echo e($currentYear); ?>;
            const highlightedDates = <?php echo json_encode($wartaDates, 15, 512) ?>;
            const baseUrl = "<?php echo e(route('downloads.news')); ?>";

            const calendarTitle = document.getElementById('calendarTitle');
            const calendarBody = document.getElementById('calendarBody');
            const prevBtn = document.getElementById('prevMonth');
            const nextBtn = document.getElementById('nextMonth');

            function renderCalendar() {
                calendarTitle.textContent = monthNames[currentMonth] + ' ' + currentYear;
                calendarBody.innerHTML = '';

                const firstDay = new Date(currentYear, currentMonth, 1).getDay();
                const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();
                const today = new Date();

                // Empty cells for days before the first day
                for (let i = 0; i < firstDay; i++) {
                    const empty = document.createElement('div');
                    empty.className = 'dl-calendar-cell dl-calendar-cell-empty';
                    calendarBody.appendChild(empty);
                }

                for (let day = 1; day <= daysInMonth; day++) {
                    const cell = document.createElement('div');
                    cell.className = 'dl-calendar-cell';
                    cell.textContent = day;

                    const dateStr = currentYear + '-' +
                        String(currentMonth + 1).padStart(2, '0') + '-' +
                        String(day).padStart(2, '0');

                    // Highlight today
                    if (day === today.getDate() && currentMonth === today.getMonth() && currentYear === today.getFullYear()) {
                        cell.classList.add('dl-calendar-today');
                    }

                    // All dates are clickable to allow selection
                    cell.style.cursor = 'pointer';
                    cell.addEventListener('click', function() {
                        window.location.href = baseUrl + '?tanggal=' + dateStr +
                            '&bulan=' + (currentMonth + 1) + '&tahun=' + currentYear;
                    });

                    // Highlight dates with warta using a dot
                    if (highlightedDates.includes(dateStr)) {
                        cell.classList.add('dl-calendar-has-dot');
                    }

                    // Mark selected date
                    const urlParams = new URLSearchParams(window.location.search);
                    if (urlParams.get('tanggal') === dateStr) {
                        cell.classList.add('dl-calendar-selected');
                    }

                    calendarBody.appendChild(cell);
                }
            }

            prevBtn.addEventListener('click', function() {
                window.location.href = baseUrl + '?bulan=' +
                    (currentMonth === 0 ? 12 : currentMonth) +
                    '&tahun=' + (currentMonth === 0 ? currentYear - 1 : currentYear);
            });

            nextBtn.addEventListener('click', function() {
                window.location.href = baseUrl + '?bulan=' +
                    (currentMonth === 11 ? 1 : currentMonth + 2) +
                    '&tahun=' + (currentMonth === 11 ? currentYear + 1 : currentYear);
            });

            renderCalendar();
        })();
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/pages/downloads/news.blade.php ENDPATH**/ ?>