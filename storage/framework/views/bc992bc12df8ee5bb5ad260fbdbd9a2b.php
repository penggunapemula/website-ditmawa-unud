<?php $__env->startSection('title', 'Beranda'); ?>
<?php $__env->startSection('content'); ?>
<?php ($banner = $banners->first()); ?>
<section class="home-start">
    <form action="<?php echo e(route('public.search')); ?>" role="search"><img src="<?php echo e(asset('images/rektorat.webp')); ?>" alt="Gedung Rektorat Universitas Udayana di Jimbaran" width="1290" height="1019" fetchpriority="high"><h1><label for="home-q">Apa yang Anda cari hari ini?</label></h1><div><input id="home-q" name="q" type="search" placeholder="Misalnya: beasiswa, PKM, jadwal" required><button>Cari</button></div></form>
    <nav aria-label="Pintasan">
        <?php $__currentLoopData = [['public.services', 'Program', 'PKM, PPKO, P2MW, Pilmapres'], ['public.student', 'Ruang Mahasiswa', 'Kalkulator IP dan persiapan'], ['public.agenda', 'Agenda', 'Jadwal kegiatan'], ['public.documents', 'Dokumen', 'Panduan dan formulir'], ['public.announcements', 'Pengumuman', 'Kabar resmi terbaru'], ['public.faq', 'Tanya jawab', 'Jawaban cepat']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$r, $name, $desc]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route($r)); ?>"><strong><?php echo e($name); ?></strong><span><?php echo e($desc); ?></span></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </nav>
</section>
<?php echo $__env->make('public.landing', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php echo $__env->make('public.partials.hub', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php if($links->isNotEmpty()): ?>
<section class="directorate-section">
    <div class="directorate-section-head"><div><span>Koneksi Cepat</span><h2>Akses Sistem Informasi</h2></div></div>
    <div class="quick-access-grid">
        <?php $__currentLoopData = $links; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a class="quick-access-card" href="<?php echo e($link->url); ?>" target="<?php echo e($link->target); ?>" rel="noopener">
                <span class="quick-access-icon"><?php echo e(mb_substr($link->name, 0, 1)); ?></span>
                <div><h3><?php echo e($link->name); ?></h3><p><?php echo e($link->description); ?></p></div><span aria-hidden="true">→</span>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>
<?php endif; ?>

<section class="directorate-section directorate-about">
    <div>
        <span class="directorate-eyebrow dark">Tentang Kami</span>
        <h2><?php echo e($settings['site_name']); ?></h2>
        <p><?php echo e($settings['profile_description'] ?: 'Informasi profil Direktorat dapat diperbarui secara mandiri melalui dashboard Operator.'); ?></p>
        <a class="text-link" href="<?php echo e(route('directorate.about')); ?>">Selengkapnya tentang Direktorat →</a>
    </div>
    <div class="directorate-stat-grid">
        <article><strong><?php echo e($news->count() + ($featuredNews ? 1 : 0)); ?></strong><span>Berita tersedia</span></article>
        <article><strong><?php echo e($services->count()); ?></strong><span>Layanan aktif</span></article>
    </div>
</section>

<section class="directorate-section" aria-labelledby="values-heading">
    <div class="directorate-section-head"><div><span>Nilai Institusi</span><h2 id="values-heading">Unggul, Mandiri, dan Berbudaya</h2></div><a class="text-link" href="<?php echo e(route('directorate.vision')); ?>">Visi &amp; Misi →</a></div>
    <div class="service-value-grid">
        <article><strong>Unggul</strong><p>Berorientasi pada kualitas dan capaian terbaik.</p></article>
        <article><strong>Mandiri</strong><p>Mampu mengambil inisiatif dan bertanggung jawab.</p></article>
        <article><strong>Berbudaya</strong><p>Berakar pada nilai dan kearifan budaya Indonesia.</p></article>
    </div>
</section>

<?php if($services->isNotEmpty()): ?>
<section class="directorate-section">
    <div class="directorate-section-head"><div><span>Layanan Utama</span><h2>Dukungan untuk Mahasiswa</h2></div><a class="text-link" href="<?php echo e(route('public.services')); ?>">Semua Layanan →</a></div>
    <div class="services-grid">
        <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <article>
                <span class="quick-access-icon"><?php echo e(mb_substr($service->name,0,1)); ?></span>
                <h2><?php echo e($service->name); ?></h2>
                <p><?php echo e($service->short_description ?: 'Informasi layanan dapat dilihat lebih lanjut pada halaman layanan.'); ?></p>
                <?php if($service->external_url): ?><a class="text-link" href="<?php echo e($service->external_url); ?>" target="_blank" rel="noopener">Akses layanan →</a><?php else: ?><a class="text-link" href="<?php echo e(route('public.services')); ?>">Lihat layanan →</a><?php endif; ?>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>
<?php endif; ?>

<section class="directorate-section">
    <div class="directorate-section-head"><div><span>Kabar Terbaru</span><h2>Berita Kemahasiswaan</h2></div><a class="text-link" href="<?php echo e(route('public.news.index')); ?>">Semua Berita →</a></div>
    <?php if($featuredNews || $news->isNotEmpty()): ?>
        <div class="news-grid">
            <?php $__currentLoopData = $featuredNews ? collect([$featuredNews])->merge($news) : $news; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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

<?php if($galleries->isNotEmpty()): ?>
<section class="directorate-section">
    <div class="directorate-section-head"><div><span>Dokumentasi</span><h2>Galeri Kegiatan</h2></div><a class="text-link" href="<?php echo e(route('public.gallery')); ?>">Semua Galeri →</a></div>
    <div class="gallery-grid">
        <?php $__currentLoopData = $galleries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gallery): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <article>
                <?php if($gallery->cover_image): ?><img src="<?php echo e(asset('storage/'.$gallery->cover_image)); ?>" alt="<?php echo e($gallery->title); ?>" loading="lazy"><?php elseif($gallery->images->first()): ?><img src="<?php echo e(asset('storage/'.$gallery->images->first()->image_path)); ?>" alt="<?php echo e($gallery->title); ?>" loading="lazy"><?php endif; ?>
                <h3><?php echo e($gallery->title); ?></h3>
                <span><?php echo e(optional($gallery->event_date)->translatedFormat('d M Y')); ?></span>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>
<?php endif; ?>

<section class="directorate-section">
    <div class="directorate-section-head"><div><span>Pengumuman</span><h2>Papan Informasi</h2></div><a class="text-link" href="<?php echo e(route('public.announcements')); ?>">Semua Pengumuman →</a></div>
    <div class="announcement-board">
        <?php $__empty_1 = true; $__currentLoopData = $announcements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $announcement): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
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
        <?php $__empty_1 = true; $__currentLoopData = $agendas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $agenda): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article><time><strong><?php echo e($agenda->start_at->format('d')); ?></strong><span><?php echo e($agenda->start_at->translatedFormat('M Y')); ?></span></time><div><h3><?php echo e($agenda->title); ?></h3><p><?php echo e($agenda->location ?: 'Lokasi belum ditentukan'); ?></p></div></article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="muted">Belum ada agenda mendatang.</p>
        <?php endif; ?>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views/public/home.blade.php ENDPATH**/ ?>