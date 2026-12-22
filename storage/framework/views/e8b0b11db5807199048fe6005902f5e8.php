<?php $__env->startSection('title', 'Chat'); ?>
<?php $__env->startSection('page', 'chat'); ?>
<?php $__env->startPush('head'); ?> <?php echo app('Illuminate\Foundation\Vite')(['resources/css/pages/chat.css', 'resources/js/modules/chat.js']); ?> <?php $__env->stopPush(); ?>
<?php $__env->startSection('breadcrumb'); ?><?php if (isset($component)) { $__componentOriginale19f62b34dfe0bfdf95075badcb45bc2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale19f62b34dfe0bfdf95075badcb45bc2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.breadcrumb','data' => ['items' => ['Chat' => route('chat.index'), $conversation->displayTitle(auth()->user()) => null]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('breadcrumb'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['items' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Chat' => route('chat.index'), $conversation->displayTitle(auth()->user()) => null])]); ?>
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
<?php ($title = $conversation->displayTitle(auth()->user())); ?>
<div class="chat-window">
    <div class="chat-head">
        <div class="who">
            <span class="avatar"><?php echo e(collect(preg_split('/\s+/', $title))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('')); ?></span>
            <div style="min-width:0"><h2><?php echo e($title); ?> <span class="chip-type"><?php echo e($conversation->type->label()); ?></span></h2>
                <small><?php echo e($conversation->users->pluck('name')->join(', ')); ?><?php if($conversation->context): ?> · Terkait: <?php echo e($conversation->context->title); ?><?php endif; ?></small></div>
        </div>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('complete', $conversation)): ?>
            <?php if($conversation->isActive()): ?>
                <form method="POST" action="<?php echo e(route('chat.complete', $conversation)); ?>" data-confirm="Tandai percakapan ini selesai?"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                    <button class="btn btn-secondary btn-sm"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'check-circle']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'check-circle']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Tandai selesai</button></form>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    <div id="chat-messages" class="chat-stream"
         data-poll-url="<?php echo e(route('chat.message.index', $conversation)); ?>"
         data-conversation-id="<?php echo e($conversation->id); ?>"
         data-last-id="<?php echo e($messages->last()?->id ?? 0); ?>">
        <?php echo $__env->make('modules.chat.partials.messages', ['messages' => $messages], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
    <?php if($conversation->isActive()): ?>
        <?php if (isset($component)) { $__componentOriginal0126b87292f56bb25e9362830b39edae = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0126b87292f56bb25e9362830b39edae = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.chat-input','data' => ['conversation' => $conversation]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('chat-input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['conversation' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($conversation)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0126b87292f56bb25e9362830b39edae)): ?>
<?php $attributes = $__attributesOriginal0126b87292f56bb25e9362830b39edae; ?>
<?php unset($__attributesOriginal0126b87292f56bb25e9362830b39edae); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0126b87292f56bb25e9362830b39edae)): ?>
<?php $component = $__componentOriginal0126b87292f56bb25e9362830b39edae; ?>
<?php unset($__componentOriginal0126b87292f56bb25e9362830b39edae); ?>
<?php endif; ?>
    <?php else: ?>
        <div class="chat-closed">Percakapan telah selesai. Riwayat tetap tersimpan.</div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views\modules\chat\show.blade.php ENDPATH**/ ?>