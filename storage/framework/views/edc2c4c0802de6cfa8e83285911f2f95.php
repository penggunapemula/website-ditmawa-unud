<?php $__env->startSection('title', 'Hasil Verifikasi'); ?>
<?php $__env->startPush('head'); ?> <?php echo app('Illuminate\Foundation\Vite')('resources/css/pages/surat-verification.css'); ?> <?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
<?php
    $found = $result['found']; $valid = $result['valid'];
    $token = $result['token']; $s = $token?->submission; $sig = $token?->signature;
    $labels = ['signature_active' => 'Tanda tangan masih berlaku', 'signature_authentic' => 'Data tanda tangan asli (tidak dimanipulasi)', 'content_unchanged' => 'Isi surat sama dengan saat ditandatangani', 'document_completed' => 'Seluruh tahap persetujuan selesai', 'file_intact' => 'Berkas PDF akhir utuh'];
?>
<div class="verify-wrap">
    <div class="verify-result">
        <div class="verify-banner <?php echo e(! $found ? 'is-unknown' : ($valid ? 'is-valid' : 'is-invalid')); ?>">
            <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => ! $found ? 'info' : ($valid ? 'shield' : 'alert')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(! $found ? 'info' : ($valid ? 'shield' : 'alert'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
            <div><h1><?php echo e(! $found ? 'Dokumen tidak ditemukan' : ($valid ? 'Dokumen terverifikasi' : 'Dokumen tidak dapat diverifikasi')); ?></h1>
                <p><?php echo e($valid ? 'Dokumen ini tercatat dan disetujui melalui Sistem Informasi Kemahasiswaan UNUD.' : ($result['reason'] ?? '')); ?></p></div>
        </div>
        <?php if($found): ?>
            <div class="verify-body">
                <dl class="kv">
                    <dt>Jenis surat</dt><dd><?php echo e($s->letterType->name); ?></dd>
                    <dt>Nomor surat</dt><dd><?php echo e($s->letter_number); ?></dd>
                    <dt>No. registrasi</dt><dd><?php echo e($s->registration_number); ?></dd>
                    <dt>Mahasiswa</dt><dd><?php echo e($s->student_snapshot['name'] ?? '-'); ?> (<?php echo e($s->student_snapshot['nim'] ?? '-'); ?>)</dd>
                    <dt>Unit</dt><dd><?php echo e($s->studyProgram->name); ?> · <?php echo e($s->faculty->name); ?></dd>
                    <dt>Penandatangan</dt><dd><?php echo e($sig->signer_name); ?><br><span class="muted"><?php echo e($sig->signer_position); ?></span></dd>
                    <dt>Waktu persetujuan</dt><dd><?php echo e($sig->signed_at->copy()->timezone(config('surat.timezone'))->locale('id')->translatedFormat('j F Y, H:i')); ?> <?php echo e(config('surat.timezone_label')); ?></dd>
                    <dt>Jenis tanda tangan</dt><dd>Persetujuan elektronik internal</dd>
                </dl>
                <ul class="check-list">
                    <?php $__currentLoopData = $result['checks']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $ok): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="<?php echo e($ok ? 'ok' : 'bad'); ?>"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => $ok ? 'check-circle' : 'x']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ok ? 'check-circle' : 'x')]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> <span style="color:var(--text)"><?php echo e($labels[$key]); ?></span></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
                <div class="verify-note"><strong>Catatan:</strong> ini adalah persetujuan elektronik internal institusi dengan jejak audit, bukan tanda tangan elektronik tersertifikasi oleh PSrE. Hubungi bagian Kemahasiswaan bila memerlukan konfirmasi lebih lanjut.</div>
            </div>
        <?php endif; ?>
    </div>
    <p style="text-align:center;margin-top:1rem"><a class="link" href="<?php echo e(route('surat.verify.index')); ?>">Periksa dokumen lain</a></p>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views\modules\surat\verification\show.blade.php ENDPATH**/ ?>