@php
    $user              = Auth::user();
    $unreadCount       = $user->unreadNotifications()->count();
    $notifications     = $user->notifications()->latest()->take(5)->get();
@endphp

<div class="notif-wrapper" style="position: relative;">

    {{-- Tombol Lonceng --}}
    <button
        type="button"
        class="notification-btn"
        id="notifBellBtn"
        title="Notifikasi"
        onclick="window.toggleNotifDropdown(event)"
    >
        <i class="far fa-bell"></i>
        @if($unreadCount > 0)
            <span class="notification-badge" style="display: block;">
                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
            </span>
        @else
            <span class="notification-badge" style="display: none;"></span>
        @endif
    </button>

    {{-- Dropdown Notifikasi --}}
    <div
        class="notif-dropdown-menu"
        id="notifDropdownMenu"
    >
        {{-- Header --}}
        <div class="notif-dropdown-header">
            <span class="notif-dropdown-title">
                <i class="far fa-bell"></i> Notifikasi
                @if($unreadCount > 0)
                    <span class="notif-count-badge">{{ $unreadCount }}</span>
                @endif
            </span>
            @if($unreadCount > 0)
                <form method="POST" action="{{ route('admin.notifications.readAll') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="notif-mark-all-btn" title="Tandai semua sudah dibaca">
                        <i class="fas fa-check-double"></i> Tandai semua
                    </button>
                </form>
            @endif
        </div>

        {{-- Daftar Notifikasi --}}
        <div class="notif-dropdown-list">
            @forelse($notifications as $notif)
                @php
                    $data = $notif->data;
                    $isUnread = is_null($notif->read_at);
                    $url = $data['url'] ?? route('admin.dashboard');
                @endphp
                <div class="notif-item {{ $isUnread ? 'notif-unread' : '' }}" style="display: flex; align-items: flex-start; padding: 12px 16px; border-bottom: 1px solid #f1f5f9; gap: 12px;">
                    <span class="notif-item-icon" style="font-size: 1.35rem; line-height: 1; flex-shrink: 0; padding-top: 2px;">{{ $data['icon'] ?? '🔔' }}</span>
                    <a href="{{ $url }}" class="notif-item-link" style="flex: 1; padding: 0; text-decoration: none; color: inherit; min-width: 0;">
                        <div class="notif-item-body">
                            <p class="notif-item-title" style="margin: 0 0 3px 0; font-size: 0.88rem; font-weight: 700; color: #1e293b; line-height: 1.35;">{{ $data['title'] ?? 'Notifikasi' }}</p>
                            <p class="notif-item-message" style="margin: 0 0 6px 0; font-size: 0.82rem; color: #334155; line-height: 1.45; white-space: normal; word-break: break-word;">{{ $data['message'] ?? '' }}</p>
                            <span class="notif-item-time" style="font-size: 0.74rem; color: #64748b; display: inline-flex; align-items: center; gap: 4px;">
                                <i class="far fa-clock"></i>
                                {{ $notif->created_at->diffForHumans() }}
                            </span>
                        </div>
                    </a>
                    @if($isUnread)
                        <span class="notif-unread-dot" style="margin-top: 6px; flex-shrink: 0;"></span>
                    @endif
                    @if($isUnread)
                        <form method="POST" action="{{ route('admin.notifications.read', $notif->id) }}" style="margin:0;">
                            @csrf
                            <button type="submit" class="notif-read-btn" title="Tandai sudah dibaca">
                                <i class="fas fa-check"></i>
                            </button>
                        </form>
                    @endif
                </div>
            @empty
                <div class="notif-empty-state">
                    <i class="far fa-bell-slash"></i>
                    <p>Belum ada notifikasi</p>
                </div>
            @endforelse
        </div>

        {{-- Footer --}}
        @if($notifications->count() > 0)
            <div class="notif-dropdown-footer">
                <span>Menampilkan {{ $notifications->count() }} notifikasi terbaru</span>
            </div>
        @endif
    </div>
</div>
