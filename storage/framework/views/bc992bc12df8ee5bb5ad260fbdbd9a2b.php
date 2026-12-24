<?php $__env->startSection('title', 'Beranda'); ?>
<?php $__env->startSection('content'); ?>
<?php ($banner = $banners->first()); ?>
<section class="home-start">
    <form action="<?php echo e(route('public.search')); ?>" role="search"><img src="<?php echo e(asset('images/rektorat.webp')); ?>" alt="Gedung Rektorat Universitas Udayana di Jimbaran" width="1290" height="1019" fetchpriority="high"><h1><label for="home-q">Apa yang Anda cari hari ini?</label></h1><div><input id="home-q" name="q" type="search" placeholder="Misalnya: beasiswa, PKM, jadwal" required><button>Cari</button></div></form>
    <nav aria-label="Pintasan">
        <?php $__currentLoopData = [['public.services', '#alur', 'Alur pendaftaran', 'Lihat tahapan dari awal'], ['public.services', '#program', 'Program', 'PKM, PPKO, P2MW, Pilmapres'], ['public.agenda', '', 'Agenda', 'Jadwal kegiatan'], ['public.documents', '', 'Dokumen', 'Panduan dan formulir']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$r, $hash, $name, $desc]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route($r).$hash); ?>"><strong><?php echo e($name); ?></strong><span><?php echo e($desc); ?></span></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </nav>
</section>
<?php ($next = \App\Models\Competition::whereDate('open_at', '<=', today())->whereDate('close_at', '>=', today())->orderBy('close_at')->first()); ?>
<?php if($next): ?>
<a class="deadline" href="<?php echo e(route('public.services')); ?>#program"><span>Pendaftaran dibuka</span><strong><?php echo e($next->name); ?> <?php echo e($next->year); ?></strong><em data-deadline="<?php echo e($next->close_at->copy()->endOfDay()->toIso8601String()); ?>"></em></a>
<?php endif; ?>
<section class="directorate-section">
    <div class="directorate-section-head"><div><span>Kabar Terbaru</span><h2>Berita Kemahasiswaan</h2></div><a class="text-link" href="<?php echo e(route('public.news.index')); ?>">Semua Berita →</a></div>
    <?php if($featuredNews || $news->isNotEmpty()): ?>
        <div class="news-grid">
            <?php $__currentLoopData = $featuredNews ? collect([$featuredNews])->merge($news)->take(3) : $news->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php ($itemUrl = route('public.news.show', $item)); ?>
                <article class="<?php if($loop->first): ?> news-featured <?php endif; ?>">
                    <?php if($item->thumbnail): ?><img src="<?php echo e(asset('storage/'.$item->thumbnail)); ?>" alt="<?php echo e($item->title); ?>"><?php endif; ?>
                    <div><span><?php echo e($item->category?->name ?? 'Informasi'); ?> · <?php echo e(optional($item->published_at)->translatedFormat('d M Y')); ?></span><h3><a href="<?php echo e($itemUrl); ?>"><?php echo e($item->title); ?></a></h3><p><?php echo e($item->excerpt); ?></p><button type="button" class="reading-save" data-reading-list-item="news-<?php echo e($item->id); ?>" data-reading-list-title="<?php echo e($item->title); ?>" data-reading-list-url="<?php echo e($itemUrl); ?>" aria-pressed="false">Simpan untuk nanti</button></div>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php else: ?>
        <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['title' => 'Belum ada berita','message' => 'Berita yang dipublikasikan Operator akan tampil di sini.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Belum ada berita','message' => 'Berita yang dipublikasikan Operator akan tampil di sini.']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $attributes = $__attributesOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__attributesOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $component = $__componentOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__componentOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
    <?php endif; ?>
</section>

<div class="home-duo">
<section class="directorate-section">
    <div class="directorate-section-head"><div><span>Pengumuman</span><h2>Papan Informasi</h2></div><a class="text-link" href="<?php echo e(route('public.announcements')); ?>">Semua Pengumuman →</a></div>
    <div class="announcement-board">
        <?php $__empty_1 = true; $__currentLoopData = $announcements->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $announcement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php ($announcementUrl = route('public.announcements.show', $announcement)); ?>
            <article class="<?php if($announcement->priority === 'urgent'): ?> is-important <?php endif; ?>">
                <time><?php echo e(optional($announcement->published_at)->translatedFormat('d M')); ?></time>
                <div><span><?php echo e($announcement->category); ?></span><h3><a href="<?php echo e($announcementUrl); ?>"><?php echo e($announcement->title); ?></a></h3><p><?php echo e(\Illuminate\Support\Str::limit($announcement->excerpt ?: strip_tags($announcement->body), 130)); ?></p><a class="text-link" href="<?php echo e($announcementUrl); ?>">Baca pengumuman →</a><br><button type="button" class="reading-save" data-reading-list-item="announcement-<?php echo e($announcement->id); ?>" data-reading-list-title="<?php echo e($announcement->title); ?>" data-reading-list-url="<?php echo e($announcementUrl); ?>" aria-pressed="false">Simpan untuk nanti</button></div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="muted">Belum ada pengumuman aktif.</p>
        <?php endif; ?>
    </div>
</section>

<section class="directorate-section">
    <div class="directorate-section-head"><div><span>Agenda</span><h2>Kegiatan Mendatang</h2></div><a class="text-link" href="<?php echo e(route('public.agenda')); ?>">Semua Agenda →</a></div>
    <div class="agenda-grid">
        <?php $__empty_1 = true; $__currentLoopData = $agendas->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $agenda): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article><time><strong><?php echo e($agenda->start_at->format('d')); ?></strong><span><?php echo e($agenda->start_at->translatedFormat('M Y')); ?></span></time><div><h3><?php echo e($agenda->title); ?></h3><p><?php echo e($agenda->location ?: 'Lokasi belum ditentukan'); ?></p></div></article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="muted">Belum ada agenda mendatang.</p>
        <?php endif; ?>
    </div>
</section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views/public/home.blade.php ENDPATH**/ ?>