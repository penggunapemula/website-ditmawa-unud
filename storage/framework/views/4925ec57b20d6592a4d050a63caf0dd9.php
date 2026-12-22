<?php
    $comps = \App\Models\Competition::whereDate('close_at', '>=', today())->orderBy('close_at')->get();
    $next = $comps->first(fn ($c) => $c->isOpen());
    $stats = ['Kompetisi aktif' => $comps->filter->isOpen()->count(), 'Pendaftaran' => \App\Models\CompetitionRegistration::count(), 'Prestasi terverifikasi' => \App\Modules\Prestasi\Models\Achievement::where('status', \App\Modules\Prestasi\Enums\AchievementStatus::Approved)->count()];
    $steps = ['Perencanaan' => 'Periode, jadwal, dan persyaratan ditetapkan.', 'Sosialisasi' => 'Pedoman dan jadwal diumumkan.', 'Registrasi' => 'Mahasiswa mendaftar dan mengunggah berkas.', 'Verifikasi administrasi' => 'Kelengkapan diperiksa; yang kurang diperbaiki.', 'Seleksi internal' => 'Proposal disaring di tingkat universitas.', 'Review' => 'Reviewer menilai sesuai rubrik.', 'Penetapan' => 'Proposal terpilih diumumkan.', 'Pembinaan' => 'Tim didampingi pembimbing.', 'Finalisasi' => 'Proposal disempurnakan dan disetujui.', 'Submission nasional' => 'Usulan dikirim dan buktinya dicatat.', 'Hasil nasional' => 'Hasil seleksi nasional diumumkan.', 'Pelaksanaan' => 'Kegiatan yang lolos dijalankan.', 'Monitoring' => 'Kemajuan dan laporan dipantau.', 'Prestasi dan evaluasi' => 'Capaian diverifikasi dan dievaluasi.'];
?>
<section class="lp-hero">
    <div>
        <img src="<?php echo e(asset('images/unud-logo.png')); ?>" alt="Logo Universitas Udayana" width="72">
        <h1><?php echo e($banner->title ?? 'Prestasi mahasiswa Udayana dimulai di sini'); ?></h1>
        <p><?php echo e($banner->subtitle ?? 'Kompetisi, PKM, bimbingan, dan prestasi dalam satu sistem.'); ?></p>
        <a class="btn btn-glass" href="#kompetisi">Lihat kompetisi</a>
    </div>
    <?php if($next): ?>
        <aside class="lp-next"><small>Tenggat terdekat</small><h2><?php echo e($next->name); ?> <?php echo e($next->year); ?></h2><p data-deadline="<?php echo e($next->close_at->copy()->endOfDay()->toIso8601String()); ?>"></p></aside>
    <?php endif; ?>
</section>
<section class="lp-stats"><?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div><strong><?php echo e($n); ?></strong><span><?php echo e($label); ?></span></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></section>
<section class="directorate-section" id="kompetisi">
    <h2>Kalender kompetisi</h2>
    <div class="lp-filter" role="group" aria-label="Saring peserta"><?php $__currentLoopData = ['' => 'Semua', 'tim' => 'Tim', 'individu' => 'Individu']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><button type="button" class="btn btn-secondary" data-filter="<?php echo e($k); ?>" aria-pressed="<?php echo e($k === '' ? 'true' : 'false'); ?>"><?php echo e($label); ?></button><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
    <div class="comp-grid">
        <?php $__empty_1 = true; $__currentLoopData = $comps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article class="card comp" data-mode="<?php echo e($c->mode); ?>"><span class="badge <?php echo e($c->isOpen() ? 'badge-success' : 'badge-neutral'); ?>"><?php echo e($c->isOpen() ? 'Dibuka' : 'Segera'); ?></span><h2><?php echo e($c->name); ?> <?php echo e($c->year); ?></h2><p class="muted"><?php echo e($c->description); ?></p><p>Ditutup <?php echo e($c->close_at->translatedFormat('d F Y')); ?></p></article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p>Jadwal kompetisi belum diumumkan.</p>
        <?php endif; ?>
    </div>
</section>
<section class="directorate-section">
    <h2>Alur dari pendaftaran sampai prestasi</h2>
    <ol class="flow"><?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $name => $text): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><i aria-hidden="true"><?php echo e($loop->iteration); ?></i><div><h3><?php echo e($name); ?></h3><p><?php echo e($text); ?></p></div></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ol>
</section>
<?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\sistem-kemahasiswaan\resources\views/public/landing.blade.php ENDPATH**/ ?>