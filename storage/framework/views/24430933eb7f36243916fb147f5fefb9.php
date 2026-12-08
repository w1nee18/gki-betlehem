<?php $__env->startSection('title', 'Data Jemaat'); ?>
<?php $__env->startSection('content'); ?>
    <div style="margin-bottom: 20px;">
        <h2 class="page-greeting" style="margin-bottom: 4px;">Data Jemaat</h2>
    </div>

    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('jemaat-list');

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-3369753618-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key, $__componentSlots);

echo $__html;

unset($__html);
unset($__key);
$__key = $__keyOuter;
unset($__keyOuter);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
?>

    <?php $__env->startPush('scripts'); ?>
        <script>
            <?php if($errors->any()): ?>
                document.addEventListener('DOMContentLoaded', function () {
                    if (typeof window.openModal === 'function') {
                        // Buka modal create secara default jika ada error
                        window.openModal('modalTambahJemaat');
                    }
                });
            <?php endif; ?>
        </script>
    <?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/admin/jemaat/index.blade.php ENDPATH**/ ?>