<?php $__env->startSection('title', $announcement->title); ?>
<?php $__env->startSection('meta_description', $announcement->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($announcement->body), 160)); ?>
<?php $__env->startSection('content'); ?>
<article class="news-detail">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="<?php echo e(route('home')); ?>">Beranda</a><span>/</span><a href="<?php echo e(route('public.announcements')); ?>">Pengumuman</a><span>/</span><span><?php echo e($announcement->title); ?></span></nav>
    <header>
        <span><?php echo e($announcement->category); ?> · <?php echo e(optional($announcement->published_at)->translatedFormat('d M Y')); ?></span>
        <?php if($announcement->announcement_number): ?><p>Nomor: <?php echo e($announcement->announcement_number); ?></p><?php endif; ?>
        <h1><?php echo e($announcement->title); ?></h1>
        <?php if($announcement->excerpt): ?><p><?php echo e($announcement->excerpt); ?></p><?php endif; ?>
    </header>
    <div class="news-body"><?php echo nl2br(e($announcement->body)); ?></div>
    <?php if($announcement->attachment): ?>
        <div class="document-grid"><article><div><span>Lampiran</span><h2>Unduh lampiran pengumuman</h2></div><a class="btn btn-primary btn-sm" href="<?php echo e(asset('storage/'.$announcement->attachment)); ?>" target="_blank" rel="noopener">Unduh</a></article></div>
    <?php endif; ?>
    <?php if($announcement->external_url): ?><p><a class="text-link" href="<?php echo e($announcement->external_url); ?>" target="_blank" rel="noopener">Buka tautan tambahan →</a></p><?php endif; ?>
</article>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views\public\announcement-show.blade.php ENDPATH**/ ?>