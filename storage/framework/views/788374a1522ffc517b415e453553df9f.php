<?php $__env->startSection('title','Layanan'); ?>
<?php $__env->startSection('content'); ?>
<section class="k-head"><h1>Layanan Direktorat</h1><p>Temukan program kemahasiswaan, saring menurut kategori, lalu unduh daftarnya.</p></section>
<?php echo $__env->make('public.partials.flowchart', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<section id="program" class="k-section" data-programs data-export="<?php echo e(url('/layanan/ekspor')); ?>">
    <div class="prog-bar">
        <div class="prog-tabs" role="group" aria-label="Kategori">
            <button type="button" data-cat="" aria-pressed="true">Semua</button>
            <?php $__currentLoopData = $programs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><button type="button" data-cat="<?php echo e($key); ?>" aria-pressed="false"><?php echo e($key); ?> <small><?php echo e(count($group['items'])); ?></small></button><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <input class="input" type="search" placeholder="Cari program" aria-label="Cari program" data-prog-search>
        <a class="btn btn-secondary" data-prog-export="csv" href="<?php echo e(route('public.programs.export', 'csv')); ?>">Unduh CSV</a>
        <a class="btn btn-primary" data-prog-export="pdf" href="<?php echo e(route('public.programs.export', 'pdf')); ?>">Unduh PDF</a>
    </div>
    <p data-prog-count aria-live="polite"></p>
    <ul class="prog-list">
        <?php $__currentLoopData = $programs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $__currentLoopData = $group['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li data-cat="<?php echo e($key); ?>"><b class="c-<?php echo e($key); ?>"><?php echo e($item['code']); ?></b><div><h3><?php echo e($item['name']); ?></h3><p><?php echo e($item['description']); ?></p></div><span><?php echo e($item['participant']); ?></span></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
</section>
<?php if($schedule->isNotEmpty()): ?>
<h2 class="k-title">Jadwal pendaftaran</h2>
<div class="schedule"><?php $__currentLoopData = $schedule; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><article><span class="<?php echo \Illuminate\Support\Arr::toCssClasses(['pill', 'open' => $c->isOpen()]); ?>"><?php echo e($c->isOpen() ? 'Dibuka' : 'Segera'); ?></span><h3><?php echo e($c->name); ?> <?php echo e($c->year); ?></h3><p><?php echo e($c->open_at->translatedFormat('d M')); ?> sampai <?php echo e($c->close_at->translatedFormat('d M Y')); ?></p><?php if($c->isOpen()): ?><strong data-deadline="<?php echo e($c->close_at->copy()->endOfDay()->toIso8601String()); ?>"></strong><?php endif; ?></article><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
<?php endif; ?>
<h2 class="k-title">Layanan lainnya</h2>
<div class="services-grid"><?php $__empty_1 = true; $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><article><span class="quick-access-icon"><?php echo e(mb_substr($service->name,0,1)); ?></span><h2><?php echo e($service->name); ?></h2><p><?php echo e($service->short_description); ?></p><?php if($service->external_url): ?><a class="btn btn-primary btn-sm" href="<?php echo e($service->external_url); ?>" target="_blank" rel="noopener">Akses Layanan</a><?php endif; ?></article><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><p class="muted">Belum ada layanan aktif.</p><?php endif; ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views/public/services.blade.php ENDPATH**/ ?>