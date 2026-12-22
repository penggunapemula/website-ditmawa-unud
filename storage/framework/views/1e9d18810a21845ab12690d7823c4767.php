<?php $__env->startSection('title', 'Pembinaan dan Monev PKM'); ?>
<?php $__env->startSection('breadcrumb'); ?><?php if (isset($component)) { $__componentOriginale19f62b34dfe0bfdf95075badcb45bc2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale19f62b34dfe0bfdf95075badcb45bc2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.breadcrumb','data' => ['items' => ['PKM' => null, 'Pembinaan & Monev' => null]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('breadcrumb'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['items' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['PKM' => null, 'Pembinaan & Monev' => null])]); ?>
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
<?php
    $kindLabels = [
        'mentoring_session' => 'Sesi pembinaan',
        'action_item' => 'Tindak lanjut',
        'milestone' => 'Milestone',
        'progress_report' => 'Laporan progres',
        'finding' => 'Temuan',
        'follow_up' => 'Tindak lanjut temuan',
    ];
    $isAdmin = auth()->user()->isAdmin();
?>
<div class="space-y-4">
    <section class="card card-pad">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="text-lg font-semibold"><?php echo e($submission->title); ?></h1>
                <p class="mt-1 text-sm text-slate-500"><?php echo e($submission->team->name); ?> · <?php echo e($submission->team->scheme->name); ?> · <?php echo e($submission->team->period->name); ?></p>
            </div>
            <?php if($isAdmin): ?>
                <a class="btn btn-secondary btn-sm" href="<?php echo e(route('pkm.admin.show', $submission)); ?>">Kembali ke proposal</a>
            <?php elseif(auth()->user()->isDosen() && $submission->team->isSupervisedBy(auth()->user())): ?>
                <a class="btn btn-secondary btn-sm" href="<?php echo e(route('pkm.dosen.show', $submission)); ?>">Kembali ke proposal</a>
            <?php elseif($isMember): ?>
                <a class="btn btn-secondary btn-sm" href="<?php echo e(route('pkm.mahasiswa.submission.show', $submission)); ?>">Kembali ke proposal</a>
            <?php endif; ?>
        </div>
    </section>

    <?php if($isAdmin): ?>
        <section class="card card-pad space-y-3">
            <h2 class="text-sm font-semibold">Penugasan mentor</h2>
            <form method="POST" action="<?php echo e(route('pkm.monitoring.mentor', $submission)); ?>" class="row">
                <?php echo csrf_field(); ?>
                <label class="field">Pilih dosen mentor
                    <select class="input" name="mentor_id" required>
                        <option value="">Pilih dosen aktif</option>
                        <?php $__currentLoopData = $mentors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mentor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($mentor->id); ?>"><?php echo e($mentor->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </label>
                <button class="btn btn-primary btn-sm" type="submit">Tugaskan mentor</button>
            </form>
            <ul class="space-y-1 text-sm">
                <?php $__empty_1 = true; $__currentLoopData = $submission->monitoringAssignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <li><?php echo e($assignment->mentor->name); ?> — <?php echo e($assignment->is_active ? 'Aktif' : 'Tidak aktif'); ?> (ditugaskan <?php echo e($assignment->assigned_at->format('d M Y')); ?>)</li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <li class="text-slate-500">Belum ada mentor yang ditugaskan.</li>
                <?php endif; ?>
            </ul>
        </section>
    <?php endif; ?>

    <?php if($isCoach): ?>
        <section class="card card-pad space-y-3">
            <div>
                <h2 class="text-sm font-semibold">Catat pembinaan / Monev</h2>
                <p class="mt-1 text-sm text-slate-500">Catat sesi, milestone, temuan, atau tindak lanjut beserta penanggung jawab dan tenggatnya.</p>
            </div>
            <form method="POST" enctype="multipart/form-data" action="<?php echo e(route('pkm.monitoring.entries.store', $submission)); ?>" class="grid gap-3 md:grid-cols-2">
                <?php echo csrf_field(); ?>
                <label class="field">Jenis catatan
                    <select class="input" name="kind" required>
                        <option value="mentoring_session">Sesi pembinaan</option>
                        <option value="action_item">Tindak lanjut</option>
                        <option value="milestone">Milestone</option>
                        <option value="finding">Temuan Monev</option>
                        <option value="follow_up">Tindak lanjut temuan</option>
                    </select>
                </label>
                <label class="field">Judul<input class="input" name="title" maxlength="180" required></label>
                <label class="field">Tenggat / jadwal<input class="input" name="due_at" type="datetime-local"></label>
                <label class="field">Penanggung jawab (untuk tindak lanjut)
                    <select class="input" name="assigned_to">
                        <option value="">Tidak ditentukan</option>
                        <?php $__currentLoopData = $submission->team->memberUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($member->id); ?>"><?php echo e($member->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </label>
                <label class="field">Temuan yang ditindaklanjuti
                    <select class="input" name="parent_id">
                        <option value="">Pilih jika jenis tindak lanjut temuan</option>
                        <?php $__currentLoopData = $findings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $finding): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($finding->id); ?>"><?php echo e($finding->title); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </label>
                <label class="field">Progres (0–100%)
                    <input class="input" name="progress_percent" type="number" min="0" max="100">
                </label>
                <label class="field">Tingkat temuan
                    <select class="input" name="severity">
                        <option value="">Tidak berlaku</option>
                        <option value="low">Rendah</option>
                        <option value="medium">Sedang</option>
                        <option value="high">Tinggi</option>
                    </select>
                </label>
                <label class="field md:col-span-2">Catatan / hasil / bukti<textarea class="input" name="body" rows="3" maxlength="5000"></textarea></label>
                <label class="field md:col-span-2">Lampiran bukti (PDF/JPG/PNG, maks. 10 MB per file)
                    <input class="input" name="evidence[]" type="file" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" multiple>
                </label>
                <div><button class="btn btn-primary btn-sm" type="submit">Simpan catatan</button></div>
            </form>
        </section>
    <?php endif; ?>

    <?php if($isMember): ?>
        <section class="card card-pad space-y-3">
            <h2 class="text-sm font-semibold">Kirim laporan progres</h2>
            <form method="POST" enctype="multipart/form-data" action="<?php echo e(route('pkm.monitoring.entries.store', $submission)); ?>" class="grid gap-3 md:grid-cols-2">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="kind" value="progress_report">
                <label class="field">Judul laporan<input class="input" name="title" maxlength="180" required></label>
                <label class="field">Progres keseluruhan (0–100%)
                    <input class="input" name="progress_percent" type="number" min="0" max="100" required>
                </label>
                <?php if($milestones->isNotEmpty()): ?>
                    <label class="field md:col-span-2">Milestone yang dilaporkan
                        <select class="input" name="parent_id">
                            <option value="">Laporan progres umum</option>
                            <?php $__currentLoopData = $milestones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $milestone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($milestone->id); ?>"><?php echo e($milestone->title); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </label>
                <?php endif; ?>
                <label class="field md:col-span-2">Ringkasan progres dan kendala<textarea class="input" name="body" rows="3" maxlength="5000" required></textarea></label>
                <label class="field md:col-span-2">Lampiran laporan (PDF/JPG/PNG, maks. 10 MB per file)
                    <input class="input" name="evidence[]" type="file" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" multiple>
                </label>
                <div><button class="btn btn-primary btn-sm" type="submit">Kirim laporan</button></div>
            </form>
        </section>
        <?php if($findings->isNotEmpty()): ?>
            <section class="card card-pad space-y-3">
                <h2 class="text-sm font-semibold">Tindak lanjuti temuan</h2>
                <form method="POST" action="<?php echo e(route('pkm.monitoring.entries.store', $submission)); ?>" class="grid gap-3 md:grid-cols-2">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="kind" value="follow_up">
                    <label class="field">Temuan
                        <select class="input" name="parent_id" required>
                            <option value="">Pilih temuan</option>
                            <?php $__currentLoopData = $findings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $finding): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($finding->id); ?>"><?php echo e($finding->title); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </label>
                    <label class="field">Judul tindak lanjut<input class="input" name="title" maxlength="180" required></label>
                    <label class="field md:col-span-2">Catatan<textarea class="input" name="body" rows="3" maxlength="5000"></textarea></label>
                    <div><button class="btn btn-primary btn-sm" type="submit">Catat tindak lanjut</button></div>
                </form>
            </section>
        <?php endif; ?>
    <?php endif; ?>

    <section class="card card-pad space-y-3">
        <div>
            <h2 class="text-sm font-semibold">Riwayat pembinaan dan Monev</h2>
            <p class="mt-1 text-sm text-slate-500">Mencakup sesi, laporan progres, milestone, temuan, dan tindak lanjut proposal.</p>
        </div>
        <div class="space-y-3">
            <?php $__empty_1 = true; $__currentLoopData = $submission->monitoringEntries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $entry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <article class="rounded border border-slate-200 p-3 text-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <span class="badge badge-info"><?php echo e($kindLabels[$entry->kind] ?? $entry->kind); ?></span>
                            <strong class="ml-1"><?php echo e($entry->title); ?></strong>
                        </div>
                        <span class="text-xs text-slate-500"><?php echo e($entry->created_at->format('d M Y H:i')); ?></span>
                    </div>
                    <?php if($entry->body): ?><p class="mt-2 whitespace-pre-line text-slate-700"><?php echo e($entry->body); ?></p><?php endif; ?>
                    <div class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-500">
                        <span>Pencatat: <?php echo e($entry->creator?->name ?? 'Akun dihapus'); ?></span>
                        <?php if($entry->assignee): ?><span>Penanggung jawab: <?php echo e($entry->assignee->name); ?></span><?php endif; ?>
                        <?php if($entry->due_at): ?><span>Tenggat/jadwal: <?php echo e($entry->due_at->format('d M Y H:i')); ?></span><?php endif; ?>
                        <?php if(!is_null($entry->progress_percent)): ?><span>Progres: <?php echo e($entry->progress_percent); ?>%</span><?php endif; ?>
                        <?php if($entry->severity): ?><span>Tingkat temuan: <?php echo e(ucfirst($entry->severity)); ?></span><?php endif; ?>
                        <?php if($entry->parent): ?><span>Terkait: <?php echo e($entry->parent->title); ?></span><?php endif; ?>
                        <?php if($entry->completed_at): ?><span>Selesai: <?php echo e($entry->completed_at->format('d M Y H:i')); ?></span><?php endif; ?>
                    </div>
                    <?php if($entry->evidence->isNotEmpty()): ?>
                        <ul class="mt-2 space-y-1">
                            <?php $__currentLoopData = $entry->evidence; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $evidence): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><a class="text-blue-700 underline" href="<?php echo e(route('pkm.monitoring.evidence.download', $evidence)); ?>"><?php echo e($evidence->original_name); ?></a></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    <?php endif; ?>
                    <?php if(in_array($entry->kind, ['action_item', 'milestone', 'follow_up'], true) && $entry->status !== 'completed'): ?>
                        <?php if($entry->assigned_to === auth()->id() || $isCoach): ?>
                            <form method="POST" action="<?php echo e(route('pkm.monitoring.entries.complete', [$submission, $entry])); ?>" class="mt-2">
                                <?php echo csrf_field(); ?><button class="btn btn-secondary btn-sm" type="submit">Tandai selesai</button>
                            </form>
                        <?php endif; ?>
                    <?php endif; ?>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-sm text-slate-500">Belum ada aktivitas pembinaan atau Monev.</p>
            <?php endif; ?>
        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\app\Modules\PKM\Resources\views\monitoring\show.blade.php ENDPATH**/ ?>