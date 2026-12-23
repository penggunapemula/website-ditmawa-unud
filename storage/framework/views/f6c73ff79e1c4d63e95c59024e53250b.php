<?php $__env->startSection('title', 'Visi dan Misi'); ?>
<?php $__env->startSection('content'); ?>
<section class="public-page-head"><span>Identitas Institusi</span><h1>Visi dan Misi</h1></section>
<div class="vision-grid">
    <article><span>Visi</span><h2><?php echo e($settings['vision'] ?: 'Visi resmi dapat dikelola oleh Operator.'); ?></h2></article>
    <article><span>Misi</span><ul class="mission"><?php $__currentLoopData = array_filter(array_map('trim', preg_split('/\R/', $settings['mission'] ?: 'Informasi misi resmi belum dipublikasikan.'))); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($line); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></article>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views/public/vision.blade.php ENDPATH**/ ?>