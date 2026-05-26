<div class="topbar-search search-livewire-wrapper" x-data="{ open: false }" @click.outside="open = false">
    <i class="fas fa-search search-icon"></i>
    <input
        wire:model.live.debounce.400ms="search"
        type="text"
        placeholder="Cari di dashboard..."
        class="search-input"
        @focus="open = true"
        @input="open = true"
        autocomplete="off"
    >

    
    <div wire:loading wire:target="search" class="search-loading-spinner">
        <i class="fas fa-spinner fa-spin"></i>
    </div>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(strlen(trim($search)) >= 2): ?>
        <div class="search-dropdown" x-show="open" x-transition:enter="search-transition-enter"
             x-transition:enter-start="search-transition-enter-start"
             x-transition:enter-end="search-transition-enter-end">

            <div wire:loading wire:target="search" class="search-dropdown-loading">
                <i class="fas fa-spinner fa-spin"></i> Mencari...
            </div>

            <div wire:loading.remove wire:target="search">
                <?php $results = $this->results; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($results) === 0): ?>
                    
                    <div class="search-empty-state">
                        <i class="fas fa-search-minus"></i>
                        <p>Data tidak ditemukan untuk "<strong><?php echo e($search); ?></strong>"</p>
                    </div>
                <?php else: ?>
                    <?php
                        $grouped = collect($results)->groupBy('category');
                    ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $grouped; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div class="search-category-label"><?php echo e($category); ?></div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <a href="<?php echo e($item['url']); ?>" class="search-result-item" wire:navigate>
                                <span class="search-result-icon"><?php echo e($item['icon']); ?></span>
                                <div class="search-result-text">
                                    <span class="search-result-title"><?php echo e($item['title']); ?></span>
                                    <span class="search-result-subtitle"><?php echo e($item['subtitle']); ?></span>
                                </div>
                                <i class="fas fa-arrow-right search-result-arrow"></i>
                            </a>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                    <div class="search-dropdown-footer">
                        <span><?php echo e(count($results)); ?> hasil ditemukan</span>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\xampp\htdocs\gkibetlehem\resources\views/livewire/global-search.blade.php ENDPATH**/ ?>