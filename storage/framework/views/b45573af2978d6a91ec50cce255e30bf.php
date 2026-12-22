<?php ($snap = $submission->student_snapshot ?? []); ?>
<dl class="kv" style="padding:1.2rem 1.4rem">
    <dt>Jenis surat</dt><dd><?php echo e($submission->letterType->name); ?></dd>
    <dt>Tujuan</dt><dd><?php echo e($submission->purpose); ?></dd>
    <dt>Keperluan</dt><dd><?php echo e($submission->necessity); ?></dd>
    <dt>Ditujukan kepada</dt><dd><?php echo e($submission->addressed_to); ?></dd>
    <dt>Tanggal pengajuan</dt><dd><?php echo e($submission->submission_date->locale('id')->translatedFormat('j F Y')); ?></dd>
    <?php $__currentLoopData = $submission->letterType->extraFields(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if($submission->formValue($f) !== ''): ?><dt><?php echo e($f['label']); ?></dt><dd><?php echo e($submission->formValue($f)); ?></dd><?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php if($submission->additional_info): ?><dt>Info tambahan</dt><dd><?php echo e($submission->additional_info); ?></dd><?php endif; ?>
    <?php if($showStudent ?? false): ?>
        <dt>Mahasiswa</dt><dd><?php echo e($snap['name'] ?? $submission->student->name); ?> (<?php echo e($snap['nim'] ?? '-'); ?>)</dd>
        <dt>Program studi</dt><dd><?php echo e($snap['study_program'] ?? ''); ?> · <?php echo e($snap['faculty'] ?? ''); ?></dd>
        <dt>Kontak</dt><dd><?php echo e($snap['email'] ?? ''); ?> · <?php echo e($snap['phone'] ?? '-'); ?></dd>
    <?php endif; ?>
    <?php if($submission->revision_no > 1): ?><dt>Revisi</dt><dd>ke-<?php echo e($submission->revision_no); ?></dd><?php endif; ?>
</dl>
<?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views\modules\surat\partials\summary.blade.php ENDPATH**/ ?>