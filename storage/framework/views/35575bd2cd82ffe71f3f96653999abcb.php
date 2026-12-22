<?php $team = $submission->team; ?>
<div class="card card-pad">
    <div class="mb-3 flex items-start justify-between gap-3">
        <h2 class="text-lg font-semibold"><?php echo e($submission->title); ?></h2>
        <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $submission->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($submission->status)]); ?>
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
        <div><dt class="text-slate-500">Tim</dt><dd><?php echo e($team->name); ?></dd></div>
        <div><dt class="text-slate-500">Skema / Periode</dt><dd><?php echo e($team->scheme->code); ?> / <?php echo e($team->period->name); ?></dd></div>
        <div><dt class="text-slate-500">Dosen pembimbing</dt><dd><?php echo e($team->supervisorUsers->pluck('name')->join(', ') ?: '-'); ?></dd></div>
        <div><dt class="text-slate-500">Anggota</dt><dd><?php echo e($team->memberUsers->pluck('name')->join(', ')); ?></dd></div>
        <div class="md:col-span-2"><dt class="text-slate-500">Abstrak</dt><dd class="whitespace-pre-line"><?php echo e($submission->abstract ?? '-'); ?></dd></div>
        <?php if($submission->simbelmawa_recorded_at): ?>
            <div><dt class="text-slate-500">Dicatat ke SIMBELMAWA</dt><dd><?php echo e($submission->simbelmawa_recorded_at->format('d M Y')); ?></dd></div>
        <?php endif; ?>
    </dl>
    <h3 class="mb-2 mt-5 text-sm font-semibold">Dokumen</h3>
    <?php if (isset($component)) { $__componentOriginal5a0c3bdcc1d8812380fea1be8c1b7c81 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5a0c3bdcc1d8812380fea1be8c1b7c81 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.document-list','data' => ['documents' => $submission->documents,'route' => 'pkm.document.download']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('document-list'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['documents' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($submission->documents),'route' => 'pkm.document.download']); ?>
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
    <?php if($submission->proposalVersions->isNotEmpty()): ?>
        <h3 class="mb-2 mt-5 text-sm font-semibold">Versi proposal</h3>
        <div class="space-y-3">
            <?php $__currentLoopData = $submission->proposalVersions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $version): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <section class="rounded border border-slate-200 p-3 text-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <strong>Versi <?php echo e($version->version_no); ?> — <?php echo e($version->title); ?></strong>
                        <?php if($version->locked_at): ?><span class="text-xs text-slate-500">Terkunci <?php echo e($version->locked_at->format('d M Y H:i')); ?></span><?php endif; ?>
                    </div>
                    <p class="mt-1 text-slate-600"><?php echo e($version->change_note ?: 'Tidak ada catatan perubahan.'); ?></p>
                    <?php if (isset($component)) { $__componentOriginal5a0c3bdcc1d8812380fea1be8c1b7c81 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5a0c3bdcc1d8812380fea1be8c1b7c81 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.document-list','data' => ['documents' => $version->documents,'route' => 'pkm.document.download']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('document-list'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['documents' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($version->documents),'route' => 'pkm.document.download']); ?>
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
                </section>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
    <?php if($submission->verifications->isNotEmpty()): ?>
        <h3 class="mb-2 mt-5 text-sm font-semibold">Catatan verifikasi</h3>
        <ul class="space-y-2 text-sm">
            <?php $__currentLoopData = $submission->verifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class="rounded bg-slate-50 p-2"><b><?php echo e($v->verifier->name); ?></b> (<?php echo e($v->stage->value === 'lecturer' ? 'Dosen' : 'Admin'); ?>) — <?php echo e($v->decision->label()); ?>

                    <?php if($v->notes): ?><div class="text-slate-600"><?php echo e($v->notes); ?></div><?php endif; ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    <?php endif; ?>
    <h3 class="mb-2 mt-5 text-sm font-semibold">Riwayat status</h3>
    <ul class="space-y-1 text-xs text-slate-600">
        <?php $__currentLoopData = $submission->histories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e($h->created_at->format('d M Y H:i')); ?> — <?php echo e($h->to_status->label()); ?> <?php if($h->changer): ?>(oleh <?php echo e($h->changer->name); ?>)<?php endif; ?></li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
</div>
<?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\app\Modules\PKM\Resources\views\partials\detail.blade.php ENDPATH**/ ?>