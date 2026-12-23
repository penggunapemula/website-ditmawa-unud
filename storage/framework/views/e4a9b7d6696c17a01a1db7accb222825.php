<?php $__env->startSection('title', 'Tentang'); ?>
<?php $__env->startSection('content'); ?>
<?php
    $tree = $positions->where('unit_name', '!=', 'Penasihat');
    $advisors = $positions->where('unit_name', 'Penasihat');
?>
<section class="k-head"><h1>Tentang <?php echo e($settings['site_name']); ?></h1>
    <p><?php echo e($settings['profile_description'] ?: 'Belum ada deskripsi profil yang dipublikasikan oleh Operator.'); ?></p>
    <nav><a href="#organisasi">Struktur organisasi</a><a href="<?php echo e(route('directorate.vision')); ?>">Visi dan misi</a></nav>
</section>
<section id="organisasi" class="k-section">
    <h2>Struktur organisasi</h2>
    <p>Ketuk kartu untuk melihat rincian. Geser bagan untuk melihat seluruh unit.</p>
    <?php if($isDummy): ?><p class="org-note">Nama di bagan ini masih contoh. Data asli tampil otomatis setelah operator mengisinya.</p><?php endif; ?>
    <div class="org-tools">
        <input class="input" type="search" placeholder="Cari nama atau jabatan" data-org-search aria-label="Cari nama atau jabatan">
        <button type="button" class="btn btn-secondary" data-org-zoom="-0.1" aria-label="Perkecil">−</button>
        <button type="button" class="btn btn-secondary" data-org-zoom="0.1" aria-label="Perbesar">+</button>
        <button type="button" class="btn btn-secondary" onclick="print()">Cetak / PDF</button>
        <?php if(auth()->user()?->role->value === 'admin'): ?><a class="btn btn-primary" href="<?php echo e(route('operator.cms.section', 'organisasi')); ?>">Ubah susunan</a><?php endif; ?>
    </div>
    <div class="org-scroll"><div class="org" data-org>
        <?php if($tree->isEmpty()): ?><p>Struktur organisasi belum dipublikasikan.</p><?php else: ?>
        <ul class="tree"><?php $__currentLoopData = $tree->whereNull('parent_id'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $root): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo $__env->make('public.org-node', ['n' => $root, 'depth' => 0], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
        <?php endif; ?>
        <?php if($advisors->isNotEmpty()): ?>
            <h3>Penasihat</h3>
            <ul class="tree is-flat"><?php $__currentLoopData = $advisors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo $__env->make('public.org-node', ['n' => $a, 'depth' => 3, 'tree' => collect()], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
        <?php endif; ?>
    </div></div>
</section>
<dialog class="cmdk" data-org-dialog><h2></h2><p></p><form method="dialog"><button class="btn btn-primary">Tutup</button></form></dialog>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views/public/about.blade.php ENDPATH**/ ?>