<?php $__env->startSection('title', 'Beranda'); ?>
<?php $__env->startSection('content'); ?>
<section class="hero" data-hero>
    <img class="hero-photo" src="<?php echo e(asset('images/rektorat.webp')); ?>" srcset="<?php echo e(asset('images/rektorat-640.webp')); ?> 640w, <?php echo e(asset('images/rektorat-960.webp')); ?> 960w, <?php echo e(asset('images/rektorat.webp')); ?> 1290w" sizes="(max-width: 700px) 90vw, 100vw" alt="Gedung Rektorat Universitas Udayana" width="1290" height="1019" fetchpriority="high">
    <div class="wrap hero-grid">
    <div class="hero-body">
        <h1>Layanan kemahasiswaan Universitas Udayana</h1>
        <p><?php echo e($site->site_description); ?></p>
        <form class="hero-search glass" action="<?php echo e(route('public.search')); ?>" role="search" data-suggest="<?php echo e(route('public.search.suggest')); ?>">
            <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'search']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'search']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
            <label class="sr-only" for="hero-q">Cari informasi</label>
            <input id="hero-q" name="q" placeholder="Cari beasiswa, pengumuman, dokumen" minlength="2" maxlength="80" autocomplete="off" required>
            <button class="btn btn-primary">Cari</button>
        </form>
        <p class="suggest"><?php $__currentLoopData = ['beasiswa', 'PKM', 'organisasi', 'akun']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $word): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><a href="<?php echo e(route('public.search', ['q' => $word])); ?>"><?php echo e($word); ?></a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></p>
    </div>
    <div class="hero-stage" data-constellation>
        <canvas aria-hidden="true"></canvas>
        <?php if (isset($component)) { $__componentOriginalfd394ede1573c0e834be4f6445d0f437 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfd394ede1573c0e834be4f6445d0f437 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.orbit','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('orbit'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalfd394ede1573c0e834be4f6445d0f437)): ?>
<?php $attributes = $__attributesOriginalfd394ede1573c0e834be4f6445d0f437; ?>
<?php unset($__attributesOriginalfd394ede1573c0e834be4f6445d0f437); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalfd394ede1573c0e834be4f6445d0f437)): ?>
<?php $component = $__componentOriginalfd394ede1573c0e834be4f6445d0f437; ?>
<?php unset($__componentOriginalfd394ede1573c0e834be4f6445d0f437); ?>
<?php endif; ?>
        <?php $__currentLoopData = [['scholarships.index', 'graduation', 'Beasiswa'], ['prestasi.public.index', 'trophy', 'Prestasi'], ['pkm.public.index', 'flask', 'PKM'], ['organizations.index', 'users', 'Ormawa']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$r, $icon, $label]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route($r)); ?>" class="portal portal-<?php echo e($loop->index); ?> glass-dark"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => $icon]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($icon)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><span><?php echo e($label); ?></span></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    </div>
</section>

<div class="lembar">
<nav class="quick wrap" aria-label="Pintasan layanan">
    <?php $__currentLoopData = [['scholarships.index', 'graduation', 'Cari beasiswa', 'Jadwal, syarat, dan tenggat'], ['pkm.public.index', 'flask', 'Daftar PKM', 'Skema, periode, dan alur'], ['prestasi.public.index', 'trophy', 'Lihat prestasi', 'Capaian mahasiswa Udayana'], ['public.calendar', 'calendar', 'Lihat jadwal', 'Semua tenggat dan agenda']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$r, $icon, $title, $text]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route($r)); ?>" class="glass" style="--i:<?php echo e($loop->index); ?>"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => $icon]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($icon)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><strong><?php echo e($title); ?></strong><span><?php echo e($text); ?></span></a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</nav>

<?php if($banners->isNotEmpty()): ?>
<section class="wrap banners" aria-label="Sorotan" data-scroller>
    <?php $__currentLoopData = $banners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <article class="<?php echo \Illuminate\Support\Arr::toCssClasses(['banner', 'has-image' => $banner->image]); ?>">
            <?php if($banner->image): ?><img src="<?php echo e(Storage::url($banner->image)); ?>" alt="" loading="lazy" width="1200" height="400"><?php endif; ?>
            <div><h2><?php echo e($banner->title); ?></h2><?php if($banner->subtitle): ?><p><?php echo e($banner->subtitle); ?></p><?php endif; ?>
            <?php if($banner->button_url): ?><a class="btn btn-amber" href="<?php echo e($banner->button_url); ?>"><?php echo e($banner->button_text ?: 'Buka informasi'); ?></a><?php endif; ?></div>
        </article>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</section>
