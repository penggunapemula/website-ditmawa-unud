<div class="card card-pad">
    <div class="mb-3 flex items-start justify-between gap-3">
        <h2 class="text-lg font-semibold"><?php echo e($achievement->title); ?></h2>
        <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $achievement->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($achievement->status)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $attributes = $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $component = $__componentOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
    </div>
    <dl class="grid gap-x-6 gap-y-2 text-sm md:grid-cols-2">
        <div><dt class="text-slate-500">Pengaju</dt><dd><?php echo e($achievement->student->name); ?></dd></div>
        <div><dt class="text-slate-500">Dosen verifikator</dt><dd><?php echo e($achievement->supervisor?->name ?? '-'); ?></dd></div>
        <div><dt class="text-slate-500">Penyelenggara</dt><dd><?php echo e($achievement->organizer); ?></dd></div>
        <div><dt class="text-slate-500">Tanggal</dt><dd><?php echo e($achievement->event_date->translatedFormat('d F Y')); ?></dd></div>
        <div><dt class="text-slate-500">Kategori / Tingkat</dt><dd><?php echo e($achievement->category->name); ?> / <?php echo e($achievement->level->name); ?></dd></div>
        <div><dt class="text-slate-500">Capaian</dt><dd><?php echo e($achievement->rank ?? '-'); ?></dd></div>
        <div class="md:col-span-2"><dt class="text-slate-500">Anggota kelompok</dt><dd><?php echo e($achievement->memberUsers->pluck('name')->join(', ') ?: '-'); ?></dd></div>
        <div class="md:col-span-2"><dt class="text-slate-500">Deskripsi</dt><dd class="whitespace-pre-line"><?php echo e($achievement->description ?? '-'); ?></dd></div>
    </dl>
    <h3 class="mb-2 mt-5 text-sm font-semibold">Dokumen</h3>
    <?php if (isset($component)) { $__componentOriginal5a0c3bdcc1d8812380fea1be8c1b7c81 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5a0c3bdcc1d8812380fea1be8c1b7c81 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.document-list','data' => ['documents' => $achievement->documents,'route' => 'prestasi.document.download']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('document-list'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['documents' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($achievement->documents),'route' => 'prestasi.document.download']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5a0c3bdcc1d8812380fea1be8c1b7c81)): ?>
<?php $attributes = $__attributesOriginal5a0c3bdcc1d8812380fea1be8c1b7c81; ?>
<?php unset($__attributesOriginal5a0c3bdcc1d8812380fea1be8c1b7c81); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5a0c3bdcc1d8812380fea1be8c1b7c81)): ?>
<?php $component = $__componentOriginal5a0c3bdcc1d8812380fea1be8c1b7c81; ?>
<?php unset($__componentOriginal5a0c3bdcc1d8812380fea1be8c1b7c81); ?>
<?php endif; ?>
    <?php if($achievement->verifications->isNotEmpty()): ?>
        <h3 class="mb-2 mt-5 text-sm font-semibold">Catatan verifikasi</h3>
        <ul class="space-y-2 text-sm">
            <?php $__currentLoopData = $achievement->verifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class="rounded bg-slate-50 p-2"><b><?php echo e($v->verifier->name); ?></b> (<?php echo e($v->stage->value === 'lecturer' ? 'Dosen' : 'Admin'); ?>) — <?php echo e($v->decision->label()); ?>

                    <?php if($v->notes): ?><div class="text-slate-600"><?php echo e($v->notes); ?></div><?php endif; ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    <?php endif; ?>
    <h3 class="mb-2 mt-5 text-sm font-semibold">Riwayat status</h3>
    <ul class="space-y-1 text-xs text-slate-600">
        <?php $__currentLoopData = $achievement->histories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e($h->created_at->format('d M Y H:i')); ?> — <?php echo e($h->to_status->label()); ?> <?php if($h->changer): ?>(oleh <?php echo e($h->changer->name); ?>)<?php endif; ?></li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
</div>
<?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\app\Modules\Prestasi\Resources\views\partials\detail.blade.php ENDPATH**/ ?>