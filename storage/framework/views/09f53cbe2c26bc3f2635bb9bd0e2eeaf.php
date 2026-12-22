<?php $__env->startSection('title', 'Struktur Organisasi'); ?>
<?php $__env->startSection('content'); ?>
<?php
    $tree = $positions->where('unit_name', '!=', 'Penasihat');
    $advisors = $positions->where('unit_name', 'Penasihat');
    $kids = fn ($id) => $tree->where('parent_id', $id);
    $all = function ($id) use (&$all, $kids) { return $kids($id)->flatMap(fn ($n) => collect([$n])->merge($all($n->id))); };
?>
<section class="unud-hero"><h1>Struktur Organisasi</h1><p>Direktorat Kemahasiswaan Universitas Udayana. Ketuk nama untuk melihat rincian.</p></section>
<div class="org-tools">
    <input class="input" type="search" placeholder="Cari nama atau jabatan…" data-org-search aria-label="Cari nama atau jabatan">
    <button type="button" class="btn btn-secondary" data-org-zoom="-0.1" aria-label="Perkecil">−</button>
    <button type="button" class="btn btn-secondary" data-org-zoom="0.1" aria-label="Perbesar">+</button>
    <button type="button" class="btn btn-secondary" onclick="print()">Cetak / PDF</button>
    <?php if(auth()->user()?->role->value === 'admin'): ?><a class="btn btn-primary" href="<?php echo e(route('operator.cms.section', 'organisasi')); ?>">Ubah susunan</a><?php endif; ?>
</div>
<div class="org-scroll"><div class="org" data-org>
    <?php $__empty_1 = true; $__currentLoopData = $tree->whereNull('parent_id'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $root): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php echo $__env->make('public.org-node', ['n' => $root, 'tone' => 'top'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php ($staff = $kids($root->id)->where('unit_name', 'Staf')->values()); ?>
        <?php if($staff->isNotEmpty()): ?>
            <div class="org-staff">
                <?php $__currentLoopData = $staff; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div><?php echo $__env->make('public.org-node', ['n' => $s, 'tone' => 'lead'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <div class="org-row"><?php $__currentLoopData = $all($s->id); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo $__env->make('public.org-node', ['n' => $m, 'tone' => 'member'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
        <div class="org-divisions">
            <?php $__currentLoopData = $kids($root->id)->where('unit_name', '!=', 'Staf'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="org-col"><?php echo $__env->make('public.org-node', ['n' => $d, 'tone' => 'lead'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <div class="org-members"><?php $__currentLoopData = $all($d->id); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo $__env->make('public.org-node', ['n' => $m, 'tone' => 'member'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p>Struktur organisasi belum dipublikasikan.</p>
    <?php endif; ?>
    <?php if($advisors->isNotEmpty()): ?>
        <fieldset class="org-advisors"><legend>Penasihat</legend><?php $__currentLoopData = $advisors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo $__env->make('public.org-node', ['n' => $a, 'tone' => 'advisor'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></fieldset>
    <?php endif; ?>
</div></div>
<dialog class="cmdk" data-org-dialog><h2></h2><p></p><form method="dialog"><button class="btn btn-primary">Tutup</button></form></dialog>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\sistem-kemahasiswaan\resources\views/public/organization.blade.php ENDPATH**/ ?>