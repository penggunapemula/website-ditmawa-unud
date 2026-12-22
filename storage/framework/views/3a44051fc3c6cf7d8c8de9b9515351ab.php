<?php $__env->startSection('title', 'Profil Direktorat'); ?>
<?php $__env->startSection('content'); ?>
<section class="public-page-head"><span>Profil</span><h1><?php echo e($settings['site_name']); ?></h1></section>
<article class="public-content-card">
    <p><?php echo e($settings['profile_description'] ?: 'Belum ada deskripsi profil yang dipublikasikan oleh Operator.'); ?></p>
</article>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\sistem-kemahasiswaan\resources\views/public/profile.blade.php ENDPATH**/ ?>