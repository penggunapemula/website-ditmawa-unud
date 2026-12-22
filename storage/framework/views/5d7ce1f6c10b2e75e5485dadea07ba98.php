<?php $__env->startSection('title','Dashboard CMS'); ?>
<?php $__env->startSection('breadcrumb'); ?>
<?php if (isset($component)) { $__componentOriginale19f62b34dfe0bfdf95075badcb45bc2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale19f62b34dfe0bfdf95075badcb45bc2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.breadcrumb','data' => ['items' => [['label'=>'CMS Direktorat']]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('breadcrumb'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['items' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([['label'=>'CMS Direktorat']])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale19f62b34dfe0bfdf95075badcb45bc2)): ?>
<?php $attributes = $__attributesOriginale19f62b34dfe0bfdf95075badcb45bc2; ?>
<?php unset($__attributesOriginale19f62b34dfe0bfdf95075badcb45bc2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale19f62b34dfe0bfdf95075badcb45bc2)): ?>
<?php $component = $__componentOriginale19f62b34dfe0bfdf95075badcb45bc2; ?>
<?php unset($__componentOriginale19f62b34dfe0bfdf95075badcb45bc2); ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'Dashboard CMS','description' => 'Ringkasan konten dan aktivitas website Direktorat Kemahasiswaan.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Dashboard CMS','description' => 'Ringkasan konten dan aktivitas website Direktorat Kemahasiswaan.']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e)): ?>
<?php $attributes = $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e; ?>
<?php unset($__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e)): ?>
<?php $component = $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e; ?>
<?php unset($__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e); ?>
<?php endif; ?>
<div class="stat-grid">
    <article><span>Berita</span><strong><?php echo e($counts['news']); ?></strong><small><?php echo e($counts['published_news']); ?> dipublikasikan</small></article>
    <article><span>Pengumuman Aktif</span><strong><?php echo e($counts['active_announcements']); ?></strong><small><?php echo e($counts['announcements']); ?> total</small></article>
    <article><span>Agenda Mendatang</span><strong><?php echo e($counts['upcoming_agendas']); ?></strong><small><?php echo e($counts['agendas']); ?> total</small></article>
    <article><span>Layanan</span><strong><?php echo e($counts['services']); ?></strong><small><?php echo e($counts['documents']); ?> dokumen</small></article>
</div>
<div class="cms-action-grid">
    <a class="cms-action" href="<?php echo e(route('operator.news.create')); ?>">+ Tambah Berita</a>
    <a class="cms-action" href="<?php echo e(route('admin.announcements.create')); ?>">+ Tambah Pengumuman</a>
    <a class="cms-action" href="<?php echo e(route('operator.cms.section','agenda')); ?>">+ Kelola Agenda</a>
    <a class="cms-action" href="<?php echo e(route('operator.cms.section','organisasi')); ?>">+ Kelola Struktur</a>
</div>
<div class="cms-dashboard-grid">
    <section class="surface-card"><h2>Berita Terbaru</h2><div class="simple-list"><?php $__empty_1 = true; $__currentLoopData = $latestNews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><article><div><strong><?php echo e($item->title); ?></strong><span><?php echo e($item->status); ?></span></div><a href="<?php echo e(route('operator.news.edit',$item)); ?>">Edit</a></article><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><p>Belum ada berita.</p><?php endif; ?></div></section>
    <section class="surface-card"><h2>Agenda Mendatang</h2><div class="simple-list"><?php $__empty_1 = true; $__currentLoopData = $upcomingAgendas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><article><div><strong><?php echo e($item->title); ?></strong><span><?php echo e($item->start_at->translatedFormat('d M Y H:i')); ?></span></div></article><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><p>Belum ada agenda mendatang.</p><?php endif; ?></div></section>
</div>
<section class="surface-card"><h2>Aktivitas Terbaru</h2><div class="activity-list"><?php $__empty_1 = true; $__currentLoopData = $activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><article><span><?php echo e($activity->created_at->diffForHumans()); ?></span><div><strong><?php echo e($activity->user?->name ?? 'Sistem'); ?></strong><p><?php echo e($activity->description); ?></p></div></article><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><p>Belum ada aktivitas.</p><?php endif; ?></div></section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views\operator\dashboard.blade.php ENDPATH**/ ?>