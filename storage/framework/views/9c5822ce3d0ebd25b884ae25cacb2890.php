<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['conversations']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['conversations']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php ($me = auth()->user()); ?>
<section class="card chat-list">
    <div class="chat-search"><input type="search" class="input" placeholder="Cari percakapan…" data-chat-filter aria-label="Cari percakapan"></div>
    <div data-chat-items>
        <?php $__empty_1 = true; $__currentLoopData = $conversations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php ($title = $c->displayTitle($me)); ?>
            <a href="<?php echo e(route('chat.show', $c)); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['chat-item', 'is-unread' => $c->unread_count]); ?>" data-chat-title="<?php echo e(\Illuminate\Support\Str::lower($title)); ?>">
                <span class="avatar"><?php echo e(collect(preg_split('/\s+/', $title))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('')); ?></span>
                <span style="min-width:0">
                    <span class="name"><?php echo e($title); ?> <span class="chip-type"><?php echo e($c->type->label()); ?></span><?php if($c->status->value === 'completed'): ?><span class="chip-type chip-done">Selesai</span><?php endif; ?></span>
                    <span class="preview" style="display:block"><?php echo e($c->latestMessage?->body ?? ($c->latestMessage ? '📎 Lampiran' : 'Belum ada pesan')); ?></span>
                </span>
                <span class="chat-meta"><span><?php echo e($c->latestMessage?->sent_at?->diffForHumans(short: true)); ?></span><?php if($c->unread_count): ?><span class="chat-unread"><?php echo e($c->unread_count); ?></span><?php endif; ?></span>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['icon' => 'chat','title' => 'Belum ada percakapan','text' => 'Mulai percakapan dengan dosen pembimbing atau admin.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'chat','title' => 'Belum ada percakapan','text' => 'Mulai percakapan dengan dosen pembimbing atau admin.']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $attributes = $__attributesOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__attributesOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $component = $__componentOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__componentOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
        <?php endif; ?>
    </div>
</section>
<script>
document.querySelector('[data-chat-filter]')?.addEventListener('input', e => {
    const q = e.target.value.trim().toLowerCase();
    document.querySelectorAll('[data-chat-title]').forEach(el => el.style.display = el.dataset.chatTitle.includes(q) ? '' : 'none');
});
</script>
<?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views\components\chat-conversation-list.blade.php ENDPATH**/ ?>