<?php $__env->startSection('title', $achievement->title); ?>
<?php $__env->startSection('content'); ?>
<a href="<?php echo e(route('prestasi.public.index')); ?>" class="link" style="font-size:.85rem">← Kembali</a>
<div class="mt-3 rounded-lg border bg-white p-6">
    <h1 class="page-title"><?php echo e($achievement->title); ?></h1>
    <p class="mt-1 text-sm text-slate-600"><?php echo e($achievement->student->name); ?><?php if($achievement->memberUsers->isNotEmpty()): ?>, <?php echo e($achievement->memberUsers->pluck('name')->join(', ')); ?><?php endif; ?></p>
    <dl class="mt-4 grid gap-2 text-sm md:grid-cols-2">
        <div><dt class="text-slate-500">Penyelenggara</dt><dd><?php echo e($achievement->organizer); ?></dd></div>
        <div><dt class="text-slate-500">Tanggal</dt><dd><?php echo e($achievement->event_date->translatedFormat('d F Y')); ?></dd></div>
        <div><dt class="text-slate-500">Tingkat</dt><dd><?php echo e($achievement->level->name); ?></dd></div>
        <div><dt class="text-slate-500">Capaian</dt><dd><?php echo e($achievement->rank ?? '-'); ?></dd></div>
    </dl>
    <p class="mt-4 whitespace-pre-line text-sm"><?php echo e($achievement->description); ?></p>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\app\Modules\Prestasi\Resources\views\public\show.blade.php ENDPATH**/ ?>