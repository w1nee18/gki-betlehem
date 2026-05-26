@php
    $user              = Auth::user();
    $unreadCount       = $user->unreadNotifications()->count();
    $notifications     = $user->notifications()->latest()->take(5)->get();
@endphp

<div class="notif-wrapper" x-data="{ open: false }" @click.outside="open = false" style="position: relative;">

    {{-- Tombol Lonceng --}}
    <button
        class="notification-btn"
        title="Notifikasi"
        @click="open = !open"
        :aria-expanded="open"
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
        x-show="open"
        x-transition:enter="notif-transition-enter"
        x-transition:enter-start="notif-transition-enter-start"
        x-transition:enter-end="notif-transition-enter-end"
        x-cloak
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
                <div class="notif-item {{ $isUnread ? 'notif-unread' : '' }}">
                    <a href="{{ $url }}" class="notif-item-link">
                        <span class="notif-item-icon">{{ $data['icon'] ?? '🔔' }}</span>
                        <div class="notif-item-body">
                            <p class="notif-item-title">{{ $data['title'] ?? 'Notifikasi' }}</p>
                            <p class="notif-item-message">{{ $data['message'] ?? '' }}</p>
                            <span class="notif-item-time">
                                <i class="far fa-clock"></i>
                                {{ $notif->created_at->diffForHumans() }}
                            </span>
                        </div>
                        @if($isUnread)
                            <span class="notif-unread-dot"></span>
                        @endif
                    </a>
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
