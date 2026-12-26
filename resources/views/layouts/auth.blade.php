<!DOCTYPE html>
<html lang="id">
<head>@include('layouts.head')<meta name="robots" content="noindex"></head>
<body class="auth">
<div class="auth-grid">
    <aside class="auth-side">
        <x-orbit/>
        <x-brand/>
        <div><h2>Ruang kerja operator</h2><p>Kelola berita, beasiswa, prestasi, dan layanan kemahasiswaan dari satu tempat.</p></div>
        <a href="{{ route('home') }}" class="btn btn-glass"><x-icon name="chevron-left"/>Kembali ke beranda</a>
    </aside>
    <main class="auth-main">@yield('content')</main>
</div>
</body>
</html>
