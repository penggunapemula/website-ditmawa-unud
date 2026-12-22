<?php $__env->startSection('title', 'Kompetisi'); ?>
<?php $__env->startSection('content'); ?>
<?php ($L = \App\Models\CompetitionRegistration::LABEL); ?>
<section class="unud-hero">
    <h1>Kompetisi Mahasiswa Udayana</h1>
    <p><?php echo e($competitions->filter->isOpen()->count()); ?> kompetisi sedang dibuka. <?php echo e($registrations->count()); ?> pendaftaran <?php echo e($admin ? 'masuk' : 'milik Anda'); ?>.</p>
    <?php if($admin): ?><a class="btn btn-gold" href="<?php echo e(route('competitions.export')); ?>">Ekspor CSV</a><?php else: ?><a class="btn btn-gold" href="<?php echo e(route('competitions.portfolio')); ?>">Portofolio saya</a><?php endif; ?>
</section>
<input class="input" type="search" placeholder="Cari kompetisi…" data-comp-search aria-label="Cari kompetisi">
<div class="comp-grid">
<?php $__empty_1 = true; $__currentLoopData = $competitions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <article class="card comp" data-comp="<?php echo e(strtolower($c->name)); ?>">
        <span class="badge <?php echo e($c->isOpen() ? 'badge-success' : 'badge-neutral'); ?>"><?php echo e($c->isOpen() ? 'Dibuka' : (today()->lt($c->open_at) ? 'Segera' : 'Ditutup')); ?></span>
        <h2><?php echo e($c->name); ?> <?php echo e($c->year); ?></h2>
        <p class="muted"><?php echo e($c->description); ?></p>
        <p><?php echo e($c->open_at->translatedFormat('d M')); ?> sampai <?php echo e($c->close_at->translatedFormat('d M Y')); ?></p>
        <?php if($c->isOpen()): ?><p class="countdown" data-deadline="<?php echo e($c->close_at->endOfDay()->toIso8601String()); ?>"></p><?php endif; ?>
        <?php if($admin): ?>
            <div class="meter" title="Target pendaftar"><i style="--w:<?php echo e(min(100, round($c->registrations_count / $c->target * 100))); ?>%"></i></div>
            <small><?php echo e($c->registrations_count); ?> dari target <?php echo e($c->target); ?></small>
        <?php elseif(str_starts_with($c->name, 'PKM')): ?>
            <a class="btn btn-primary" href="<?php echo e(route('pkm.mahasiswa.index')); ?>">Buka modul PKM</a>
        <?php elseif($c->isOpen()): ?>
            <details><summary class="btn btn-primary">Daftar</summary>
                <form method="POST" action="<?php echo e(route('competitions.register', $c)); ?>" enctype="multipart/form-data" class="stack">
                    <?php echo csrf_field(); ?>
                    <input class="input" name="title" placeholder="Judul karya atau usulan" required>
                    <?php if($c->mode === 'tim'): ?><textarea class="textarea" name="members" placeholder="Anggota tim: NIM dan nama" required></textarea><?php endif; ?>
                    <label>Proposal (PDF, maks. 5 MB)<input class="input" type="file" name="file" accept="application/pdf" required></label>
                    <button class="btn btn-primary">Kirim pendaftaran</button>
                </form>
            </details>
        <?php endif; ?>
    </article>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <p>Belum ada kompetisi. Admin dapat menambahkannya di bawah.</p>
<?php endif; ?>
</div>

<h2 class="page-title"><?php echo e($admin ? 'Verifikasi pendaftaran' : 'Pendaftaran saya'); ?></h2>
<div class="stack">
<?php if($admin): ?><a class="btn btn-secondary" href="<?php echo e(route('competitions.recap')); ?>">Rekap program</a><?php endif; ?>
<?php $__empty_1 = true; $__currentLoopData = $registrations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <article class="card card-pad">
        <strong><?php echo e($x->title); ?></strong> <span class="badge badge-info"><?php echo e($L[$x->status]); ?></span>
        <div class="muted"><?php echo e($x->competition->name); ?> oleh <?php echo e($x->user->name); ?>. <a class="link" href="<?php echo e(route('competitions.file', $x)); ?>">Unduh proposal</a></div>
        <ol class="timeline"><?php $__currentLoopData = $x->history; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><b><?php echo e($L[$h['status']]); ?></b> <small><?php echo e($h['at']); ?>, <?php echo e($h['by']); ?></small><?php if($h['note']): ?><div><?php echo e($h['note']); ?></div><?php endif; ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ol>
        <?php echo $__env->make('competition-scores', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php if($admin && \App\Models\CompetitionRegistration::FLOW[$x->status]): ?>
            <form method="POST" action="<?php echo e(route('competitions.advance', $x)); ?>" class="row"><?php echo csrf_field(); ?>
                <input class="input" name="note" placeholder="Catatan atau nomor bukti kirim">
                <?php $__currentLoopData = \App\Models\CompetitionRegistration::FLOW[$x->status]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><button class="btn btn-secondary" name="status" value="<?php echo e($s); ?>"><?php echo e($L[$s]); ?></button><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </form>
        <?php elseif(! $admin && $x->status === 'RETURNED'): ?>
            <p>Kirim ulang lewat tombol Daftar pada kompetisi ini.</p>
        <?php endif; ?>
        <a class="text-link" href="<?php echo e(route('competitions.details', $x)); ?>">Rincian program: <?php echo e($x->title); ?></a>
    </article>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <p class="card card-pad"><?php echo e($admin ? 'Belum ada pendaftaran masuk.' : 'Pilih kompetisi yang dibuka, lalu tekan Daftar.'); ?></p>
<?php endif; ?>
</div>

<?php if($admin): ?>
<details class="card card-pad"><summary><b>Tambah kompetisi atau periode</b></summary>
    <form method="POST" action="<?php echo e(route('competitions.store')); ?>" class="comp-grid"><?php echo csrf_field(); ?>
        <label>Nama<input class="input" name="name" required></label>
        <label>Tahun<input class="input" type="number" name="year" value="<?php echo e(now()->year + 1); ?>" required></label>
        <label>Tingkat<input class="input" name="level" value="Nasional" required></label>
        <label>Peserta<select class="select" name="mode"><option value="tim">Tim</option><option value="individu">Individu</option></select></label>
        <label>Dibuka<input class="input" type="date" name="open_at" required></label>
        <label>Ditutup<input class="input" type="date" name="close_at" required></label>
        <label>Target pendaftar<input class="input" type="number" name="target" value="10" min="1" required></label>
        <label>Deskripsi<input class="input" name="description"></label>
        <button class="btn btn-primary">Simpan kompetisi</button>
    </form>
</details>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views\competitions.blade.php ENDPATH**/ ?>