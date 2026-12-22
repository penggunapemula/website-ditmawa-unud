<?php $__env->startSection('title', 'Periksa Proposal PKM'); ?>
<?php $__env->startSection('breadcrumb'); ?><?php if (isset($component)) { $__componentOriginale19f62b34dfe0bfdf95075badcb45bc2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale19f62b34dfe0bfdf95075badcb45bc2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.breadcrumb','data' => ['items' => ['Verifikasi PKM' => route('pkm.admin.index'), 'Detail' => null]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('breadcrumb'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['items' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Verifikasi PKM' => route('pkm.admin.index'), 'Detail' => null])]); ?>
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
<?php use App\Modules\PKM\Enums\PkmStatus; ?>
<div class="space-y-4">
    <a href="<?php echo e(route('pkm.monitoring.show', $submission)); ?>" class="btn btn-secondary btn-sm">Pembinaan & Monev</a>
    <div><?php if (isset($component)) { $__componentOriginal91290dc5b96382ab4d23697fa0d51d2b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal91290dc5b96382ab4d23697fa0d51d2b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.chat-start','data' => ['userId' => $submission->team->leader_id,'type' => 'bantuan_admin','contextType' => 'pkm_submission','contextId' => $submission->id,'label' => 'Chat dengan Ketua Tim']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('chat-start'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['user-id' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($submission->team->leader_id),'type' => 'bantuan_admin','context-type' => 'pkm_submission','context-id' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($submission->id),'label' => 'Chat dengan Ketua Tim']); ?>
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
    <?php echo $__env->make('pkm::partials.detail', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php if($submission->nationalSubmissions->isNotEmpty()): ?>
        <section class="card card-pad">
            <h2 class="mb-3 text-sm font-semibold">Riwayat submission nasional</h2>
            <?php $__currentLoopData = $submission->nationalSubmissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nationalSubmission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <dl class="grid gap-x-6 gap-y-2 text-sm md:grid-cols-2">
                    <div><dt class="text-slate-500">Kanal eksternal</dt><dd><?php echo e($nationalSubmission->external_system); ?></dd></div>
                    <div><dt class="text-slate-500">Nomor / referensi</dt><dd><?php echo e($nationalSubmission->external_reference); ?></dd></div>
                    <div><dt class="text-slate-500">Tanggal pengajuan</dt><dd><?php echo e($nationalSubmission->submitted_at->format('d M Y H:i')); ?></dd></div>
                    <div><dt class="text-slate-500">Dicatat oleh</dt><dd><?php echo e($nationalSubmission->submittedBy->name); ?></dd></div>
                    <?php if($nationalSubmission->result_status): ?>
                        <div><dt class="text-slate-500">Hasil nasional</dt><dd><?php echo e($nationalSubmission->result_status === 'funded' ? 'Didanai' : 'Tidak didanai'); ?></dd></div>
                        <div><dt class="text-slate-500">Tanggal pengumuman</dt><dd><?php echo e($nationalSubmission->result_announcement_date->format('d M Y')); ?></dd></div>
                    <?php endif; ?>
                </dl>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </section>
    <?php endif; ?>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('verifyAsAdmin', $submission)): ?><?php if (isset($component)) { $__componentOriginal25bdaab31c39648914759b5478e10d9a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal25bdaab31c39648914759b5478e10d9a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.review-form','data' => ['action' => route('pkm.admin.verify', $submission),'title' => 'Pemeriksaan Admin (Setuju = masuk seleksi internal)']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('review-form'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('pkm.admin.verify', $submission)),'title' => 'Pemeriksaan Admin (Setuju = masuk seleksi internal)']); ?>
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

    <?php if($submission->status === PkmStatus::InternalSelection): ?>
        <section class="card card-pad space-y-4">
            <div>
                <h2 class="text-sm font-semibold">Rubrik penilaian periode <?php echo e($submission->team->period->name); ?></h2>
                <p class="mt-1 text-sm text-slate-500">Rubrik dikunci setelah reviewer pertama ditugaskan. Nilai total merupakan jumlah skor seluruh kriteria.</p>
            </div>
            <?php if($rubricCriteria->isNotEmpty()): ?>
                <ul class="space-y-2 text-sm">
                    <?php $__currentLoopData = $rubricCriteria; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $criterion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="flex justify-between gap-3"><span><b><?php echo e($criterion->code); ?> — <?php echo e($criterion->name); ?></b><?php if($criterion->description): ?><span class="block text-slate-500"><?php echo e($criterion->description); ?></span><?php endif; ?></span><span>Maks. <?php echo e($criterion->maximum_score); ?></span></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            <?php endif; ?>
            <?php if($submission->reviewerAssignments->isEmpty()): ?>
                <form method="POST" action="<?php echo e(route('pkm.admin.rubric.store', $submission)); ?>" class="grid gap-3 md:grid-cols-2">
                    <?php echo csrf_field(); ?>
                    <label class="field">Kode kriteria<input class="input" name="code" maxlength="50" required></label>
                    <label class="field">Nama kriteria<input class="input" name="name" maxlength="160" required></label>
                    <label class="field">Skor maksimum<input class="input" name="maximum_score" type="number" min="0.01" step="0.01" required></label>
                    <label class="field">Urutan<input class="input" name="sort_order" type="number" min="0" value="0"></label>
                    <label class="field md:col-span-2">Deskripsi (opsional)<textarea class="input" name="description" rows="2"></textarea></label>
                    <div><button class="btn btn-secondary btn-sm" type="submit">Tambah kriteria</button></div>
                </form>
            <?php endif; ?>
            <?php if($rubricCriteria->where('is_active', true)->isNotEmpty()): ?>
                <form method="POST" action="<?php echo e(route('pkm.admin.reviewer.assign', $submission)); ?>" class="row">
                    <?php echo csrf_field(); ?>
                    <label class="field">Tugaskan reviewer
                        <select class="input" name="reviewer_id" required>
                            <option value="">Pilih dosen</option>
                            <?php $__currentLoopData = $reviewers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reviewer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($reviewer->id); ?>"><?php echo e($reviewer->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </label>
                    <button class="btn btn-primary btn-sm" type="submit">Tugaskan</button>
                </form>
            <?php endif; ?>
            <?php if($submission->reviewerAssignments->isNotEmpty()): ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead><tr><th class="text-left">Reviewer</th><th class="text-left">Deklarasi konflik</th><th class="text-left">Status</th><th class="text-left">Penilaian</th></tr></thead>
                        <tbody>
                            <?php $__currentLoopData = $submission->reviewerAssignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($assignment->reviewer->name); ?></td>
                                    <td><?php echo e($assignment->conflict_status); ?> <?php if($assignment->conflict_notes): ?><span class="block text-xs text-slate-500"><?php echo e($assignment->conflict_notes); ?></span><?php endif; ?></td>
                                    <td><?php echo e($assignment->assignment_status); ?></td>
                                    <td>
                                        <?php if($assignment->review): ?>
                                            <?php echo e($assignment->review->total_score); ?> — <?php echo e($assignment->review->recommendation); ?>

                                            <details class="mt-1"><summary class="cursor-pointer">Rincian skor</summary>
                                                <ul class="mt-1"><?php $__currentLoopData = $assignment->review->scores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $score): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($score->criterion->name); ?>: <?php echo e($score->score); ?> / <?php echo e($score->criterion->maximum_score); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
                                            </details>
                                        <?php else: ?>
                                            —
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
        <form method="POST" action="<?php echo e(route('pkm.admin.selection.internal', $submission)); ?>" class="card card-pad row">
            <?php echo csrf_field(); ?> <span class="text-sm font-medium">Hasil seleksi internal:</span>
            <?php if($reviewReady): ?>
                <button name="passed" value="1" class="btn btn-success btn-sm">Lolos internal</button>
                <button name="passed" value="0" class="btn btn-danger btn-sm">Tidak lolos</button>
            <?php else: ?>
                <span class="text-sm text-slate-500">Lengkapi penugasan, deklarasi konflik, dan penilaian reviewer untuk membuka keputusan.</span>
            <?php endif; ?>
        </form>
    <?php elseif($submission->status === PkmStatus::ReadyToSubmit): ?>
        <form method="POST" action="<?php echo e(route('pkm.admin.selection.national-submission', $submission)); ?>" enctype="multipart/form-data" class="card card-pad space-y-3">
            <?php echo csrf_field(); ?>
            <h2 class="text-sm font-semibold">Catat submission nasional</h2>
            <div class="grid gap-3 md:grid-cols-2">
                <label class="field">Kanal eksternal
                    <input class="input" name="external_system" value="<?php echo e(old('external_system', 'Portal Belmawa')); ?>" maxlength="100" required>
                </label>
                <label class="field">Nomor / referensi submission
                    <input class="input" name="external_reference" value="<?php echo e(old('external_reference')); ?>" maxlength="120" required>
                </label>
                <label class="field">Tanggal dan waktu pengajuan
                    <input class="input" type="datetime-local" name="submitted_at" value="<?php echo e(old('submitted_at', now()->format('Y-m-d\TH:i'))); ?>" required>
                </label>
                <label class="field">Bukti submission (PDF/JPG/PNG, maks. 10 MB)
                    <input class="input" type="file" name="evidence" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" required>
                </label>
            </div>
            <div><button class="btn btn-primary btn-sm" type="submit">Simpan bukti pengajuan</button></div>
        </form>
    <?php elseif($submission->status === PkmStatus::WaitingExternal): ?>
        <form method="POST" action="<?php echo e(route('pkm.admin.selection.external', $submission)); ?>" enctype="multipart/form-data" class="card card-pad space-y-3">
            <?php echo csrf_field(); ?>
            <h2 class="text-sm font-semibold">Catat hasil seleksi nasional</h2>
            <div class="grid gap-3 md:grid-cols-2">
                <label class="field">Tanggal pengumuman resmi
                    <input class="input" type="date" name="result_announcement_date" value="<?php echo e(old('result_announcement_date')); ?>" required>
                </label>
                <label class="field">Bukti pengumuman (PDF/JPG/PNG, maks. 10 MB)
                    <input class="input" type="file" name="evidence" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" required>
                </label>
            </div>
            <div class="row">
                <button name="funded" value="1" class="btn btn-success btn-sm">Didanai</button>
                <button name="funded" value="0" class="btn btn-danger btn-sm">Tidak didanai</button>
            </div>
        </form>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\app\Modules\PKM\Resources\views\admin\show.blade.php ENDPATH**/ ?>