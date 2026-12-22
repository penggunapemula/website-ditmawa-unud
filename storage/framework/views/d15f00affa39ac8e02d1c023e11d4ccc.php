<?php $__env->startSection('title', 'Live Chat Operator'); ?>
<?php $__env->startSection('content'); ?>
<h1 class="page-title">Live chat operator</h1>
<div class="lc-inbox">
    <div class="card"><?php $__empty_1 = true; $__currentLoopData = $chats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><a href="<?php echo e(route('live-chat.inbox', ['chat' => $c->id])); ?>"><?php echo e($c->name); ?> #<?php echo e($c->id); ?> (<?php echo e($c->mode === 'ai' ? 'AI' : 'Operator'); ?>)</a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><p>Belum ada percakapan.</p><?php endif; ?></div>
    <div class="card">
        <?php $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><p><strong><?php echo e(['user' => 'Pengguna', 'ai' => 'AI', 'operator' => 'Operator'][$m->sender]); ?>:</strong> <?php echo e($m->body); ?></p><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php if($active): ?>
            <form method="post" action="<?php echo e(route('live-chat.reply', $active->id)); ?>"><?php echo csrf_field(); ?><textarea class="textarea" name="body" required maxlength="2000" aria-label="Balasan"></textarea><button class="btn btn-primary">Kirim balasan</button></form>
        <?php else: ?><p>Pilih percakapan untuk membalas. Muat ulang halaman untuk melihat pesan baru.</p><?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views\live-chat\inbox.blade.php ENDPATH**/ ?>