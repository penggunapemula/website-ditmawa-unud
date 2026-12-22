<?php $__env->startSection('title','Kontak'); ?>
<?php $__env->startSection('content'); ?>
<section class="public-page-head"><span>Hubungi Kami</span><h1>Kontak Direktorat</h1></section>
<div class="contact-grid"><article><span>Alamat</span><p><?php echo e($settings['address'] ?: 'Alamat belum dipublikasikan.'); ?></p></article><article><span>Email</span><p><?php if($settings['contact_email']): ?><a href="mailto:<?php echo e($settings['contact_email']); ?>"><?php echo e($settings['contact_email']); ?></a><?php else: ?> Email belum dipublikasikan.<?php endif; ?></p></article><article><span>Telepon</span><p><?php echo e($settings['contact_phone'] ?: 'Nomor telepon belum dipublikasikan.'); ?></p></article></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views/public/contact.blade.php ENDPATH**/ ?>