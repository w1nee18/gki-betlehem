<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['nik' => null]));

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

foreach (array_filter((['nik' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $cleanNik = trim((string) ($nik ?? ''));
    if ($cleanNik === '' || $cleanNik === '-') {
        $masked = '-';
    } elseif (strlen($cleanNik) >= 10) {
        $masked = substr($cleanNik, 0, 6) . str_repeat('*', max(4, strlen($cleanNik) - 10)) . substr($cleanNik, -4);
    } else {
        $masked = substr($cleanNik, 0, 2) . str_repeat('*', max(2, strlen($cleanNik) - 4)) . substr($cleanNik, -2);
    }
?>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($masked === '-'): ?>
    <span style="color: #94a3b8;">-</span>
<?php else: ?>
    <span class="nik-mask-box" style="display: inline-flex; align-items: center; gap: 6px; font-family: monospace; font-weight: 600; color: #334155;">
        <span class="nik-value"
              data-masked="<?php echo e($masked); ?>"
              data-full="<?php echo e($cleanNik); ?>"
              data-shown="0"><?php echo e($masked); ?></span>
        <button type="button"
                onclick="window.toggleMaskedNik(this)"
                title="Tampilkan / Sembunyikan NIK"
                style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 5px; padding: 2px 5px; cursor: pointer; color: #7c5832; display: inline-flex; align-items: center; justify-content: center; line-height: 1; transition: all 0.15s;">
            <svg class="eye-open" xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
            <svg class="eye-off" style="display:none;" xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/></svg>
        </button>
    </span>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH /Users/ianmikhael/gki-betlehem/resources/views/components/masked-nik.blade.php ENDPATH**/ ?>