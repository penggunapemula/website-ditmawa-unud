<?php ($hub = [
    'Program mahasiswa' => ['PKM, PPKO, P2MW, dan Pilmapres dalam satu daftar yang bisa disaring dan diunduh.', route('public.services').'#program', 'Buka daftar program'],
    'Informasi kampus' => ['Berita, pengumuman, dan agenda kegiatan kemahasiswaan.', route('public.news.index'), 'Baca informasi'],
    'Sistem terhubung' => ['Akses SIMAK-NG dan portal universitas lainnya dari satu pintu.', route('public.systems'), 'Lihat sistem'],
    'Ruang Mahasiswa' => ['Cari program yang cocok, hitung IP semester, dan pantau persiapan berkas.', route('public.student'), 'Buka ruang mahasiswa'],
    'Organisasi' => ['Kenali susunan dan penanggung jawab tiap unit direktorat.', route('directorate.about').'#organisasi', 'Lihat struktur'],
]); ?>
<section class="hub" data-hub>
    <div><h2>Satu sistem informasi untuk urusan kemahasiswaan</h2>
        <div class="hub-tabs"><?php $__currentLoopData = $hub; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><button type="button" aria-pressed="<?php echo e($loop->first ? 'true' : 'false'); ?>" data-hub-tab="<?php echo e($loop->index); ?>"><?php echo e($label); ?></button><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div></div>
    <div class="hub-panels"><?php $__currentLoopData = $hub; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><article <?php if(!$loop->first): ?> hidden <?php endif; ?> data-hub-panel="<?php echo e($loop->index); ?>"><h3><?php echo e($label); ?></h3><p><?php echo e($h[0]); ?></p><a class="btn btn-primary" href="<?php echo e($h[1]); ?>"><?php echo e($h[2]); ?></a></article><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
</section>
<?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views/public/partials/hub.blade.php ENDPATH**/ ?>