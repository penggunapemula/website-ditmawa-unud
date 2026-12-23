<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#132a4f">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Profil Direktorat Universitas Udayana</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body data-page="@yield('page', '')" @class(['is-embedded' => config('simak.embedded.enabled')])>
<div class="ambient" aria-hidden="true"></div>
<div class="shell" id="shell">
    <x-sidebar />
    <div class="sidebar-scrim" data-nav-close></div>
    <div class="main">
        <x-topbar />
        <main class="content" id="content">
            @yield('breadcrumb')
            <x-alert />
            @if(auth()->user()?->isAdmin())<div class="operator-shortcuts"><a class="btn btn-primary" href="{{ route('operator.reports.index') }}">Laporan &amp; analitik</a><a class="btn btn-secondary" href="{{ route('live-chat.inbox') }}">Inbox live chat</a></div>@endif
            @yield('content')
        </main>
        <footer class="app-foot"><span><strong>Profil Direktorat Universitas Udayana</strong></span><span>Copyright &copy; {{ now()->year }} All rights reserved.</span></footer>
    </div>
    <x-bottom-nav />
</div>
@stack('scripts')
@include('live-chat.widget')
</body>
</html>
