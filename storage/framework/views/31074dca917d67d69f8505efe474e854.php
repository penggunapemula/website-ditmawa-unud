<?php $__env->startSection('title', 'Periksa Proposal PKM'); ?>
<?php $__env->startSection('breadcrumb'); ?><?php if (isset($component)) { $__componentOriginale19f62b34dfe0bfdf95075badcb45bc2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale19f62b34dfe0bfdf95075badcb45bc2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.breadcrumb','data' => ['items' => ['Bimbingan PKM' => route('pkm.dosen.supervision'), 'Detail' => null]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('breadcrumb'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['items' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Bimbingan PKM' => route('pkm.dosen.supervision'), 'Detail' => null])]); ?>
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
<div class="space-y-4">
    <div><?php if (isset($component)) { $__componentOriginal91290dc5b96382ab4d23697fa0d51d2b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal91290dc5b96382ab4d23697fa0d51d2b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.chat-start','data' => ['userId' => $submission->team->leader_id,'type' => 'bimbingan','contextType' => 'pkm_submission','contextId' => $submission->id,'label' => 'Chat dengan Ketua Tim']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('chat-start'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['user-id' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($submission->team->leader_id),'type' => 'bimbingan','context-type' => 'pkm_submission','context-id' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($submission->id),'label' => 'Chat dengan Ketua Tim']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal91290dc5b96382ab4d23697fa0d51d2b)): ?>
<?php $attributes = $__attributesOriginal91290dc5b96382ab4d23697fa0d51d2b; ?>
<?php unset($__attributesOriginal91290dc5b96382ab4d23697fa0d51d2b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal91290dc5b96382ab4d23697fa0d51d2b)): ?>
<?php $component = $__componentOriginal91290dc5b96382ab4d23697fa0d51d2b; ?>
<?php unset($__componentOriginal91290dc5b96382ab4d23697fa0d51d2b); ?>
<?php endif; ?></div>
    <?php echo $__env->make('modules.pkm.partials.detail', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('reviewAsLecturer', $submission)): ?><?php if (isset($component)) { $__componentOriginal25bdaab31c39648914759b5478e10d9a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal25bdaab31c39648914759b5478e10d9a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.review-form','data' => ['action' => route('pkm.dosen.review', $submission),'title' => 'Keputusan Dosen Pembimbing']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('review-form'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('pkm.dosen.review', $submission)),'title' => 'Keputusan Dosen Pembimbing']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal25bdaab31c39648914759b5478e10d9a)): ?>
<?php $attributes = $__attributesOriginal25bdaab31c39648914759b5478e10d9a; ?>
<?php unset($__attributesOriginal25bdaab31c39648914759b5478e10d9a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal25bdaab31c39648914759b5478e10d9a)): ?>
<?php $component = $__componentOriginal25bdaab31c39648914759b5478e10d9a; ?>
<?php unset($__componentOriginal25bdaab31c39648914759b5478e10d9a); ?>
<?php endif; ?><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views\modules\pkm\dosen\show.blade.php ENDPATH**/ ?>