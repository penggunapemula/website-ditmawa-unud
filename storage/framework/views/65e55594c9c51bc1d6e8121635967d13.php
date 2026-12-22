<?php if($submission->histories->isEmpty()): ?>
    <p class="muted" style="padding:1.2rem 1.4rem;font-size:.85rem">Belum ada riwayat.</p>
<?php else: ?>
    <ul class="history">
        <?php $__currentLoopData = $submission->histories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li>
                <div class="h-title"><?php echo e($h->title); ?></div>
                <div class="h-meta"><?php echo e($h->created_at->copy()->timezone(config('surat.timezone'))->locale('id')->translatedFormat('j M Y, H:i')); ?> · <?php echo e($h->changedBy?->name ?? 'Sistem'); ?><?php if($h->from_status): ?> · <?php echo e($h->from_status->label()); ?> → <?php echo e($h->to_status->label()); ?><?php endif; ?></div>
                <?php if($h->note): ?><div class="h-note"><?php echo e($h->note); ?></div><?php endif; ?>
            </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
<?php endif; ?>
<?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views\modules\surat\partials\approval-history.blade.php ENDPATH**/ ?>