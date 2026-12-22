<section class="flows" aria-labelledby="flows-title">
    <h2 id="flows-title">Alur Pendaftaran</h2>
    <?php $__currentLoopData = ['Prestasi' => ['Unggah bukti prestasi', 'Verifikasi dosen pembimbing', 'Verifikasi admin', 'Tampil di galeri'], 'PKM' => ['Bentuk tim', 'Pilih dosen pembimbing', 'Ajukan proposal', 'Bimbingan dan logbook']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $title => $steps): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <h3><?php echo e($title); ?></h3>
        <ol><?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($step); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ol>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</section>
<?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views\public\partials\flows.blade.php ENDPATH**/ ?>