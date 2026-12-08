<?php
    use App\Models\Jemaat;
    use App\Models\SuratKeterangan;
    use Carbon\Carbon;

    $user          = Auth::user();
    $userRole      = $user->role->nama_role ?? '';
    $unreadCount   = $user->unreadNotifications()->count();
    $notifications = $user->notifications()->latest()->take(5)->get();
    $latestUnread  = $user->unreadNotifications()->latest()->first();

    $rekomendasiItems = [];

    if ($userRole === 'Sekretaris') {
        $totalBaptis = Jemaat::where('status_keanggotaan', 'Aktif')
            ->where('status_baptis', false)
            ->whereNull('tindak_lanjut_baptis')
            ->whereDoesntHave('pengajuanSakramen', fn($q) => $q->where('jenis_sakramen', 'Baptis')->whereIn('status', ['Menunggu Verifikasi', 'Disetujui']))
            ->count();

        $totalSidi = Jemaat::where('status_keanggotaan', 'Aktif')
            ->where('status_baptis', true)
            ->where('status_sidi', false)
            ->whereNotNull('tanggal_lahir')
            ->whereDate('tanggal_lahir', '<=', Carbon::now()->subYears(17)->toDateString())
            ->whereNull('tindak_lanjut_sidi')
            ->whereDoesntHave('pengajuanSakramen', fn($q) => $q->where('jenis_sakramen', 'Sidi')->whereIn('status', ['Menunggu Verifikasi', 'Disetujui']))
            ->count();

        $totalVerifikasi = Jemaat::whereNotNull('id_user')
            ->where(function ($q) {
                $q->where('status_akun', 'Menunggu Verifikasi')
                  ->orWhere(function ($sub) {
                      $sub->whereNull('status_akun')->where('status_keanggotaan', 'Menunggu Verifikasi');
                  });
            })->count();

        $totalSuratMenunggu = SuratKeterangan::where('status', 'Menunggu')->count();
        $totalSakramenMenunggu = \App\Models\PengajuanSakramen::where('status', 'Menunggu Verifikasi')->count();

        if ($totalVerifikasi > 0) {
            $rekomendasiItems[] = [
                'type'    => 'verifikasi',
                'title'   => 'Verifikasi Akun Jemaat',
                'message' => "{$totalVerifikasi} pendaftaran akun mandiri menunggu verifikasi.",
                'url'     => route('admin.verifikasi-jemaat.index'),
                'count'   => $totalVerifikasi,
            ];
        }

        if ($totalSuratMenunggu > 0) {
            $rekomendasiItems[] = [
                'type'    => 'surat',
                'title'   => 'Pengajuan Surat',
                'message' => "{$totalSuratMenunggu} permohonan surat belum selesai diproses.",
                'url'     => route('admin.surat-keterangan.index'),
                'count'   => $totalSuratMenunggu,
            ];
        }

        if ($totalSakramenMenunggu > 0) {
            $rekomendasiItems[] = [
                'type'    => 'sakramen',
                'title'   => 'Pengajuan Sakramen',
                'message' => "{$totalSakramenMenunggu} pengajuan sakramen menunggu verifikasi.",
                'url'     => route('admin.pengajuan-sakramen.index'),
                'count'   => $totalSakramenMenunggu,
            ];
        }

        if ($totalBaptis > 0) {
            $rekomendasiItems[] = [
                'type'    => 'baptis',
                'title'   => 'Rekomendasi Baptis',
                'message' => "{$totalBaptis} jemaat aktif belum menerima Baptis Kudus.",
                'url'     => route('admin.rekomendasi.index', ['tab' => 'baptis']),
                'count'   => $totalBaptis,
            ];
        }

        if ($totalSidi > 0) {
            $rekomendasiItems[] = [
                'type'    => 'sidi',
                'title'   => 'Rekomendasi Sidi',
                'message' => "{$totalSidi} jemaat (usia ≥17 tahun) belum mengikuti Sidi.",
                'url'     => route('admin.rekomendasi.index', ['tab' => 'sidi']),
                'count'   => $totalSidi,
            ];
        }
    }

    $totalRekomendasiAktif = count($rekomendasiItems);
    $bellBadge = $unreadCount + $totalRekomendasiAktif;
