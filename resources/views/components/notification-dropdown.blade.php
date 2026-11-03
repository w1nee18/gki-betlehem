@php
    use App\Models\Jemaat;
    use App\Models\SuratKeterangan;
    use Carbon\Carbon;

    $user          = Auth::user();
    $userRole      = $user->role->nama_role ?? '';
    $unreadCount   = $user->unreadNotifications()->count();
    $notifications = $user->notifications()->latest()->take(5)->get();

    // ── Rekomendasi aktif (hanya Sekretaris, dihitung langsung dari DB) ─────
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
@endphp

<div class="notif-wrapper">

    {{-- Tombol Lonceng Bersih & Proporsional --}}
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

        @if($bellBadge > 0)
            <span class="notification-badge">
                {{ $bellBadge > 9 ? '9+' : $bellBadge }}
            </span>
        @endif
    </button>

    {{-- Dropdown Notifikasi --}}
    <div class="notif-dropdown-menu" id="notifDropdownMenu">

        {{-- Header Bersih --}}
        <div class="notif-dropdown-header">
            <div class="notif-dropdown-title">
                <span>Notifikasi</span>
                @if($bellBadge > 0)
                    <span class="notif-count-badge">{{ $bellBadge }}</span>
                @endif
            </div>

            @if($unreadCount > 0)
                <form method="POST" action="{{ route('admin.notifications.readAll') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" class="notif-mark-all-btn" title="Tandai semua sudah dibaca">
                        Tandai semua dibaca
                    </button>
                </form>
            @endif
        </div>

        <div class="notif-dropdown-list">

            {{-- ── Section: Perlu Tindak Lanjut (Sekretaris) — Bersih, Tanpa Emoji ── --}}
            @if($totalRekomendasiAktif > 0)
                <div class="notif-section-header notif-section-rekomendasi">
                    <span>Perlu Tindak Lanjut</span>
                </div>

                @foreach($rekomendasiItems as $item)
                    <a href="{{ $item['url'] }}" class="notif-item-rekomendasi">
                        <span class="notif-dot-rekomendasi"></span>
                        <div class="notif-content-wrap">
                            <div class="notif-row-title">
                                <span class="notif-title-text">{{ $item['title'] }}</span>
                                <span class="notif-count-pill">{{ $item['count'] }}</span>
                            </div>
                            <p class="notif-desc-text">{{ $item['message'] }}</p>
                        </div>
                        <i class="fas fa-chevron-right notif-arrow-icon"></i>
                    </a>
                @endforeach
            @endif

            {{-- ── Section: Notifikasi Terbaru — Bersih, Tanpa Emoji ─────────────── --}}
            @if($notifications->count() > 0)
                @if($totalRekomendasiAktif > 0)
                    <div class="notif-section-header notif-section-history">
                        <span>Notifikasi Terbaru</span>
                    </div>
                @endif

                @foreach($notifications as $notif)
                    @php
                        $data     = $notif->data;
                        $isUnread = is_null($notif->read_at);
                        $url      = $data['url'] ?? route('admin.dashboard');
                    @endphp
                    <div class="notif-item {{ $isUnread ? 'notif-unread' : '' }}">
                        <div class="notif-status-col">
                            @if($isUnread)
                                <span class="notif-unread-dot" title="Belum dibaca"></span>
                            @else
                                <span class="notif-read-dot"></span>
                            @endif
                        </div>

                        <a href="{{ $url }}" class="notif-item-link">
                            <div class="notif-item-body">
                                <p class="notif-item-title">{{ $data['title'] ?? 'Pemberitahuan' }}</p>
                                <p class="notif-item-message">{{ $data['message'] ?? '' }}</p>
                                <span class="notif-item-time">
                                    {{ $notif->created_at->diffForHumans() }}
                                </span>
                            </div>
                        </a>

                        @if($isUnread)
                            <form method="POST" action="{{ route('admin.notifications.read', $notif->id) }}" style="margin: 0;">
                                @csrf
                                <button type="submit" class="notif-read-btn" title="Tandai sudah dibaca">
                                    <i class="fas fa-check"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                @endforeach
            @endif

            @if($totalRekomendasiAktif === 0 && $notifications->count() === 0)
                <div class="notif-empty-state">
                    <p>Tidak ada notifikasi baru</p>
                </div>
            @endif

        </div>

        {{-- Footer Bersih --}}
        @if($notifications->count() > 0 || $totalRekomendasiAktif > 0)
            <div class="notif-dropdown-footer">
                @if($totalRekomendasiAktif > 0)
                    <span>{{ $totalRekomendasiAktif }} data perlu tindak lanjut</span>
                @else
                    <span>Semua notifikasi ditampilkan</span>
                @endif
            </div>
        @endif

    </div>
</div>
