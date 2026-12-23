<header class="topbar">
    <button type="button" class="icon-btn" data-nav-toggle aria-label="Buka menu" id="navToggle"><x-icon name="menu" /></button>
    <a href="{{ route(auth()->user()?->isAdmin() ? 'operator.dashboard' : 'home') }}" class="topbar-brand" aria-label="Beranda"><x-brand /></a>
    <form action="{{ route(Route::has('search') ? 'search' : 'public.search') }}" method="GET" class="topbar-search" role="search">
        <x-icon name="search" />
        <input type="search" name="q" value="{{ request()->routeIs('search') ? request('q') : '' }}" placeholder="Cari prestasi, PKM…" aria-label="Pencarian global" minlength="2">
    </form>
    <span class="topbar-spacer"></span>
    <button type="button" class="btn btn-secondary btn-sm" data-cmdk-open title="Ctrl+K">Menu cepat</button>
    @if (config('simak.mode') === 'simak')
        <a href="{{ config('simak.portal_url') }}" class="btn btn-glass btn-sm topbar-portal" title="Kembali ke SIMAK-NG"><x-icon name="arrow-right" style="transform:scaleX(-1)" /> <span>SIMAK-NG</span></a>
    @endif
    @if(Route::has('notifications.index'))
        <x-notification-dropdown />
    @endif
    <x-user-dropdown />
</header>
