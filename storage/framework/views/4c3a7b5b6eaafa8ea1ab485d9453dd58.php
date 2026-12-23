<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#0f2147">
    <meta name="description" content="<?php echo $__env->yieldContent('meta_description', 'Informasi dan layanan kemahasiswaan Universitas Udayana'); ?>">
    <title><?php echo $__env->yieldContent('title', 'Informasi'); ?> — Profil Direktorat Universitas Udayana</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php echo $__env->yieldPushContent('head'); ?>
</head>
<body class="public">
<div class="ambient" aria-hidden="true"></div>
<header class="pub-nav">
    <div class="pub-nav-in">
        <a href="<?php echo e(route('home')); ?>" class="pub-brand" aria-label="Beranda Direktorat Kemahasiswaan">
            <?php if (isset($component)) { $__componentOriginal6328f0deb07a8bef5ad2cd5691beb925 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6328f0deb07a8bef5ad2cd5691beb925 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.brand','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('brand'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6328f0deb07a8bef5ad2cd5691beb925)): ?>
<?php $attributes = $__attributesOriginal6328f0deb07a8bef5ad2cd5691beb925; ?>
<?php unset($__attributesOriginal6328f0deb07a8bef5ad2cd5691beb925); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6328f0deb07a8bef5ad2cd5691beb925)): ?>
<?php $component = $__componentOriginal6328f0deb07a8bef5ad2cd5691beb925; ?>
<?php unset($__componentOriginal6328f0deb07a8bef5ad2cd5691beb925); ?>
<?php endif; ?>
        </a>
        <button class="pub-menu-toggle" type="button" aria-label="Buka menu" aria-expanded="false" data-public-menu>Menu</button>
        <nav data-public-nav>
            <a href="<?php echo e(route('home')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['is-active' => request()->routeIs('home')]); ?>">Beranda</a>
            <a href="<?php echo e(route('directorate.about')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['is-active' => request()->routeIs('directorate.about')]); ?>">Tentang</a>
            <details class="dd nav-more">
                <summary class="<?php echo \Illuminate\Support\Arr::toCssClasses(['is-active' => request()->routeIs('public.news.*', 'public.announcements*', 'public.agenda', 'public.gallery', 'public.documents', 'public.faq')]); ?>">Informasi</summary>
                <div><?php $__currentLoopData = ['public.news.index' => 'Berita', 'public.announcements' => 'Pengumuman', 'public.agenda' => 'Agenda', 'public.gallery' => 'Galeri', 'public.documents' => 'Dokumen', 'public.faq' => 'Tanya jawab']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><a href="<?php echo e(route($r)); ?>"><?php echo e($label); ?></a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
            </details>
            <a href="<?php echo e(route('public.services')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['is-active' => request()->routeIs('public.services')]); ?>">Layanan</a>
            <a href="<?php echo e(route('public.student')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['is-active' => request()->routeIs('public.student')]); ?>">Ruang Mahasiswa</a>
            <a href="<?php echo e(route('public.systems')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['is-active' => request()->routeIs('public.systems')]); ?>">Sistem Informasi</a>
            <a href="<?php echo e(route('public.contact')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['is-active' => request()->routeIs('public.contact')]); ?>">Kontak</a>
            <?php if(auth()->user()?->isAdmin()): ?>
                <a href="<?php echo e(route('operator.dashboard')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['is-active' => request()->routeIs('operator.*')]); ?>">Operator</a>
            <?php endif; ?>
            <a href="<?php echo e(route('public.search')); ?>" class="pub-search" aria-label="Pencarian">Cari</a>
            <button type="button" class="reading-list-toggle" data-reading-list-open aria-haspopup="dialog">
                Tersimpan <span class="reading-list-count" data-reading-list-count>0</span>
            </button>
        </nav>
    </div>
