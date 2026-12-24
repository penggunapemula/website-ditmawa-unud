<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex">
    <meta name="theme-color" content="#132a4f">
    <title>Portal Operator — Direktorat Kemahasiswaan</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
    @vite(['resources/css/app.css'])
</head>
<body class="operator-login-page">
    <main class="operator-login-layout">
        <aside class="operator-login-brand">
            <a href="{{ route('public.contact') }}" class="operator-login-back"><span aria-hidden="true">←</span> Kembali ke kontak</a>
            <div class="operator-login-identity">
                <img src="{{ asset('images/unud-logo.png') }}" alt="Universitas Udayana">
                <span>Universitas Udayana</span>
            </div>
            <div class="operator-login-intro">
                <span class="operator-eyebrow">Ruang pengelola</span>
                <h1>Informasi kemahasiswaan, dikelola lebih mudah.</h1>
                <p>Portal internal Direktorat Kemahasiswaan untuk memperbarui informasi dan layanan bagi mahasiswa.</p>
            </div>
            <div class="operator-login-brand-footer"><span></span> Direktorat Kemahasiswaan</div>
        </aside>
        <section class="operator-login-main">
            <form class="operator-login-card" method="POST" action="{{ route('operator.login.attempt') }}">
                @csrf
                <span class="operator-login-mobile-brand">UNIVERSITAS UDAYANA</span>
                <span class="operator-eyebrow operator-eyebrow-dark">Akses terbatas</span>
                <h2>Masuk ke portal</h2>
                <p class="operator-login-description">Gunakan akun operator yang telah diberikan oleh Direktorat.</p>
                @if(session('status'))
                    <p class="operator-login-notice" role="status">{{ session('status') }}</p>
                @endif
                @error('email')<p class="operator-login-error" role="alert">{{ $message }}</p>@enderror
                <label for="operator-email">Email operator</label>
                <input id="operator-email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                <label for="operator-password">Kata sandi</label>
                <input id="operator-password" type="password" name="password" autocomplete="current-password" required>
                <label class="operator-login-remember"><input type="checkbox" name="remember" value="1"> <span>Ingat saya di perangkat ini</span></label>
                <button type="submit">Masuk ke portal <span aria-hidden="true">→</span></button>
                <a class="operator-login-contact" href="{{ route('public.contact') }}">Perlu bantuan akses? Hubungi Direktorat</a>
            </form>
        </section>
    </main>
</body>
</html>