<?php endif; ?>

<?php if($open->isNotEmpty() || $openScholarships->isNotEmpty()): ?>
<section class="wrap open-now" aria-labelledby="open-title">
    <h2 id="open-title">Pendaftaran yang sedang dibuka</h2>
    <ul>
        <?php $__currentLoopData = $openScholarships; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><a href="<?php echo e(route('scholarships.show', $s->slug)); ?>"><?php echo e($s->name); ?></a><span class="countdown" data-countdown="<?php echo e($s->close_at->endOfDay()->toIso8601String()); ?>">Ditutup <?php echo e($s->close_at->translatedFormat('d F Y')); ?></span></li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php $__currentLoopData = $open; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><a href="<?php echo e($c->registration_url ?: route('public.services').'#jadwal'); ?>"><?php echo e($c->name); ?> <?php echo e($c->year); ?></a><span class="countdown" data-countdown="<?php echo e($c->close_at->endOfDay()->toIso8601String()); ?>">Ditutup <?php echo e($c->close_at->translatedFormat('d F Y')); ?></span></li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
</section>
<?php endif; ?>


<section class="wrap needs reveal" aria-labelledby="needs-title">
    <div class="section-head"><h2 id="needs-title">Mulai dari kebutuhan Anda</h2></div>
    <ul class="needs-grid">
        <?php $__currentLoopData = [
            ['public.guide', 'graduation', 'Saya mahasiswa baru', 'Langkah awal, akun yang perlu aktif, dan sistem yang akan dipakai.'],
            ['public.finder', 'search', 'Belum tahu layanannya', 'Jawab tiga pertanyaan singkat.'],
            ['public.checklist', 'file-text', 'Menyiapkan berkas', 'Cek syarat sebelum mendaftar.'],
            ['public.counseling', 'users', 'Butuh teman bicara', 'Jalur konseling mahasiswa.'],
            ['aspirations.create', 'chat', 'Ada keluhan atau usul', 'Kirim tanpa akun, lalu lacak.'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$r, $icon, $title, $text]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><a href="<?php echo e(route($r)); ?>"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => $icon]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($icon)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><strong><?php echo e($title); ?></strong><span><?php echo e($text); ?></span></a></li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
</section>

<?php ($tour = [
    ['graduation', 'Beasiswa', 'Lihat tenggat terdekat, syarat, dan berkas sebelum mendaftar.', 'scholarships.index', 'Cari beasiswa', $openScholarships->map(fn ($x) => [$x->name, 'Ditutup '.$x->close_at->translatedFormat('d M Y')])],
    ['flask', 'PKM', 'Dari gagasan sampai proposal: skema, periode, dan alur pendaftaran.', 'pkm.public.index', 'Buka informasi PKM', $open->map(fn ($x) => [$x->name, 'Ditutup '.$x->close_at->translatedFormat('d M Y')])],
    ['trophy', 'Prestasi', 'Capaian mahasiswa yang sudah diverifikasi dan diterbitkan Direktorat.', 'prestasi.public.index', 'Lihat prestasi', $achievements->take(3)->map(fn ($x) => [$x->title, $x->level?->name.' · '.$x->event_date->year])],
    ['users', 'Ormawa', 'Temukan unit kegiatan dan himpunan yang sesuai minatmu.', 'organizations.index', 'Jelajahi Ormawa', $organizations->map(fn ($x) => [$x->name, $x->interest ?: $x->type])],
]); ?>
<section class="tour" data-tour aria-labelledby="tour-title">
    <div class="tour-pin">
        <div class="wrap">
            <div class="section-head"><h2 id="tour-title">Tur layanan</h2>
                <div class="tour-steps" hidden><?php $__currentLoopData = $tour; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><button type="button" data-tour-go="<?php echo e($loop->index); ?>"><?php echo e($t[1]); ?></button><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
            </div>
            <div class="tour-bar" aria-hidden="true"><b></b></div>
            <div class="tour-panels">
                <?php $__currentLoopData = $tour; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon, $name, $text, $r, $cta, $rows]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article class="tour-panel" data-tour-panel>
                        <div class="tour-copy">
                            <h3><?php echo e($name); ?></h3>
                            <p class="lead"><?php echo e($text); ?></p>
                            <a class="btn btn-amber" href="<?php echo e(route($r)); ?>"><?php echo e($cta); ?></a>
                        </div>
                        <div class="tour-art">
                            <?php if (isset($component)) { $__componentOriginalfd394ede1573c0e834be4f6445d0f437 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfd394ede1573c0e834be4f6445d0f437 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.orbit','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('orbit'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalfd394ede1573c0e834be4f6445d0f437)): ?>
