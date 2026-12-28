<!DOCTYPE html>
<html lang="id">
<head>@include('layouts.head')<meta name="robots" content="noindex"></head>
<body class="operator">
@php($groups = \App\Support\Navigation::groups())
@php($current = url()->current())
{{-- Item aktif adalah URL menu terpanjang yang menjadi awalan alamat saat ini, sehingga hanya satu. --}}
@php($activeUrl = collect($groups)->flatten(1)->pluck('url')->reject(fn ($u) => rtrim($u, '/') === url('/'))->filter(fn ($u) => $current === $u || str_starts_with($current, $u.'/'))->sortByDesc(fn ($u) => strlen($u))->first())
<a class="skip" href="#isi">Langsung ke isi</a>
<div class="shell">
    <aside class="sidebar" id="sidebar" aria-label="Menu operator">
        <div class="sidebar-head"><x-brand/><button type="button" class="icon-btn" data-sidebar-compact aria-label="Ringkas atau lebarkan menu"><x-icon name="chevron-left"/></button></div>
        <label class="sr-only" for="menu-q">Cari menu</label><input id="menu-q" type="search" placeholder="Cari menu" data-menu-search>
        <nav>
            @foreach($groups as $group => $items)
                @if($group === 'Ringkasan')
                    @foreach($items as $item)
                        <a href="{{ $item['url'] }}" title="{{ $item['label'] }}" data-menu-item @if($item['url'] === $activeUrl) aria-current="page" @endif><x-icon :name="$item['icon']"/><span>{{ $item['label'] }}</span>@if($item['badge'])<b class="count">{{ $item['badge'] }}</b>@endif</a>
                    @endforeach
                @else
                <details data-group="{{ $group }}" @if(collect($items)->contains(fn ($i) => $i['url'] === $activeUrl) || (! $activeUrl && $loop->first)) open @endif><summary>{{ $group }}<x-icon name="chevron-down"/></summary>
                    @foreach($items as $item)
                        <a href="{{ $item['url'] }}" title="{{ $item['label'] }}" data-menu-item @if($item['url'] === $activeUrl) aria-current="page" @endif><x-icon :name="$item['icon']"/><span>{{ $item['label'] }}</span>@if($item['badge'])<b class="count">{{ $item['badge'] }}</b>@endif</a>
                    @endforeach
                    @if($group === 'Akun')<form method="post" action="{{ route('logout') }}">@csrf<button title="Keluar"><x-icon name="logout"/><span>Keluar</span></button></form>@endif
                </details>
                @endif
            @endforeach
        </nav>
    </aside>
    <div class="scrim" data-sidebar-close></div>
    <div class="workspace">
        @unless(request()->routeIs('operator.dashboard'))
        <header class="topbar glass"><button type="button" class="icon-btn" data-sidebar-open aria-label="Buka menu"><x-icon name="menu"/></button><h1>@yield('title')</h1><span class="muted">{{ auth()->user()->name }}</span></header>
        @endunless
        <main id="isi">
            @if($errors->any())<div class="note note-error" role="alert"><strong>Periksa isian berikut.</strong> {{ $errors->first() }}</div>@endif
            @yield('content')
        </main>
    </div>
    <nav class="dock glass" aria-label="Pintasan">
        @foreach([$groups['Ringkasan'][0], $groups['Publikasi'][0], $groups['Komunikasi'][0], $groups['Komunikasi'][1]] as $item)
            <a href="{{ $item['url'] }}" @if($item['url'] === $activeUrl) aria-current="page" @endif><x-icon :name="$item['icon']"/>{{ Str::before($item['label'], ' dan ') }}</a>
        @endforeach
        <button type="button" data-sidebar-open><x-icon name="menu"/>Menu</button>
    </nav>
</div>
<dialog class="modal" id="confirm" aria-labelledby="confirm-title"><h2 id="confirm-title">Konfirmasi</h2><p data-confirm-text></p><div class="actions"><button type="button" class="btn btn-ghost" data-close>Batal</button><button type="button" class="btn btn-danger" data-confirm-yes>Ya, lanjutkan</button></div></dialog>
<div class="toasts" aria-live="polite" data-toasts>
    @if(session('success'))<p class="toast">{{ session('success') }}</p>@endif
    @if(session('error'))<p class="toast is-error">{{ session('error') }}</p>@endif
</div>
</body>
</html>
