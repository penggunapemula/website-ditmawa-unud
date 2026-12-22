<?php ($done = $x->reviews->whereNotNull('submitted_at')); ?>
<?php if($admin): ?>
    <?php $__currentLoopData = $x->reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div class="muted"><?php echo e($rv->reviewer->name); ?>: <?php echo e($rv->total ?? 'belum menilai'); ?></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php if(in_array($x->status, ['ADMIN_APPROVED', 'UNDER_REVIEW'])): ?>
        <form method="POST" action="<?php echo e(route('competitions.reviews.assign', $x)); ?>" class="row"><?php echo csrf_field(); ?>
            <select class="select" name="reviewer_id" required aria-label="Reviewer"><option value="">Pilih reviewer</option><?php $__currentLoopData = \App\Models\User::where('role', 'dosen')->orderBy('name')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($d->id); ?>"><?php echo e($d->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
            <button class="btn btn-secondary">Tugaskan</button>
        </form>
    <?php endif; ?>
<?php elseif($done->isNotEmpty() && ! in_array($x->status, ['UNDER_REVIEW', 'ADMIN_APPROVED'])): ?>
    <p><b>Nilai rata-rata: <?php echo e(round($done->avg('total'))); ?></b></p>
    <?php $__currentLoopData = $done; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><p class="muted">Catatan reviewer: <?php echo e($rv->notes); ?></p><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endif; ?>
<?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views\competition-scores.blade.php ENDPATH**/ ?>