<?php
    $user              = Auth::user();
    $unreadCount       = $user->unreadNotifications()->count();
    $notifications     = $user->notifications()->latest()->take(5)->get();
?>

<div class="notif-wrapper" style="position: relative;">

    
    <button
        type="button"
        class="notification-btn"
        id="notifBellBtn"
        title="Notifikasi"
        onclick="window.toggleNotifDropdown(event)"
    >
        <i class="far fa-bell"></i>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($unreadCount > 0): ?>
            <span class="notification-badge" style="display: block;">
                <?php echo e($unreadCount > 9 ? '9+' : $unreadCount); ?>

            </span>
        <?php else: ?>
            <span class="notification-badge" style="display: none;"></span>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </button>

    
    <div
        class="notif-dropdown-menu"
        id="notifDropdownMenu"
    >
        
        <div class="notif-dropdown-header">
            <span class="notif-dropdown-title">
                <i class="far fa-bell"></i> Notifikasi
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($unreadCount > 0): ?>
                    <span class="notif-count-badge"><?php echo e($unreadCount); ?></span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </span>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($unreadCount > 0): ?>
                <form method="POST" action="<?php echo e(route('admin.notifications.readAll')); ?>" style="margin:0;">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="notif-mark-all-btn" title="Tandai semua sudah dibaca">
                        <i class="fas fa-check-double"></i> Tandai semua
                    </button>
                </form>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        
        <div class="notif-dropdown-list">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <?php
                    $data = $notif->data;
                    $isUnread = is_null($notif->read_at);
                    $url = $data['url'] ?? route('admin.dashboard');
                ?>
                <div class="notif-item <?php echo e($isUnread ? 'notif-unread' : ''); ?>" style="display: flex; align-items: flex-start; padding: 12px 16px; border-bottom: 1px solid #f1f5f9; gap: 12px;">
                    <span class="notif-item-icon" style="font-size: 1.35rem; line-height: 1; flex-shrink: 0; padding-top: 2px;"><?php echo e($data['icon'] ?? '🔔'); ?></span>
                    <a href="<?php echo e($url); ?>" class="notif-item-link" style="flex: 1; padding: 0; text-decoration: none; color: inherit; min-width: 0;">
                        <div class="notif-item-body">
                            <p class="notif-item-title" style="margin: 0 0 3px 0; font-size: 0.88rem; font-weight: 700; color: #1e293b; line-height: 1.35;"><?php echo e($data['title'] ?? 'Notifikasi'); ?></p>
                            <p class="notif-item-message" style="margin: 0 0 6px 0; font-size: 0.82rem; color: #334155; line-height: 1.45; white-space: normal; word-break: break-word;"><?php echo e($data['message'] ?? ''); ?></p>
                            <span class="notif-item-time" style="font-size: 0.74rem; color: #64748b; display: inline-flex; align-items: center; gap: 4px;">
                                <i class="far fa-clock"></i>
                                <?php echo e($notif->created_at->diffForHumans()); ?>

                            </span>
                        </div>
                    </a>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isUnread): ?>
                        <span class="notif-unread-dot" style="margin-top: 6px; flex-shrink: 0;"></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isUnread): ?>
                        <form method="POST" action="<?php echo e(route('admin.notifications.read', $notif->id)); ?>" style="margin:0;">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="notif-read-btn" title="Tandai sudah dibaca">
                                <i class="fas fa-check"></i>
                            </button>
                        </form>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <div class="notif-empty-state">
                    <i class="far fa-bell-slash"></i>
                    <p>Belum ada notifikasi</p>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($notifications->count() > 0): ?>
            <div class="notif-dropdown-footer">
                <span>Menampilkan <?php echo e($notifications->count()); ?> notifikasi terbaru</span>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/components/notification-dropdown.blade.php ENDPATH**/ ?>