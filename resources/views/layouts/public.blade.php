<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.head')
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
</head>
<body class="public" data-pwa>
@php($menu = \App\Support\Menu::tree())
<a class="skip" href="#isi">Langsung ke isi</a>
<header class="nav glass" data-nav>
    <a href="{{ route('home') }}" class="nav-brand"><x-brand/></a>
    <nav class="nav-links" aria-label="Menu utama">
        @foreach($menu as $item)
            @if($item['children'])
                <div class="nav-drop" data-dropdown>
                    <button type="button" aria-expanded="false" @class(['is-active' => $item['active']])>{{ $item['label'] }}<x-icon name="chevron-down"/></button>
                    <div class="nav-panel glass">@foreach($item['children'] as $child)<a href="{{ $child['href'] }}" @if($child['active']) aria-current="page" @endif>{{ $child['label'] }}</a>@endforeach</div>
                </div>
            @else
                <a href="{{ $item['href'] }}" @class(['is-active' => $item['active']])>{{ $item['label'] }}</a>
            @endif
        @endforeach
    </nav>
    <div class="nav-tools">
        <a href="{{ route('public.search') }}" class="icon-btn" aria-label="Cari"><x-icon name="search"/></a>
        <a href="{{ route('public.saved') }}" class="icon-btn" aria-label="Pengingat saya"><x-icon name="bookmark"/><span class="count" data-saved-count hidden>0</span></a>
        <button type="button" class="icon-btn nav-burger" data-open="drawer" aria-label="Buka menu"><x-icon name="menu"/></button>
    </div>
</header>
<dialog class="drawer" id="drawer" aria-label="Menu">
    <div class="drawer-head"><x-brand/><button type="button" class="icon-btn" data-close aria-label="Tutup menu"><x-icon name="x"/></button></div>
    @foreach($menu as $item)
        @if($item['children'])
            <details @if($item['active']) open @endif><summary>{{ $item['label'] }}<x-icon name="chevron-down"/></summary>
                @foreach($item['children'] as $child)<a href="{{ $child['href'] }}" @if($child['active']) aria-current="page" @endif>{{ $child['label'] }}</a>@endforeach
            </details>
        @else
            <a href="{{ $item['href'] }}" @if($item['active']) aria-current="page" @endif>{{ $item['label'] }}</a>
        @endif
    @endforeach
</dialog>

<main id="isi">@yield('content')</main>

@unless(request()->routeIs('offline', 'home'))
<div class="feedback wrap" data-feedback="{{ route('feedback.store') }}" data-path="/{{ request()->path() === '/' ? '' : request()->path() }}">
    <span>Apakah informasi ini membantu?</span>
    <button type="button" class="btn btn-ghost" data-helpful="1">Ya</button>
    <button type="button" class="btn btn-ghost" data-helpful="0">Tidak</button>
</div>
@endunless

