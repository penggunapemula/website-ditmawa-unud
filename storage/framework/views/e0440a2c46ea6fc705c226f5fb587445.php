<?php $__env->startSection('title', 'Review Proposal PKM'); ?>
<?php $__env->startSection('breadcrumb'); ?><?php if (isset($component)) { $__componentOriginale19f62b34dfe0bfdf95075badcb45bc2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale19f62b34dfe0bfdf95075badcb45bc2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.breadcrumb','data' => ['items' => ['Review Proposal PKM' => route('pkm.dosen.reviewer.index'), 'Detail' => null]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('breadcrumb'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['items' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Review Proposal PKM' => route('pkm.dosen.reviewer.index'), 'Detail' => null])]); ?>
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
<div class="space-y-4">
    <section class="card card-pad">
        <h1 class="text-lg font-semibold"><?php echo e($assignment->submission->title); ?></h1>
        <p class="mt-1 text-sm text-slate-500"><?php echo e($assignment->submission->team->name); ?> · <?php echo e($assignment->submission->team->scheme->code); ?> · <?php echo e($assignment->submission->team->period->name); ?></p>
        <?php if($assignment->conflict_status === \App\Modules\PKM\Models\PkmReviewerAssignment::CONFLICT_UNDECLARED): ?>
            <p class="mt-3 text-sm">Sebelum melihat berkas, nyatakan apakah Anda memiliki konflik kepentingan terhadap tim atau proposal ini.</p>
        <?php endif; ?>
    </section>

    <?php if($assignment->conflict_status === \App\Modules\PKM\Models\PkmReviewerAssignment::CONFLICT_UNDECLARED): ?>
        <form method="POST" action="<?php echo e(route('pkm.dosen.reviewer.conflict', $assignment)); ?>" class="card card-pad space-y-3">
            <?php echo csrf_field(); ?>
            <label class="field">Catatan konflik (wajib bila menyatakan konflik)
                <textarea class="input" name="notes" rows="3" maxlength="2000"><?php echo e(old('notes')); ?></textarea>
            </label>
            <div class="row">
                <button class="btn btn-success btn-sm" type="submit" name="has_conflict" value="0">Tidak ada konflik</button>
                <button class="btn btn-danger btn-sm" type="submit" name="has_conflict" value="1">Saya memiliki konflik</button>
            </div>
        </form>
    <?php elseif($assignment->conflict_status === \App\Modules\PKM\Models\PkmReviewerAssignment::CONFLICT_NONE): ?>
        <?php echo $__env->make('pkm::partials.detail', ['submission' => $assignment->submission], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php if($assignment->review): ?>
            <section class="card card-pad">
                <h2 class="text-sm font-semibold">Penilaian terkirim dan terkunci</h2>
                <p class="mt-2 text-sm">Skor total: <strong><?php echo e($assignment->review->total_score); ?></strong> · Rekomendasi: <?php echo e($assignment->review->recommendation); ?></p>
                <?php if($assignment->review->notes): ?><p class="mt-2 text-sm"><?php echo e($assignment->review->notes); ?></p><?php endif; ?>
                <ul class="mt-3 space-y-2 text-sm">
                    <?php $__currentLoopData = $assignment->review->scores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $score): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($score->criterion->name); ?>: <?php echo e($score->score); ?> / <?php echo e($score->criterion->maximum_score); ?> <?php if($score->comment): ?><span class="block text-slate-500"><?php echo e($score->comment); ?></span><?php endif; ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </section>
        <?php else: ?>
            <form method="POST" action="<?php echo e(route('pkm.dosen.reviewer.submit', $assignment)); ?>" class="card card-pad space-y-4">
                <?php echo csrf_field(); ?>
                <h2 class="text-sm font-semibold">Rubrik penilaian</h2>
                <?php $__currentLoopData = $criteria; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $criterion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <fieldset class="rounded border border-slate-200 p-3">
                        <legend class="px-1 text-sm font-medium"><?php echo e($criterion->code); ?> — <?php echo e($criterion->name); ?> <span class="text-slate-500">(maks. <?php echo e($criterion->maximum_score); ?>)</span></legend>
                        <?php if($criterion->description): ?><p class="mb-2 text-sm text-slate-500"><?php echo e($criterion->description); ?></p><?php endif; ?>
                        <input type="hidden" name="scores[<?php echo e($index); ?>][criterion_id]" value="<?php echo e($criterion->id); ?>">
                        <div class="grid gap-3 md:grid-cols-2">
                            <label class="field">Skor
                                <input class="input" type="number" name="scores[<?php echo e($index); ?>][score]" min="0" max="<?php echo e($criterion->maximum_score); ?>" step="0.01" required>
                            </label>
                            <label class="field">Komentar kriteria (opsional)
                                <input class="input" name="scores[<?php echo e($index); ?>][comment]" maxlength="2000">
                            </label>
                        </div>
                    </fieldset>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <label class="field">Rekomendasi
                    <select class="input" name="decision" required>
                        <option value="approved">Direkomendasikan</option>
                        <option value="needs_revision">Perlu revisi</option>
                        <option value="rejected">Tidak direkomendasikan</option>
                    </select>
                </label>
                <label class="field">Catatan review
                    <textarea class="input" name="notes" rows="4" maxlength="5000"></textarea>
                </label>
                <p class="text-xs text-slate-500">Penilaian tidak dapat diubah setelah dikirim. Koreksi memerlukan mekanisme pembukaan kembali yang tercatat.</p>
                <button class="btn btn-primary" type="submit">Kirim dan kunci penilaian</button>
            </form>
        <?php endif; ?>
    <?php else: ?>
        <section class="card card-pad">
            <h2 class="text-sm font-semibold">Konflik kepentingan dicatat</h2>
            <p class="mt-2 text-sm text-slate-500">Akses dokumen telah ditutup. Admin akan menugaskan reviewer pengganti.</p>
        </section>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\app\Modules\PKM\Resources\views\dosen\reviewer-show.blade.php ENDPATH**/ ?>