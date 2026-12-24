<?php $__env->startSection('title','Agenda'); ?>
<?php $__env->startSection('content'); ?>
<section class="public-page-head"><span>Kegiatan</span><h1>Agenda Direktorat</h1></section>
<div class="timeline">
<?php $__empty_1 = true; $__currentLoopData = $agendas->getCollection()->groupBy(fn ($a) => $a->start_at->translatedFormat('F Y')); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $month => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <h2><?php echo e($month); ?></h2>
    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <article>
            <time datetime="<?php echo e($item->start_at->toIso8601String()); ?>"><strong><?php echo e($item->start_at->format('d')); ?></strong><span><?php echo e($item->start_at->translatedFormat('D')); ?></span></time>
            <div><h3><?php echo e($item->title); ?></h3><p><?php echo e($item->start_at->format('H:i')); ?><?php echo e($item->end_at ? ' sampai '.$item->end_at->format('H:i') : ''); ?>, <?php echo e($item->location ?: 'lokasi belum ditentukan'); ?></p>
                <button type="button" class="btn btn-secondary btn-sm" data-ics data-title="<?php echo e($item->title); ?>" data-place="<?php echo e($item->location); ?>" data-start="<?php echo e($item->start_at->utc()->format('Ymd\THis\Z')); ?>" data-end="<?php echo e(($item->end_at ?? $item->start_at->copy()->addHour())->utc()->format('Ymd\THis\Z')); ?>">Simpan ke kalender</button>
                <?php if($item->registration_url): ?><a class="btn btn-primary btn-sm" href="<?php echo e($item->registration_url); ?>" target="_blank" rel="noopener">Daftar</a><?php endif; ?>
            </div>
        </article>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <p class="empty-note">Belum ada agenda yang dipublikasikan.</p>
<?php endif; ?>
</div>
<div class="public-pagination"><?php echo e($agendas->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views/public/agenda.blade.php ENDPATH**/ ?>