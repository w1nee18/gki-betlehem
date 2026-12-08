<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['id', 'title', 'maxWidth' => '']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['id', 'title', 'maxWidth' => '']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="modal-overlay" id="<?php echo e($id); ?>" role="dialog" aria-modal="true">
    <div class="modal-box" <?php if($maxWidth): ?> style="max-width: <?php echo e($maxWidth); ?>;" <?php endif; ?>>
        <div class="modal-header">
            <h3><?php echo e($title); ?></h3>
            <button type="button" class="modal-close-btn" aria-label="Tutup"
                onclick="closeModal(this.closest('.modal-overlay'))">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <?php echo e($slot); ?>

    </div>
</div><?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/components/modal.blade.php ENDPATH**/ ?>