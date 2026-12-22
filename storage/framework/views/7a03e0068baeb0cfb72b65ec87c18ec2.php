<?php $__env->startSection('title', 'Rincian program'); ?>
<?php $__env->startSection('content'); ?>
<?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => $registration->title,'description' => $registration->competition->name.' - '.\App\Models\CompetitionRegistration::LABEL[$registration->status]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($registration->title),'description' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($registration->competition->name.' - '.\App\Models\CompetitionRegistration::LABEL[$registration->status])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e)): ?>
<?php $attributes = $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e; ?>
<?php unset($__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e)): ?>
<?php $component = $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e; ?>
<?php unset($__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e); ?>
<?php endif; ?>
<nav class="section-nav" aria-label="Bagian halaman"><?php $__currentLoopData = ['rincian' => 'Rincian', 'tim' => 'Tim', 'logbook' => 'Logbook', 'anggaran' => 'Anggaran', 'rekognisi' => 'Rekognisi']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><a class="btn btn-secondary btn-sm" href="#<?php echo e($id); ?>"><?php echo e($label); ?></a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></nav>
<form id="rincian" class="card card-pad" method="post" action="<?php echo e(route('competitions.details.update', $registration)); ?>">
    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
    <div class="grid gap-3 md:grid-cols-2">
        <?php $__empty_1 = true; $__currentLoopData = $fields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => [$label, $type]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php ($value = old("details.$key", $registration->details[$key] ?? '')); ?>
            <label class="field <?php echo e($type === 't' ? 'md:col-span-2' : ''); ?>"><span class="field-label"><?php echo e($label); ?></span>
                <?php if($type === 't'): ?><textarea class="textarea" name="details[<?php echo e($key); ?>]" rows="3" <?php if(! $editable): echo 'disabled'; endif; ?>><?php echo e($value); ?></textarea>
                <?php else: ?><input class="input" type="<?php echo e($type === 'n' ? 'number' : 'text'); ?>" min="0" name="details[<?php echo e($key); ?>]" value="<?php echo e($value); ?>" <?php if(! $editable): echo 'disabled'; endif; ?>><?php endif; ?>
                <?php $__errorArgs = ["details.$key"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </label>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="muted">Program ini belum memiliki rincian khusus.</p>
        <?php endif; ?>
    </div>
    <?php if($editable && $fields): ?><button class="btn btn-primary mt-5">Simpan rincian</button><?php endif; ?>
</form>
<?php ($leader = $registration->user_id === auth()->id()); ?>
<?php ($done = $registration->reports->whereNotNull('percent')->max('percent') ?? 0); ?>
<section id="tim" class="card card-pad mt-5">
    <h2 class="card-title">Tim</h2>
    <p><?php echo e($registration->user->name); ?> (ketua)</p>
    <?php $__currentLoopData = $registration->teamMembers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="row"><?php echo e($member->name); ?>

            <?php if($leader && in_array($registration->status, ['SUBMITTED_INTERNAL', 'RETURNED'])): ?>
                <form method="post" action="<?php echo e(route('competitions.members.remove', [$registration, $member])); ?>"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-ghost btn-sm">Hapus</button></form>
            <?php endif; ?>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php if($leader && in_array($registration->status, ['SUBMITTED_INTERNAL', 'RETURNED'])): ?>
        <form class="row" method="post" action="<?php echo e(route('competitions.members.add', $registration)); ?>"><?php echo csrf_field(); ?>
            <input class="input" type="email" name="email" placeholder="Email mahasiswa" required><button class="btn btn-secondary">Tambah anggota</button>
        </form>
        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    <?php endif; ?>
</section>
<section id="logbook" class="card card-pad mt-5">
    <h2 class="card-title">Logbook dan milestone</h2>
    <progress max="100" value="<?php echo e($done); ?>" style="width:100%" aria-label="Milestone tercapai"></progress>
    <p class="muted">Milestone terkirim: <?php echo e($done); ?>%</p>
    <?php $__empty_1 = true; $__currentLoopData = $registration->reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <p><b><?php echo e($report->percent ? "Milestone $report->percent%" : 'Logbook'); ?></b>, <?php echo e($report->created_at->format('d M Y')); ?><br><?php echo e($report->note); ?>

            <?php if($report->file_path): ?><br><a class="link" href="<?php echo e(route('competitions.reports.evidence', [$registration, $report])); ?>">Unduh bukti</a><?php endif; ?></p>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="muted">Belum ada catatan.</p>
    <?php endif; ?>
    <?php if($leader && ! in_array($registration->status, ['CLOSED', 'NOT_SELECTED_INTERNAL'])): ?>
        <form class="space-y-3" method="post" enctype="multipart/form-data" action="<?php echo e(route('competitions.reports.add', $registration)); ?>"><?php echo csrf_field(); ?>
            <select class="select" name="percent" aria-label="Jenis laporan"><option value="">Logbook</option><?php $__currentLoopData = [30, 60, 90, 100]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($p); ?>">Milestone <?php echo e($p); ?>%</option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
            <textarea class="textarea" name="note" rows="3" placeholder="Kegiatan dan hasil" required></textarea>
            <input class="input" type="file" name="evidence" accept=".pdf,.jpg,.jpeg,.png">
            <?php $__currentLoopData = ['percent', 'note', 'evidence']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <?php $__errorArgs = [$f];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="field-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <button class="btn btn-primary">Kirim laporan</button>
        </form>
    <?php endif; ?>
</section>
<?php echo $__env->make('competition-budget', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php ($rec = $registration->recognition); ?>
<section id="rekognisi" class="card card-pad mt-5">
    <h2 class="card-title">Rekognisi</h2>
    <?php if($rec): ?>
        <p><span class="badge"><?php echo e($rec->status); ?></span> <?php echo e($rec->request); ?></p>
        <?php if($rec->response): ?><p>Tanggapan: <?php echo e($rec->response); ?></p><?php endif; ?>
        <?php if($rec->status === 'Diajukan' && auth()->user()->role->value === 'admin'): ?>
            <form class="space-y-3" method="post" action="<?php echo e(route('competitions.recognition.decide', $registration)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <textarea class="textarea" name="response" placeholder="Dasar keputusan" required></textarea>
                <button class="btn btn-success" name="status" value="Disetujui">Setujui</button>
                <button class="btn btn-secondary" name="status" value="Ditolak">Tolak</button>
            </form>
        <?php endif; ?>
    <?php elseif($leader && $registration->status === 'ACHIEVEMENT_VERIFIED'): ?>
        <form class="space-y-3" method="post" action="<?php echo e(route('competitions.recognition.request', $registration)); ?>"><?php echo csrf_field(); ?>
            <textarea class="textarea" name="request" placeholder="Bentuk rekognisi yang dimohon" required></textarea>
            <button class="btn btn-primary">Ajukan rekognisi</button>
        </form>
    <?php else: ?>
        <p class="muted">Bisa diajukan setelah prestasi diverifikasi.</p>
    <?php endif; ?>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views\competition-detail.blade.php ENDPATH**/ ?>