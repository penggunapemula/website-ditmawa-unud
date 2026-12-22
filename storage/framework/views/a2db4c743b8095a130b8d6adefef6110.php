<?php $__env->startSection('title','Sistem Informasi'); ?>
<?php $__env->startSection('content'); ?>
<section class="public-page-head"><span>Portal</span><h1>Sistem Informasi Universitas Udayana</h1></section>
<div class="quick-access-grid page"><?php $__empty_1 = true; $__currentLoopData = $links; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><a class="quick-access-card" href="<?php echo e($link->url); ?>" target="<?php echo e($link->target); ?>" rel="noopener"><span class="quick-access-icon"><?php echo e(mb_substr($link->name,0,1)); ?></span><div><h3><?php echo e($link->name); ?></h3><p><?php echo e($link->description); ?></p></div><span>→</span></a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><p class="muted">Belum ada tautan sistem yang dipublikasikan.</p><?php endif; ?></div>
<?php echo $__env->make('public.partials.portals', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\sistem-kemahasiswaan\resources\views/public/systems.blade.php ENDPATH**/ ?>