<footer class="foot">
    <x-orbit/>
    <div class="wrap foot-grid">
        <section>
            <x-brand/>
            <p>{{ $site->footer_description ?: $site->site_description }}</p>
            <div class="foot-social">@foreach($site->social() as $s)<a href="{{ $s['url'] }}" target="_blank" rel="noopener">{{ $s['label'] }}</a>@endforeach</div>
        </section>
        @if($site->address || $site->contact_phone || $site->contact_email || $site->service_hours || $site->map_url)
        <section>
            <h2>Hubungi kami</h2>
            <ul>
                @if($site->address)<li><x-icon name="pin"/>{{ $site->address }}</li>@endif
                @if($site->contact_phone)<li><x-icon name="phone"/><a href="tel:{{ preg_replace('/[^0-9+]/', '', $site->contact_phone) }}">{{ $site->contact_phone }}</a></li>@endif
                @if($site->contact_email)<li><x-icon name="mail"/><a href="mailto:{{ $site->contact_email }}">{{ $site->contact_email }}</a></li>@endif
                @if($site->service_hours)<li><x-icon name="clock"/>{{ $site->service_hours }}</li>@endif
                @if($site->map_url)<li><x-icon name="external"/><a href="{{ $site->map_url }}" target="_blank" rel="noopener">Lihat di peta</a></li>@endif
            </ul>
        </section>
        @endif
        <section>
            <h2>Tautan penting</h2>
            <ul>
                @foreach(['directorate.profile' => 'Profil', 'directorate.organization' => 'Organisasi', 'scholarships.index' => 'Beasiswa', 'aspirations.create' => 'Aspirasi dan pengaduan', 'public.counseling' => 'Konseling dan kontak darurat', 'public.privacy' => 'Kebijakan privasi'] as $r => $label)<li><a href="{{ route($r) }}">{{ $label }}</a></li>@endforeach
            </ul>
        </section>
        <section>
            <h2>Sistem informasi</h2>
            <ul>
                @foreach(['https://sinmawa.unud.ac.id' => 'SINMAWA', 'https://simak-ng.unud.ac.id' => 'SIMAK-NG', 'https://imissu.unud.ac.id' => 'IMISSU', 'https://www.unud.ac.id' => 'unud.ac.id'] as $u => $label)<li><a href="{{ $u }}" target="_blank" rel="noopener">{{ $label }}</a></li>@endforeach
                <li><a href="{{ route('public.systems') }}">Semua sistem</a></li>
            </ul>
        </section>
    </div>
    <div class="wrap foot-bottom">
        <span>&copy; {{ now()->year }} {{ $site->copyright_text ?: 'Universitas Udayana' }}</span>
        <div class="reading-tools">
            <button type="button" data-a11y="text" aria-pressed="false"><x-icon name="type"/>Perbesar teks</button>
            <button type="button" data-a11y="motion" aria-pressed="false">Kurangi animasi</button>
            <button type="button" data-top><x-icon name="arrow-up"/>Ke atas</button>
        </div>
    </div>
</footer>

<nav class="dock glass" aria-label="Pintasan">
    @foreach([['home', 'home', 'Beranda'], ['public.services', 'layers', 'Layanan'], ['scholarships.index', 'graduation', 'Beasiswa'], ['public.calendar', 'calendar', 'Tenggat']] as [$r, $icon, $label])
        <a href="{{ route($r) }}" @if(request()->routeIs($r)) aria-current="page" @endif><x-icon :name="$icon"/>{{ $label }}</a>
    @endforeach
    <button type="button" data-open="drawer"><x-icon name="menu"/>Menu</button>
</nav>

<button type="button" class="chat-fab" data-open="chat" aria-label="Buka live chat"><x-icon name="chat"/></button>
<dialog class="chat" id="chat" data-chat data-url="{{ route('live-chat.send') }}" aria-labelledby="chat-title">
    <header><div><h2 id="chat-title">Live chat</h2><small data-chat-status>{{ $site->isOpenNow() === false ? 'Di luar jam layanan. Pesan dibalas saat operator aktif.' : ($site->service_hours ?: 'Tinggalkan pesan untuk operator.') }}</small></div><button type="button" class="icon-btn" data-close aria-label="Tutup"><x-icon name="x"/></button></header>
    <div class="chat-log" data-chat-log aria-live="polite"><p class="muted">Tulis pertanyaan Anda. Jangan kirim data sensitif.</p></div>
    <form data-chat-form>
        <label class="sr-only" for="chat-mode">Tujuan</label>
        <select id="chat-mode" name="mode"><option value="operator">Operator</option>@if(config('services.anthropic.key'))<option value="ai">Asisten AI</option>@endif</select>
        <label class="sr-only" for="chat-body">Pesan</label>
        <input id="chat-body" name="body" maxlength="1000" required autocomplete="off" placeholder="Tulis pesan">
        <button class="btn btn-primary" aria-label="Kirim"><x-icon name="send"/></button>
        <small data-chat-sent aria-live="polite"></small>
    </form>
</dialog>
<div class="toasts" aria-live="polite" data-toasts></div>
</body>
</html>
