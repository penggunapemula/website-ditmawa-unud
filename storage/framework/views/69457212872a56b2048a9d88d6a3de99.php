<?php ($children = $tree->where('parent_id', $n->id)); ?>
<li>
    <button type="button" class="org-node tone-<?php echo e(min($depth, 3)); ?>" data-name="<?php echo e($n->name); ?>" data-info="<?php echo e(collect([$n->title, $n->description, $n->email, $n->phone])->filter()->implode("\n")); ?>">
        <i class="org-face"><?php if($n->photo): ?><img src="<?php echo e(asset('storage/'.$n->photo)); ?>" alt=""><?php else: ?><svg viewBox="0 0 64 64" aria-hidden="true"><circle cx="32" cy="24" r="12" fill="#f4c29b"/><path d="M20 23c0-18 24-18 24 0-6 0-10-3-12-6-2 4-6 6-12 6Z" fill="#25304f"/><path d="M8 64c0-35 48-35 48 0Z" fill="#25304f"/><path d="m27 39 5 6 5-6-1 25h-8Z" fill="#fff"/></svg><?php endif; ?></i>
        <span class="org-card"><strong><?php echo e($n->name); ?></strong><small><?php echo e($n->title); ?></small></span>
    </button>
    <?php if($children->isNotEmpty()): ?>
        <ul class="<?php echo \Illuminate\Support\Arr::toCssClasses(['is-stack' => $depth >= 1 && $children->every(fn ($c) => $tree->where('parent_id', $c->id)->isEmpty())]); ?>"><?php $__currentLoopData = $children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo $__env->make('public.org-node', ['n' => $child, 'depth' => $depth + 1], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
    <?php endif; ?>
</li>
<?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views/public/org-node.blade.php ENDPATH**/ ?>