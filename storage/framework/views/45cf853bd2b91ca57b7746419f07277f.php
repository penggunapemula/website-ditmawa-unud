<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['userId', 'type' => 'bimbingan', 'contextType' => null, 'contextId' => null, 'label' => 'Chat']));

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

foreach (array_filter((['userId', 'type' => 'bimbingan', 'contextType' => null, 'contextId' => null, 'label' => 'Chat']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<form method="POST" action="<?php echo e(route('chat.store')); ?>" class="inline">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="type" value="<?php echo e($type); ?>">
    <input type="hidden" name="participant_ids[]" value="<?php echo e($userId); ?>">
    <?php if($contextType): ?>
        <input type="hidden" name="context_type" value="<?php echo e($contextType); ?>">
        <input type="hidden" name="context_id" value="<?php echo e($contextId); ?>">
    <?php endif; ?>
    <button class="rounded border border-blue-700 px-3 py-1.5 text-sm text-blue-700 hover:bg-blue-50">💬 <?php echo e($label); ?></button>
</form>
<?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views\components\chat-start.blade.php ENDPATH**/ ?>