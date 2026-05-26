<?php
    $user              = Auth::user();
    $unreadCount       = $user->unreadNotifications()->count();
    $notifications     = $user->notifications()->latest()->take(5)->get();
?>

<div class="notif-wrapper" x-data="{ open: false }" @click.outside="open = false" style="position: relative;">

    
    <button
        class="notification-btn"
        title="Notifikasi"
        @click="open = !open"
        :aria-expanded="open"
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
        x-show="open"
        x-transition:enter="notif-transition-enter"
        x-transition:enter-start="notif-transition-enter-start"
        x-transition:enter-end="notif-transition-enter-end"
        x-cloak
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
                <div class="notif-item <?php echo e($isUnread ? 'notif-unread' : ''); ?>">
                    <a href="<?php echo e($url); ?>" class="notif-item-link">
                        <span class="notif-item-icon"><?php echo e($data['icon'] ?? '🔔'); ?></span>
                        <div class="notif-item-body">
                            <p class="notif-item-title"><?php echo e($data['title'] ?? 'Notifikasi'); ?></p>
                            <p class="notif-item-message"><?php echo e($data['message'] ?? ''); ?></p>
                            <span class="notif-item-time">
                                <i class="far fa-clock"></i>
                                <?php echo e($notif->created_at->diffForHumans()); ?>

                            </span>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isUnread): ?>
                            <span class="notif-unread-dot"></span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </a>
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