<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['status', 'type' => 'pkm']));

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

foreach (array_filter((['status', 'type' => 'pkm']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
    $value = $status instanceof \BackedEnum ? $status->value : (string) $status;
    $steps = $type === 'pkm' ? ['Draf', 'Dosen pembimbing', 'Administrasi', 'Seleksi internal', 'Pengiriman', 'Pendanaan'] : ['Draf', 'Dosen pembimbing', 'Administrasi', 'Disetujui'];
    $now = match ($value) {
        'draft' => 0, 'waiting_lecturer', 'revision_lecturer', 'rejected_lecturer' => 1, 'waiting_admin', 'revision_admin', 'rejected_admin' => 2,
        'internal_selection', 'failed_internal' => 3, 'approved' => 3, 'ready_to_submit', 'waiting_external' => 4, default => 5,
    };
    $state = str_starts_with($value, 'revision') ? 'warn' : (in_array($value, ['rejected_lecturer', 'rejected_admin', 'failed_internal', 'not_funded']) ? 'bad' : '');
?>
<ol class="stage" aria-label="Tahapan pengajuan">
    <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <li class="<?php echo e($i < $now || in_array($value, ['approved', 'funded']) ? 'is-done' : ($i === $now ? 'is-now '.$state : '')); ?>" <?php if($i === $now): ?> aria-current="step" <?php endif; ?>><i><?php echo e($i + 1); ?></i><?php echo e($label); ?><?php if($i === $now && $state): ?><small><?php echo e($state === 'warn' ? 'Perlu revisi' : 'Tidak lolos'); ?></small><?php endif; ?></li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</ol>
<?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views\components\stage-track.blade.php ENDPATH**/ ?>