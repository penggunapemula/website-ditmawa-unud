<?php $__env->startSection('title', 'Ajukan Surat'); ?>
<?php $__env->startSection('page', 'surat-create'); ?>
<?php $__env->startPush('head'); ?> <?php echo app('Illuminate\Foundation\Vite')(['resources/css/pages/surat-create.css', 'resources/js/pages/surat-create.js']); ?> <?php $__env->stopPush(); ?>
<?php $__env->startSection('breadcrumb'); ?><?php if (isset($component)) { $__componentOriginale19f62b34dfe0bfdf95075badcb45bc2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale19f62b34dfe0bfdf95075badcb45bc2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.breadcrumb','data' => ['items' => ['Pengajuan Surat' => route('surat.mahasiswa.index'), 'Ajukan baru' => null]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('breadcrumb'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['items' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(['Pengajuan Surat' => route('surat.mahasiswa.index'), 'Ajukan baru' => null])]); ?>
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
    $profile = $student->studentProfile;
    $typesJson = $types->mapWithKeys(fn ($t) => [$t->id => [
        'description' => $t->description, 'requirements' => $t->requirements, 'destination' => $t->default_destination,
        'documents' => $t->requiredDocuments(), 'fields' => $t->extraFields(),
        'steps' => $t->workflows->map(fn ($w) => $w->actor->label())->values(),
    ]]);
    $pre = old('letter_type_id', $selected ?: null);
?>
<?php if (isset($component)) { $__componentOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf8d4ea307ab1e58d4e472a43c8548d8e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-header','data' => ['title' => 'Ajukan Surat','desc' => 'Pilih jenis surat, lengkapi isian dan dokumen persyaratan. Data diri diambil otomatis dari profil Anda.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Ajukan Surat','desc' => 'Pilih jenis surat, lengkapi isian dan dokumen persyaratan. Data diri diambil otomatis dari profil Anda.']); ?>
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

<script type="application/json" id="letter-types-data"><?php echo json_encode($typesJson, 15, 512) ?></script>
<script type="application/json" id="old-input"><?php echo json_encode(['form' => old('form', [])], 512) ?></script>

<form method="POST" action="<?php echo e(route('surat.mahasiswa.store')); ?>" enctype="multipart/form-data" class="form-layout" novalidate>
    <?php echo csrf_field(); ?>
    <div class="card">
        <section class="form-section">
            <div class="section-title"><span class="n">1</span> Data mahasiswa</div>
            <dl class="identity">
                <div><dt>Nama lengkap</dt><dd><?php echo e($student->name); ?></dd></div>
                <div><dt>NIM</dt><dd><?php echo e($profile?->nim ?? '-'); ?></dd></div>
                <div><dt>Program studi</dt><dd><?php echo e($profile?->studyProgram?->name); ?> (<?php echo e($profile?->studyProgram?->level); ?>)</dd></div>
                <div><dt>Fakultas</dt><dd><?php echo e($profile?->studyProgram?->faculty?->name); ?></dd></div>
                <div><dt>Angkatan</dt><dd><?php echo e($profile?->entry_year); ?></dd></div>
                <div><dt>Email · Telepon</dt><dd><?php echo e($student->email); ?> · <?php echo e($profile?->phone ?? '-'); ?></dd></div>
            </dl>
            <p class="field-hint" style="margin-top:.6rem">Data tidak sesuai? Perbarui telepon di <a class="link" href="<?php echo e(route('profile.show')); ?>">profil</a> atau hubungi admin.</p>
        </section>

        <section class="form-section">
            <div class="section-title"><span class="n">2</span> Jenis & keperluan surat</div>
            <div class="field">
                <label class="field-label" for="letter_type_id">Jenis surat<span class="req">*</span></label>
                <select class="select <?php $__errorArgs = ['letter_type_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="letter_type_id" name="letter_type_id" required>
                    <option value="">— Pilih jenis surat —</option>
                    <?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($t->id); ?>" <?php if($pre == $t->id): echo 'selected'; endif; ?>><?php echo e($t->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['letter_type_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="field-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="form-grid">
                <div class="field full"><label class="field-label" for="purpose">Tujuan pembuatan surat<span class="req">*</span></label>
                    <input class="input <?php $__errorArgs = ['purpose'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="purpose" name="purpose" value="<?php echo e(old('purpose')); ?>" maxlength="200" required placeholder="Contoh: Pendaftaran beasiswa"><?php $__errorArgs = ['purpose'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="field-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
                <div class="field full"><label class="field-label" for="necessity">Keperluan surat<span class="req">*</span></label>
                    <textarea class="textarea <?php $__errorArgs = ['necessity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="necessity" name="necessity" maxlength="2000" required placeholder="Jelaskan keperluan surat ini"><?php echo e(old('necessity')); ?></textarea><?php $__errorArgs = ['necessity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="field-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
                <div class="field"><label class="field-label" for="addressed_to">Ditujukan kepada<span class="req">*</span></label>
                    <input class="input <?php $__errorArgs = ['addressed_to'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="addressed_to" name="addressed_to" value="<?php echo e(old('addressed_to')); ?>" maxlength="200" required><?php $__errorArgs = ['addressed_to'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="field-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
                <div class="field"><label class="field-label" for="submission_date">Tanggal pengajuan<span class="req">*</span></label>
                    <input class="input <?php $__errorArgs = ['submission_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="submission_date" type="date" name="submission_date" value="<?php echo e(old('submission_date', now()->toDateString())); ?>" max="<?php echo e(now()->toDateString()); ?>" required><?php $__errorArgs = ['submission_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="field-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
            </div>
            <div id="extra-fields" class="form-grid"></div>
            <div class="field"><label class="field-label" for="additional_info">Informasi tambahan <span class="muted">(opsional)</span></label>
                <textarea class="textarea" id="additional_info" name="additional_info" maxlength="2000"><?php echo e(old('additional_info')); ?></textarea></div>
        </section>

        <section class="form-section">
            <div class="section-title"><span class="n">3</span> Dokumen persyaratan</div>
            <div id="doc-fields"><p class="muted" style="font-size:.85rem">Pilih jenis surat untuk melihat dokumen yang diperlukan.</p></div>
        </section>

        <div class="form-actions">
            <a href="<?php echo e(route('surat.mahasiswa.index')); ?>" class="btn btn-ghost">Batal</a>
            <button class="btn btn-primary" id="submit-btn" disabled><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'send']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'send']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Kirim pengajuan</button>
        </div>
    </div>

    <aside class="card side-card card-pad" id="type-panel" hidden>
        <div class="card-title" style="margin-bottom:.3rem">Tentang surat ini</div>
        <p class="muted" id="type-desc" style="font-size:.84rem;margin:0 0 1rem"></p>
        <div class="card-title" style="font-size:.84rem;margin-bottom:.3rem">Persyaratan</div>
        <p id="type-req" class="req-list" style="padding:0;margin:0 0 1rem"></p>
        <div class="card-title" style="font-size:.84rem;margin-bottom:.3rem">Alur persetujuan</div>
        <ul class="steps-mini" id="type-steps"></ul>
    </aside>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views\modules\surat\mahasiswa\create.blade.php ENDPATH**/ ?>