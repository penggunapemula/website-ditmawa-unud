<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['label', 'name', 'type' => 'text', 'value' => null, 'hint' => null, 'required' => false]));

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

foreach (array_filter((['label', 'name', 'type' => 'text', 'value' => null, 'hint' => null, 'required' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
    $bag = str_replace(['[', ']'], ['.', ''], $name);
    $fieldId = $attributes->get('id', $name);
?>
<div class="field">
    <label for="<?php echo e($fieldId); ?>" class="field-label"><?php echo e($label); ?><?php if($required): ?><span class="req">*</span><?php endif; ?></label>
    <?php if($type === 'textarea'): ?>
        <textarea name="<?php echo e($name); ?>" rows="4" <?php echo e($attributes->merge(['id' => $fieldId])->class(['textarea', 'is-invalid' => $errors->has($bag)])); ?>><?php echo e(old($bag, $value)); ?></textarea>
    <?php elseif($type === 'file'): ?>
        <input type="file" name="<?php echo e($name); ?>[]" multiple <?php echo e($attributes->merge(['id' => $fieldId])->class(['input'])); ?>>
    <?php else: ?>
        <input type="<?php echo e($type); ?>" name="<?php echo e($name); ?>" value="<?php echo e($type === 'password' ? '' : old($bag, $value)); ?>" <?php echo e($attributes->merge(['id' => $fieldId])->class(['input', 'is-invalid' => $errors->has($bag)])); ?>>
    <?php endif; ?>
    <?php if($hint): ?><div class="field-hint"><?php echo e($hint); ?></div><?php endif; ?>
    <?php $__errorArgs = [$bag];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="field-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
</div>
<?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views\components\field.blade.php ENDPATH**/ ?>