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
                $url      = route('admin.notifications.visit', $notif->id);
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

@if($notifications->count() > 0 || $totalRekomendasiAktif > 0)
    <div class="notif-dropdown-footer">
        @if($totalRekomendasiAktif > 0)
            <span>{{ $totalRekomendasiAktif }} data perlu tindak lanjut</span>
        @else
            <span>Semua notifikasi ditampilkan</span>
        @endif
    </div>
@endif
