<?php $__env->startSection('title','Pencarian'); ?>
<?php $__env->startSection('content'); ?>
<section class="public-page-head"><span>Pencarian Publik</span><h1>Cari Informasi</h1></section>
<form class="public-filter" method="get"><input type="search" name="q" value="<?php echo e($term); ?>" placeholder="Masukkan kata kunci" required><button class="btn btn-primary">Cari</button></form>
<?php if($term !== ''): ?>
<div class="search-results">
<?php $__currentLoopData = $news; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><article><span>Berita</span><h2><a href="<?php echo e(route('public.news.show',$item)); ?>"><?php echo e($item->title); ?></a></h2></article><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__currentLoopData = $announcements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><article><span>Pengumuman</span><h2><?php echo e($item->title); ?></h2></article><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><article><span>Layanan</span><h2><a href="<?php echo e(route('public.services')); ?>"><?php echo e($item->name); ?></a></h2></article><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views/public/search.blade.php ENDPATH**/ ?>