<?php $attributes = $__attributesOriginalfd394ede1573c0e834be4f6445d0f437; ?>
<?php unset($__attributesOriginalfd394ede1573c0e834be4f6445d0f437); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalfd394ede1573c0e834be4f6445d0f437)): ?>
<?php $component = $__componentOriginalfd394ede1573c0e834be4f6445d0f437; ?>
<?php unset($__componentOriginalfd394ede1573c0e834be4f6445d0f437); ?>
<?php endif; ?>
                            <span class="tour-icon glass-dark"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => $icon]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($icon)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></span>
                            <?php if($rows->isNotEmpty()): ?><ul><?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$title, $meta]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li class="glass" style="--i:<?php echo e($loop->index); ?>"><strong><?php echo e($title); ?></strong><span><?php echo e($meta); ?></span></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul><?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</section>

<section class="wrap intro reveal">
    <h2>Tentang Direktorat</h2>
    <div><p class="lead"><?php echo e($site->profile_description); ?></p><a href="<?php echo e(route('directorate.profile')); ?>">Baca profil Direktorat</a></div>
</section>

<section class="wrap editorial reveal" aria-labelledby="news-title">
    <div class="section-head"><h2 id="news-title">Berita</h2><a href="<?php echo e(route('public.news.index')); ?>">Semua berita</a></div>
    <?php if($featured): ?>
        <div class="editorial-grid">
            <?php echo $__env->make('public.news.lead', ['item' => $featured], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <ul class="news-list"><?php $__currentLoopData = $news; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo $__env->make('public.news.row', ['item' => $item], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
        </div>
    <?php else: ?>
        <?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['title' => 'Belum ada berita','text' => 'Berita yang diterbitkan operator tampil di sini.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Belum ada berita','text' => 'Berita yang diterbitkan operator tampil di sini.']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $attributes = $__attributesOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__attributesOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $component = $__componentOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__componentOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
    <?php endif; ?>
</section>

<section class="wrap split reveal">
    <div>
        <div class="section-head"><h2>Pengumuman</h2><a href="<?php echo e(route('public.announcements')); ?>">Semua pengumuman</a></div>
        <ul class="notice-list">
            <?php $__empty_1 = true; $__currentLoopData = $announcements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <li class="<?php echo \Illuminate\Support\Arr::toCssClasses(['is-important' => $a->priority === 'penting']); ?>"><time><?php echo e($a->published_at?->translatedFormat('d M Y')); ?></time><a href="<?php echo e(route('public.announcements.show', $a)); ?>"><?php echo e($a->title); ?></a></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><li class="is-empty"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['title' => 'Belum ada pengumuman','text' => 'Pengumuman aktif tampil di sini.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Belum ada pengumuman','text' => 'Pengumuman aktif tampil di sini.']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $attributes = $__attributesOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__attributesOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $component = $__componentOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__componentOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?></li><?php endif; ?>
        </ul>
    </div>
    <div>
        <div class="section-head"><h2>Agenda terdekat</h2><a href="<?php echo e(route('public.agenda')); ?>">Semua agenda</a></div>
        <ol class="timeline">
            <?php $__empty_1 = true; $__currentLoopData = $agendas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <li><time datetime="<?php echo e($a->start_at->toIso8601String()); ?>"><?php echo e($a->start_at->translatedFormat('d M, H.i')); ?> WITA</time><strong><?php echo e($a->title); ?></strong><span><?php echo e($a->location); ?></span></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><li class="is-empty"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['title' => 'Belum ada agenda','text' => 'Kegiatan mendatang tampil di sini.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Belum ada agenda','text' => 'Kegiatan mendatang tampil di sini.']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $attributes = $__attributesOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__attributesOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $component = $__componentOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__componentOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?></li><?php endif; ?>
        </ol>
    </div>
</section>

<section class="numbers reveal" aria-labelledby="stats-title">
    <?php if (isset($component)) { $__componentOriginalfd394ede1573c0e834be4f6445d0f437 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfd394ede1573c0e834be4f6445d0f437 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.orbit','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('orbit'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalfd394ede1573c0e834be4f6445d0f437)): ?>
<?php $attributes = $__attributesOriginalfd394ede1573c0e834be4f6445d0f437; ?>
<?php unset($__attributesOriginalfd394ede1573c0e834be4f6445d0f437); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalfd394ede1573c0e834be4f6445d0f437)): ?>
<?php $component = $__componentOriginalfd394ede1573c0e834be4f6445d0f437; ?>
<?php unset($__componentOriginalfd394ede1573c0e834be4f6445d0f437); ?>
<?php endif; ?>
    <div class="wrap">
        <div class="section-head"><h2 id="stats-title">Angka kemahasiswaan</h2><a href="<?php echo e(route('statistics')); ?>">Buka statistik</a></div>
        <dl>
            <?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $metric): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="glass-dark"><dt><?php echo e($metric['label']); ?></dt><dd data-count="<?php echo e($metric['total']); ?>"><?php echo e($metric['total']); ?></dd><dd class="sumber"><?php if($metric['sample']): ?><?php if (isset($component)) { $__componentOriginal757e02307b8682573a65b9ce04f971c4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal757e02307b8682573a65b9ce04f971c4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.sample','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sample'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal757e02307b8682573a65b9ce04f971c4)): ?>
<?php $attributes = $__attributesOriginal757e02307b8682573a65b9ce04f971c4; ?>
<?php unset($__attributesOriginal757e02307b8682573a65b9ce04f971c4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal757e02307b8682573a65b9ce04f971c4)): ?>
<?php $component = $__componentOriginal757e02307b8682573a65b9ce04f971c4; ?>
<?php unset($__componentOriginal757e02307b8682573a65b9ce04f971c4); ?>
<?php endif; ?><?php else: ?><small>Sumber: database website, <?php echo e(now()->translatedFormat('d M Y')); ?></small><?php endif; ?></dd></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </dl>
    </div>
