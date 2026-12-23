<?php $__env->startSection('title','FAQ'); ?>
<?php $__env->startSection('content'); ?>
<section class="public-page-head"><span>Bantuan</span><h1>Pertanyaan Umum</h1></section>
<input class="input page-search" type="search" placeholder="Cari pertanyaan" aria-label="Cari pertanyaan" data-faq-search>
<p class="empty-note" data-faq-none hidden>Tidak ada pertanyaan yang cocok. Coba kata lain atau buka live chat.</p>
<div class="faq-list"><?php $__empty_1 = true; $__currentLoopData = $faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><details><summary><?php echo e($faq->question); ?></summary><p><?php echo e($faq->answer); ?></p></details><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><p class="muted">Belum ada pertanyaan yang dipublikasikan.</p><?php endif; ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views/public/faq.blade.php ENDPATH**/ ?>