<?php
    $user = auth()->user();
    $count = $user->unreadNotifications()->count();
    $items = $user->notifications()->latest()->limit(6)->get();
?>
<details class="dd">
    <summary class="icon-btn bell" aria-label="Notifikasi">
        <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'bell']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'bell']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
        <?php if($count): ?><span class="bell-dot"><?php echo e($count > 9 ? '9+' : $count); ?></span><?php endif; ?>
    </summary>
    <div class="dd-panel" style="width:21rem;max-width:calc(100vw - 2rem)">
        <div class="dd-head"><span>Notifikasi</span>
            <?php if($count): ?>
                <form method="POST" action="<?php echo e(route('notifications.read-all')); ?>"><?php echo csrf_field(); ?><button class="link" style="background:none;border:0;cursor:pointer;font-size:.78rem">Tandai semua dibaca</button></form>
            <?php endif; ?>
        </div>
        <div class="notif-list">
            <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <form method="POST" action="<?php echo e(route('notifications.read', $n->id)); ?>"><?php echo csrf_field(); ?>
                    <button class="notif-item" style="<?php echo \Illuminate\Support\Arr::toCssStyles(['opacity:.6' => $n->read_at]) ?>">
                        <strong><?php echo e($n->data['title'] ?? 'Notifikasi'); ?></strong>
                        <span><?php echo e(\Illuminate\Support\Str::limit($n->data['message'] ?? '', 90)); ?></span>
                        <span><?php echo e($n->created_at->diffForHumans()); ?></span>
                    </button>
                </form>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p style="padding:1.4rem 1rem;text-align:center;font-size:.85rem" class="muted">Belum ada notifikasi.</p>
            <?php endif; ?>
        </div>
        <div class="dd-sep"></div>
        <a href="<?php echo e(route('notifications.index')); ?>" class="dd-item" style="justify-content:center;font-weight:600">Lihat semua notifikasi</a>
    </div>
</details>
<?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views\components\notification-dropdown.blade.php ENDPATH**/ ?>