</section>

<?php if($achievements->isNotEmpty()): ?>
<section class="wrap reveal">
    <div class="section-head"><h2>Prestasi terbaru</h2><a href="<?php echo e(route('prestasi.public.index')); ?>">Semua prestasi</a></div>
    <div class="mosaic"><?php $__currentLoopData = $achievements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo $__env->make('public.achievements.tile', ['item' => $item], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
</section>
<?php endif; ?>

<?php ($photos = $galleries->flatMap->images->take(12)); ?>
<?php if($photos->isNotEmpty()): ?>
<section class="reveal">
    <div class="wrap section-head"><h2>Galeri kegiatan</h2><a href="<?php echo e(route('public.gallery')); ?>">Semua album</a></div>
    <div class="strip" data-drag-scroll tabindex="0" aria-label="Geser untuk melihat foto">
        <?php $__currentLoopData = $photos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><a href="<?php echo e(Storage::url($photo->image_path)); ?>" data-lightbox="home" data-caption="<?php echo e($photo->caption); ?>"><img src="<?php echo e(Storage::url($photo->image_path)); ?>" <?php if($set = \App\Support\Img::srcset($photo->image_path)): ?> srcset="<?php echo e($set); ?>" sizes="320px" <?php endif; ?> alt="<?php echo e($photo->caption ?: 'Foto kegiatan'); ?>" loading="lazy" width="320" height="220"></a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>
<?php endif; ?>

<?php if($documents->isNotEmpty()): ?>
<section class="wrap latest-docs reveal" aria-labelledby="docs-title">
    <div class="section-head"><h2 id="docs-title">Dokumen terbaru</h2><a href="<?php echo e(route('public.documents')); ?>">Semua dokumen</a></div>
    <ul class="docs"><?php $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo $__env->make('public.partials.document', ['d' => $d, 'level' => 'h3'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
</section>
<?php endif; ?>

<section class="wrap systems-mini reveal">
    <div class="section-head"><h2>Sistem informasi utama</h2><a href="<?php echo e(route('public.systems')); ?>">Semua sistem</a></div>
    <ul><?php $__currentLoopData = $links; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><a href="<?php echo e($link->url); ?>" target="_blank" rel="noopener"><strong><?php echo e($link->name); ?></strong><span><?php echo e($link->description); ?></span><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'external']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'external']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></a></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
</section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views/public/home.blade.php ENDPATH**/ ?>