<?php $__env->startSection('title', 'Review Kompetisi'); ?>
<?php $__env->startSection('content'); ?>
<section class="unud-hero"><h1>Review Kompetisi</h1><p><?php echo e($reviews->whereNull('submitted_at')->count()); ?> penilaian menunggu Anda.</p></section>
<div class="stack">
<?php $__empty_1 = true; $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <article class="card card-pad">
        <strong><?php echo e($rv->registration->title); ?></strong>
        <div class="muted"><?php echo e($rv->registration->competition->name); ?>. <a class="link" href="<?php echo e(route('competitions.file', $rv->registration)); ?>">Unduh proposal</a></div>
        <?php if($rv->submitted_at): ?>
            <p>Nilai akhir <?php echo e($rv->total); ?>. Penilaian terkunci.</p>
        <?php elseif($rv->registration->status !== 'UNDER_REVIEW'): ?>
            <p>Menunggu admin membuka tahap review.</p>
        <?php else: ?>
            <form method="POST" action="<?php echo e(route('competitions.reviews.submit', $rv)); ?>" class="stack"><?php echo csrf_field(); ?>
                <?php $__currentLoopData = \App\Models\CompetitionReview::rubricFor($rv->registration->competition->name); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $w): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><label><?php echo e($k); ?> (bobot <?php echo e($w); ?>%)<input class="input" type="number" min="0" max="100" name="scores[<?php echo e($k); ?>]" value="<?php echo e(old("scores.$k")); ?>" required></label><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <label>Catatan<textarea class="textarea" name="notes" required><?php echo e(old('notes')); ?></textarea></label>
                <label><input type="checkbox" name="no_conflict" value="1" required> Saya tidak memiliki konflik kepentingan.</label>
                <button class="btn btn-primary">Kirim dan kunci nilai</button>
            </form>
        <?php endif; ?>
    </article>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <p class="card card-pad">Belum ada penugasan dari admin.</p>
<?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views\competition-reviews.blade.php ENDPATH**/ ?>