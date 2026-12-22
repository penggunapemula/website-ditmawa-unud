<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#132a4f">
    <title>@yield('title', 'Masuk') — Profil Direktorat Universitas Udayana</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-body">
<div class="ambient" aria-hidden="true"></div>
<div class="auth-grid">
    <aside class="auth-hero">
        <div class="auth-hero-in">
            <x-brand />
            <h2>Selamat Datang</h2>
            <h1>Satu pintu layanan kemahasiswaan.</h1>
            <p>Kelola prestasi dan PKM, jadwalkan bimbingan, serta berkonsultasi dengan dosen pembimbing — dalam satu aplikasi.</p>
            <ul>
                <li><x-icon name="trophy" /> Pengajuan prestasi dengan verifikasi bertahap</li>
                <li><x-icon name="flask" /> PKM terintegrasi: tim, proposal, dan seleksi</li>
                <li><x-icon name="chat" /> Chat dan jadwal bimbingan dengan dosen pembimbing</li>
            </ul>
        </div>
    </aside>
    <section class="auth-panel">
        <div class="auth-card glass">
            <div class="auth-card-head">
                <x-brand class="auth-mini" />
                <h2>@yield('heading', 'Masuk ke akun Anda')</h2>
                <p>Sistem Informasi Kemahasiswaan Universitas Udayana</p>
            </div>
            @yield('content')
            <p class="auth-verify">Kendala masuk? Hubungi administrator Direktorat Kemahasiswaan. · <a href="https://www.unud.ac.id" target="_blank" rel="noopener noreferrer">unud.ac.id</a></p>
            <p class="auth-verify"><a href="{{ route('prestasi.public.index') }}">Lihat galeri prestasi</a> · <a href="{{ route('pkm.public.index') }}">Informasi PKM</a></p>
        </div>
    </section>
</div>
@include('live-chat.widget')
</body>
</html>