?>

<div class="notif-wrapper" id="notifWrapper" data-poll-url="<?php echo e(route('admin.notifications.poll')); ?>" data-latest-id="<?php echo e($latestUnread?->id ?? ''); ?>">

    
    <button
        type="button"
        class="notification-btn"
        id="notifBellBtn"
        title="Notifikasi"
        onclick="window.toggleNotifDropdown(event)"
        aria-label="Notifikasi"
    >
        <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="notif-bell-icon">
            <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/>
            <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
        </svg>

        <span class="notification-badge" id="notifBellBadge" style="<?php echo e($bellBadge > 0 ? '' : 'display: none;'); ?>">
            <?php echo e($bellBadge > 9 ? '9+' : $bellBadge); ?>

        </span>
    </button>

    
    <div class="notif-dropdown-menu" id="notifDropdownMenu">
        <?php echo $__env->make('components.notification-dropdown-content', compact('unreadCount', 'notifications', 'rekomendasiItems', 'totalRekomendasiAktif', 'bellBadge'), array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
</div>

<style>
    .notif-live-toast {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 9999;
        max-width: 340px;
        background: #ffffff;
        border-left: 4px solid #7c5832;
        border-radius: 10px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.14);
        padding: 14px 16px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        animation: notifSlideUp 0.28s ease-out;
        text-decoration: none;
        color: #1e293b;
    }
    .notif-live-toast:hover {
        background: #fdfbf7;
    }
    .notif-live-toast-title {
        font-size: 0.85rem;
        font-weight: 700;
        color: #14305a;
        margin: 0 0 3px 0;
    }
    .notif-live-toast-msg {
        font-size: 0.78rem;
        color: #475569;
        margin: 0;
        line-height: 1.35;
    }
    @keyframes notifSlideUp {
        from { opacity: 0; transform: translateY(14px); }
        to   { opacity: 1; transform: translateY(0); }
    }
</style>

<script>
(function () {
    if (window.__notifRealtimeInit) return;
    window.__notifRealtimeInit = true;

    const wrapper = document.getElementById('notifWrapper');
    if (!wrapper) return;

    const pollUrl = wrapper.dataset.pollUrl;
    let lastSeenId = wrapper.dataset.latestId || '';

    function showLiveToast(title, message, url) {
        const oldToast = document.getElementById('notifLiveToast');
        if (oldToast) oldToast.remove();

        const toast = document.createElement('a');
        toast.id = 'notifLiveToast';
        toast.className = 'notif-live-toast';
        toast.href = url || '#';
        toast.innerHTML = `
            <div style="width: 10px; height: 10px; border-radius: 50%; background: #dc2626; margin-top: 4px; flex-shrink: 0;"></div>
            <div style="flex: 1;">
                <p class="notif-live-toast-title">${title || 'Notifikasi Baru'}</p>
                <p class="notif-live-toast-msg">${message || ''}</p>
            </div>
        `;
        document.body.appendChild(toast);

        setTimeout(() => {
            if (toast && toast.parentNode) toast.remove();
        }, 6500);
    }

    async function fetchNotifications() {
        if (document.visibilityState !== 'visible') return;

        try {
            const res = await fetch(pollUrl, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            });
            if (!res.ok) return;

            const data = await res.json();
            const badge = document.getElementById('notifBellBadge');
            const menu = document.getElementById('notifDropdownMenu');

            if (badge) {
                if (data.bellBadge > 0) {
                    badge.textContent = data.bellBadge > 9 ? '9+' : data.bellBadge;
                    badge.style.display = '';
                } else {
                    badge.style.display = 'none';
                }
            }

            if (menu && data.html) {
                menu.innerHTML = data.html;
            }

            if (data.latestId && data.latestId !== lastSeenId) {
                lastSeenId = data.latestId;
                showLiveToast(data.latestTitle, data.latestMsg, data.latestUrl);
            }
        } catch (err) {
            // Abaikan error jaringan sementara
        }
    }

    setInterval(fetchNotifications, 5000);
})();
</script>
<?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/components/notification-dropdown.blade.php ENDPATH**/ ?>