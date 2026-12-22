<?php $__env->startSection('title', 'Informasi PKM'); ?>
<?php $__env->startSection('content'); ?>
<h1 class="page-title" style="margin-bottom:1rem">Informasi PKM</h1>
<h2 class="mb-2 font-semibold">Periode dibuka</h2>
<ul class="mb-6 text-sm"><?php $__empty_1 = true; $__currentLoopData = $periods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><li><?php echo e($p->name); ?>: <?php echo e($p->open_at->format('d M Y')); ?> – <?php echo e($p->close_at->format('d M Y')); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><li class="text-slate-500">Tidak ada periode yang dibuka.</li><?php endif; ?></ul>
<h2 class="mb-2 font-semibold">Skema PKM</h2>
<div class="mb-6 grid gap-3 md:grid-cols-2">
    <?php $__currentLoopData = $schemes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div class="rounded-lg border bg-white p-3 text-sm"><b><?php echo e($s->code); ?></b> — <?php echo e($s->name); ?><div class="text-xs text-slate-500"><?php echo e($s->min_members); ?>–<?php echo e($s->max_members); ?> anggota</div></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<h2 class="mb-2 font-semibold">Proposal yang didanai</h2>
<ul class="text-sm"><?php $__empty_1 = true; $__currentLoopData = $funded; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><li><?php echo e($f->title); ?> (<?php echo e($f->team->scheme->code); ?>)</li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><li class="text-slate-500">Belum ada.</li><?php endif; ?></ul>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\app\Modules\PKM\Providers/../Resources/views/public/index.blade.php ENDPATH**/ ?>