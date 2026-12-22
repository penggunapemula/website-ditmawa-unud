<?php $__env->startSection('title', 'Detail Prestasi'); ?>
<?php $__env->startSection('breadcrumb'); ?><?php if (isset($component)) { $__componentOriginale19f62b34dfe0bfdf95075badcb45bc2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale19f62b34dfe0bfdf95075badcb45bc2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.breadcrumb','data' => ['items' => ['Prestasi' => route('prestasi.mahasiswa.index'), 'Detail' => null]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('breadcrumb'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['items' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Prestasi' => route('prestasi.mahasiswa.index'), 'Detail' => null])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale19f62b34dfe0bfdf95075badcb45bc2)): ?>
<?php $attributes = $__attributesOriginale19f62b34dfe0bfdf95075badcb45bc2; ?>
<?php unset($__attributesOriginale19f62b34dfe0bfdf95075badcb45bc2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale19f62b34dfe0bfdf95075badcb45bc2)): ?>
<?php $component = $__componentOriginale19f62b34dfe0bfdf95075badcb45bc2; ?>
<?php unset($__componentOriginale19f62b34dfe0bfdf95075badcb45bc2); ?>
<?php endif; ?><?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => $__env->yieldContent('title')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($__env->yieldContent('title'))]); ?>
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
<?php $adminId = \App\Models\User::role(\App\Enums\UserRole::Admin)->where('is_active', true)->value('id'); ?>
<div class="mb-4 flex flex-wrap gap-2">
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $achievement)): ?><a href="<?php echo e(route('prestasi.mahasiswa.edit', $achievement)); ?>" class="btn btn-secondary btn-sm">Ubah data</a><?php endif; ?>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('submit', $achievement)): ?>
        <form method="POST" action="<?php echo e(route('prestasi.mahasiswa.submit', $achievement)); ?>"><?php echo csrf_field(); ?>
            <button class="btn btn-success btn-sm">Kirim pengajuan</button></form>
    <?php endif; ?>
    <?php if($achievement->supervisor_id): ?>
        <?php if (isset($component)) { $__componentOriginal91290dc5b96382ab4d23697fa0d51d2b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal91290dc5b96382ab4d23697fa0d51d2b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.chat-start','data' => ['userId' => $achievement->supervisor_id,'type' => 'bimbingan','contextType' => 'achievement','contextId' => $achievement->id,'label' => 'Chat dengan Dosen']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('chat-start'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['user-id' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($achievement->supervisor_id),'type' => 'bimbingan','context-type' => 'achievement','context-id' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($achievement->id),'label' => 'Chat dengan Dosen']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal91290dc5b96382ab4d23697fa0d51d2b)): ?>
<?php $attributes = $__attributesOriginal91290dc5b96382ab4d23697fa0d51d2b; ?>
<?php unset($__attributesOriginal91290dc5b96382ab4d23697fa0d51d2b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal91290dc5b96382ab4d23697fa0d51d2b)): ?>
<?php $component = $__componentOriginal91290dc5b96382ab4d23697fa0d51d2b; ?>
<?php unset($__componentOriginal91290dc5b96382ab4d23697fa0d51d2b); ?>
<?php endif; ?>
    <?php endif; ?>
    <?php if($adminId): ?>
        <?php if (isset($component)) { $__componentOriginal91290dc5b96382ab4d23697fa0d51d2b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal91290dc5b96382ab4d23697fa0d51d2b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.chat-start','data' => ['userId' => $adminId,'type' => 'bantuan_admin','contextType' => 'achievement','contextId' => $achievement->id,'label' => 'Chat dengan Admin']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('chat-start'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['user-id' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($adminId),'type' => 'bantuan_admin','context-type' => 'achievement','context-id' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($achievement->id),'label' => 'Chat dengan Admin']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal91290dc5b96382ab4d23697fa0d51d2b)): ?>
<?php $attributes = $__attributesOriginal91290dc5b96382ab4d23697fa0d51d2b; ?>
<?php unset($__attributesOriginal91290dc5b96382ab4d23697fa0d51d2b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal91290dc5b96382ab4d23697fa0d51d2b)): ?>
<?php $component = $__componentOriginal91290dc5b96382ab4d23697fa0d51d2b; ?>
<?php unset($__componentOriginal91290dc5b96382ab4d23697fa0d51d2b); ?>
<?php endif; ?>
    <?php endif; ?>
</div>
<?php echo $__env->make('modules.prestasi.partials.detail', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views\modules\prestasi\mahasiswa\show.blade.php ENDPATH**/ ?>