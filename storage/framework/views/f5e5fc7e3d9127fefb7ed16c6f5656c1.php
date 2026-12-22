<?php $__env->startSection('title', 'Portofolio'); ?>
<?php $__env->startSection('content'); ?>
<section class="unud-hero"><h1><?php echo e($me->name); ?></h1><p><?php echo e($achievements->count()); ?> prestasi terverifikasi dan <?php echo e($registrations->count()); ?> keikutsertaan kompetisi.</p></section>
<div class="comp-grid">
<?php $__currentLoopData = $achievements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><article class="card comp"><span class="badge badge-gold"><?php echo e($a->rank); ?></span><h2><?php echo e($a->title); ?></h2><p class="muted"><?php echo e($a->organizer); ?></p></article><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__currentLoopData = $registrations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><article class="card comp"><span class="badge badge-info"><?php echo e($x::LABEL[$x->status]); ?></span><h2><?php echo e($x->title); ?></h2><p class="muted"><?php echo e($x->competition->name); ?> <?php echo e($x->competition->year); ?></p></article><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php if($achievements->isEmpty() && $registrations->isEmpty()): ?><p class="card card-pad">Portofolio terisi setelah Anda mendaftar kompetisi atau prestasi Anda disetujui.</p><?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views\portfolio.blade.php ENDPATH**/ ?>