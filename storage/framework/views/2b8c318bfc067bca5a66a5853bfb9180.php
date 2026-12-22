<?php $__env->startSection('title',$news->seo_title ?: $news->title); ?>
<?php $__env->startSection('content'); ?>
<article class="news-detail">
    <header><span><?php echo e($news->category?->name ?? 'Informasi'); ?> · <?php echo e(optional($news->published_at)->translatedFormat('d M Y')); ?></span><h1><?php echo e($news->title); ?></h1><p><?php echo e($news->excerpt); ?></p></header>
    <?php if($embed = \App\Support\VideoEmbed::url($news->video_url)): ?><iframe src="<?php echo e($embed); ?>" title="Video: <?php echo e($news->title); ?>" style="width:100%;aspect-ratio:16/9;border:0;border-radius:16px" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allow="encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe><?php endif; ?>
    <?php if($news->featured_image): ?><figure><img src="<?php echo e(asset('storage/'.$news->featured_image)); ?>" alt="<?php echo e($news->image_caption ?: $news->title); ?>"><?php if($news->image_caption): ?><figcaption><?php echo e($news->image_caption); ?></figcaption><?php endif; ?></figure><?php endif; ?>
    <div class="news-body"><?php echo $news->content; ?></div>
</article>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views\public\news\show.blade.php ENDPATH**/ ?>