</header>
<main class="pub-main"><?php echo $__env->yieldContent('content'); ?></main>
<footer class="pub-foot">
    <?php ($footerSettings = app(\App\Services\DirectorateWebsiteService::class)->settings()); ?>
    <?php ($socialLinks = collect(preg_split('/[\r\n,]+/', trim($footerSettings['social_media'])))->map(fn ($url) => trim($url))->filter(fn ($url) => filter_var($url, FILTER_VALIDATE_URL) && in_array(parse_url($url, PHP_URL_SCHEME), ['http', 'https'], true))->values()); ?>
    <div class="pub-foot-main">
        <section class="pub-foot-column pub-foot-identity">
            <p class="pub-foot-kicker">Direktorat Kemahasiswaan</p>
            <h2>Universitas Udayana</h2>
            <p><?php echo e($footerSettings['footer_description'] ?: $footerSettings['site_description']); ?></p>
            <a class="pub-foot-action" href="<?php echo e(route('public.services')); ?>">Jelajahi layanan <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'arrow-right']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'arrow-right']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></a>
        </section>
        <section class="pub-foot-column">
            <h2>Informasi Pilihan</h2>
            <ul class="pub-foot-links">
                <li><a href="<?php echo e(route('directorate.about')); ?>">Tentang Direktorat</a></li>
                <li><a href="<?php echo e(route('public.news.index')); ?>">Berita</a></li>
                <li><a href="<?php echo e(route('public.announcements')); ?>">Pengumuman</a></li>
                <li><a href="<?php echo e(route('public.agenda')); ?>">Agenda</a></li>
                <li><a href="<?php echo e(route('public.services')); ?>">Layanan</a></li>
                <li><a href="<?php echo e(route('public.systems')); ?>">Sistem Informasi</a></li>
            </ul>
        </section>
        <section class="pub-foot-column">
            <h2>Media Sosial</h2>
            <?php if($socialLinks->isNotEmpty()): ?>
                <ul class="pub-foot-links pub-foot-social">
                    <?php $__currentLoopData = $socialLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $socialUrl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li>
                            <a href="<?php echo e($socialUrl); ?>" target="_blank" rel="noopener noreferrer">
                                <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'arrow-right']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'arrow-right']); ?>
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
                                <span><?php echo e(preg_replace('/^www\./i', '', parse_url($socialUrl, PHP_URL_HOST) ?? $socialUrl)); ?></span>
                            </a>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            <?php else: ?>
                <p class="pub-foot-muted">Informasi media sosial belum tersedia.</p>
            <?php endif; ?>
        </section>
        <section class="pub-foot-column pub-foot-contact">
            <h2>Hubungi Kami</h2>
            <strong><?php echo e($footerSettings['site_name'] ?: 'Universitas Udayana'); ?></strong>
            <div class="pub-foot-details">
                <div class="pub-foot-detail">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                    <p><?php echo e($footerSettings['address'] ?: 'Alamat belum dipublikasikan.'); ?></p>
                </div>
            <?php if($footerSettings['contact_phone']): ?>
                <a class="pub-foot-detail" href="tel:<?php echo e(preg_replace('/[^0-9+]/', '', $footerSettings['contact_phone'])); ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2A19.8 19.8 0 0 1 11.2 19a19.4 19.4 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.2-1.3a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.8 2.1Z"/></svg>
                    <span><?php echo e($footerSettings['contact_phone']); ?></span>
                </a>
            <?php endif; ?>
            <?php if($footerSettings['contact_email']): ?>
                <a class="pub-foot-detail" href="mailto:<?php echo e($footerSettings['contact_email']); ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                    <span><?php echo e($footerSettings['contact_email']); ?></span>
                </a>
            <?php endif; ?>
            </div>
        </section>
    </div>
    <div class="pub-foot-bottom">
        <button type="button" class="foot-top" onclick="scrollTo({top:0,behavior:'smooth'})">Kembali ke atas</button>
        <span><?php echo e($footerSettings['copyright_text'] ?: 'Copyright'); ?> &copy; <?php echo e(now()->year); ?> <?php echo e($footerSettings['site_name'] ?: 'Universitas Udayana'); ?></span>
        <a href="<?php echo e(route('home')); ?>">Direktorat Kemahasiswaan Universitas Udayana</a>
    </div>
</footer>
<dialog class="reading-list-dialog" data-reading-list-dialog aria-labelledby="reading-list-title">
    <div class="reading-list-panel">
        <header>
            <div><span>Untuk dibaca nanti</span><h2 id="reading-list-title">Daftar tersimpan</h2></div>
            <button type="button" class="reading-list-close" data-reading-list-close aria-label="Tutup daftar tersimpan">×</button>
        </header>
        <p class="reading-list-status" data-reading-list-status aria-live="polite"></p>
        <p class="reading-list-empty" data-reading-list-empty>Belum ada berita atau pengumuman yang disimpan.</p>
        <ul data-reading-list-items></ul>
        <form method="dialog"><button class="btn btn-primary">Selesai</button></form>
    </div>
</dialog>
<?php echo $__env->make('live-chat.widget', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</body>
</html>
<?php /**PATH D:\DOKUMEN KULIAH\Tugas Kuliah\Project PKL\Direktorat Kemahasiswaan\website direktorat\resources\views/layouts/public.blade.php ENDPATH**/ ?>