<?php $__env->startSection('title','Dokumen'); ?>
<?php $__env->startSection('content'); ?>
<section class="public-page-head"><span>Pusat Dokumen</span><h1>Dokumen Publik</h1></section>
<form class="public-filter" method="get"><input type="search" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari dokumen"><button class="btn btn-primary">Cari</button></form>
<div class="document-grid"><?php $__empty_1 = true; $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $document): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><article><div><span><?php echo e($document->category); ?></span><h2><?php echo e($document->title); ?></h2><p><?php echo e($document->description); ?></p></div><a class="btn btn-secondary btn-sm" href="<?php echo e(route('public.documents.download',$document)); ?>">Unduh</a></article><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><p class="muted">Belum ada dokumen publik.</p><?php endif; ?></div>
<div class="public-pagination"><?php echo e($documents->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views\public\documents.blade.php ENDPATH**/ ?>