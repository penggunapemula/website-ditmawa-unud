<?php $__env->startSection('title', 'Rekap program'); ?>
<?php $__env->startSection('content'); ?>
<?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'Rekap program','description' => 'Pendaftaran, anggaran, dan rekognisi per kompetisi.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Rekap program','description' => 'Pendaftaran, anggaran, dan rekognisi per kompetisi.']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e)): ?>
<?php $attributes = $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e; ?>
<?php unset($__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e)): ?>
<?php $component = $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e; ?>
<?php unset($__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e); ?>
<?php endif; ?>
<?php ($most = max(1, $competitions->max(fn ($c) => $c->registrations->count()))); ?>
<?php $__empty_1 = true; $__currentLoopData = $competitions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <?php ($items = $c->registrations->flatMap->budgetItems); ?>
    <section class="card card-pad mt-5">
        <h2 class="card-title"><?php echo e($c->name); ?> <?php echo e($c->year); ?></h2>
        <progress max="<?php echo e($most); ?>" value="<?php echo e($c->registrations->count()); ?>" style="width:100%" aria-label="Jumlah pendaftaran"></progress>
        <p><?php echo e($c->registrations->count()); ?> pendaftaran. Anggaran Rp<?php echo e(number_format($items->sum('planned'), 0, ',', '.')); ?>, terpakai Rp<?php echo e(number_format($items->flatMap->expenses->sum('amount'), 0, ',', '.')); ?>.</p>
        <?php $__currentLoopData = $c->registrations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <p><a class="link" href="<?php echo e(route('competitions.details', $r)); ?>"><?php echo e($r->title); ?></a><?php if($r->recognition): ?>, rekognisi: <?php echo e($r->recognition->status); ?><?php endif; ?></p>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </section>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <p class="muted">Belum ada kompetisi.</p>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views\competition-recap.blade.php ENDPATH**/ ?>