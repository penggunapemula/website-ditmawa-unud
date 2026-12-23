<?php $__env->startSection('title','Kontak'); ?>
<?php $__env->startSection('content'); ?>
<section class="public-page-head"><span>Hubungi Kami</span><h1>Kontak Direktorat</h1></section>
<div class="contact-grid"><article><span>Alamat</span><p><?php echo e($settings['address'] ?: 'Alamat belum dipublikasikan.'); ?></p></article><article><span>Email</span><p><?php if($settings['contact_email']): ?><a href="mailto:<?php echo e($settings['contact_email']); ?>"><?php echo e($settings['contact_email']); ?></a><?php else: ?> Email belum dipublikasikan.<?php endif; ?></p></article><article><span>Telepon</span><p><?php echo e($settings['contact_phone'] ?: 'Nomor telepon belum dipublikasikan.'); ?></p></article></div>
<?php if($settings['contact_email']): ?>
<form class="compose" data-no-loading data-compose="<?php echo e($settings['contact_email']); ?>">
    <h2>Tulis pesan</h2>
    <p>Pesan akan dibuka di aplikasi email Anda untuk dikirim.</p>
    <label>Nama<input class="input" name="nama" required></label>
    <label>Keperluan<select class="input" name="topik"><option>PKM</option><option>PPKO</option><option>P2MW</option><option>Pilmapres</option><option>Lainnya</option></select></label>
    <label class="wide">Pesan<textarea class="input" name="pesan" rows="5" required></textarea></label>
    <button class="btn btn-primary">Buka email</button>
</form>
<?php endif; ?>
<section class="operator-contact">
    <div>
        <span class="directorate-eyebrow dark">Ruang pengelola</span>
        <h2>Operator website</h2>
        <p>Kelola berita, pantau program kemahasiswaan, unduh laporan, dan tanggapi pertanyaan mahasiswa melalui live chat.</p>
    </div>
    <a class="btn btn-primary" href="<?php echo e(route('operator.dashboard')); ?>">Buka portal operator</a>
    <small>Akses khusus akun operator yang sudah terautentikasi.</small>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views/public/contact.blade.php ENDPATH**/ ?>