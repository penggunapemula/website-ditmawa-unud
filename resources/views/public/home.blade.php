@extends('layouts.public')
@section('title', 'Beranda')
@section('content')
<section class="hero" data-hero>
    <img class="hero-photo" src="{{ asset('images/rektorat.webp') }}" srcset="{{ asset('images/rektorat-640.webp') }} 640w, {{ asset('images/rektorat-960.webp') }} 960w, {{ asset('images/rektorat.webp') }} 1290w" sizes="(max-width: 700px) 90vw, 100vw" alt="Gedung Rektorat Universitas Udayana" width="1290" height="1019" fetchpriority="high">
    <div class="wrap hero-grid">
    <div class="hero-body">
        <h1>Layanan kemahasiswaan Universitas Udayana</h1>
        <p>{{ $site->site_description }}</p>
        <form class="hero-search glass" action="{{ route('public.search') }}" role="search" data-suggest="{{ route('public.search.suggest') }}">
            <x-icon name="search"/>
            <label class="sr-only" for="hero-q">Cari informasi</label>
            <input id="hero-q" name="q" placeholder="Cari beasiswa, pengumuman, dokumen" minlength="2" maxlength="80" autocomplete="off" required>
            <button class="btn btn-primary">Cari</button>
        </form>
        <p class="suggest">@foreach(['beasiswa', 'PKM', 'organisasi', 'akun'] as $word)<a href="{{ route('public.search', ['q' => $word]) }}">{{ $word }}</a>@endforeach</p>
    </div>
    <div class="hero-stage" data-constellation>
        <canvas aria-hidden="true"></canvas>
        <x-orbit/>
        @foreach([['scholarships.index', 'graduation', 'Beasiswa'], ['prestasi.public.index', 'trophy', 'Prestasi'], ['pkm.public.index', 'flask', 'PKM'], ['organizations.index', 'users', 'Ormawa']] as [$r, $icon, $label])
            <a href="{{ route($r) }}" class="portal portal-{{ $loop->index }} glass-dark"><x-icon :name="$icon"/><span>{{ $label }}</span></a>
        @endforeach
    </div>
    </div>
</section>

<div class="lembar">
<nav class="quick wrap" aria-label="Pintasan layanan">
    @foreach([['scholarships.index', 'graduation', 'Cari beasiswa', 'Jadwal, syarat, dan tenggat'], ['pkm.public.index', 'flask', 'Daftar PKM', 'Skema, periode, dan alur'], ['prestasi.public.index', 'trophy', 'Lihat prestasi', 'Capaian mahasiswa Udayana'], ['public.calendar', 'calendar', 'Lihat jadwal', 'Semua tenggat dan agenda']] as [$r, $icon, $title, $text])
        <a href="{{ route($r) }}" class="glass" style="--i:{{ $loop->index }}"><x-icon :name="$icon"/><strong>{{ $title }}</strong><span>{{ $text }}</span></a>
    @endforeach
</nav>

@if($banners->isNotEmpty())
<section class="wrap banners" aria-label="Sorotan" data-scroller>
    @foreach($banners as $banner)
        <article @class(['banner', 'has-image' => $banner->image])>
            @if($banner->image)<img src="{{ Storage::url($banner->image) }}" alt="" loading="lazy" width="1200" height="400">@endif
            <div><h2>{{ $banner->title }}</h2>@if($banner->subtitle)<p>{{ $banner->subtitle }}</p>@endif
            @if($banner->button_url)<a class="btn btn-amber" href="{{ $banner->button_url }}">{{ $banner->button_text ?: 'Buka informasi' }}</a>@endif</div>
        </article>
    @endforeach
</section>
@endif

@if($open->isNotEmpty() || $openScholarships->isNotEmpty())
<section class="wrap open-now" aria-labelledby="open-title">
    <h2 id="open-title">Pendaftaran yang sedang dibuka</h2>
    <ul>
        @foreach($openScholarships as $s)
            <li><a href="{{ route('scholarships.show', $s->slug) }}">{{ $s->name }}</a><span class="countdown" data-countdown="{{ $s->close_at->endOfDay()->toIso8601String() }}">Ditutup {{ $s->close_at->translatedFormat('d F Y') }}</span></li>
        @endforeach
        @foreach($open as $c)
            <li><a href="{{ $c->registration_url ?: route('public.services').'#jadwal' }}">{{ $c->name }} {{ $c->year }}</a><span class="countdown" data-countdown="{{ $c->close_at->endOfDay()->toIso8601String() }}">Ditutup {{ $c->close_at->translatedFormat('d F Y') }}</span></li>
        @endforeach
    </ul>
</section>
@endif

{{-- Pintu masuk untuk pengunjung yang belum tahu nama layanannya. --}}
<section class="wrap needs reveal" aria-labelledby="needs-title">
    <div class="section-head"><h2 id="needs-title">Mulai dari kebutuhan Anda</h2></div>
    <ul class="needs-grid">
        @foreach([
            ['public.guide', 'graduation', 'Saya mahasiswa baru', 'Langkah awal, akun yang perlu aktif, dan sistem yang akan dipakai.'],
            ['public.finder', 'search', 'Belum tahu layanannya', 'Jawab tiga pertanyaan singkat.'],
            ['public.checklist', 'file-text', 'Menyiapkan berkas', 'Cek syarat sebelum mendaftar.'],
            ['public.counseling', 'users', 'Butuh teman bicara', 'Jalur konseling mahasiswa.'],
            ['aspirations.create', 'chat', 'Ada keluhan atau usul', 'Kirim tanpa akun, lalu lacak.'],
        ] as [$r, $icon, $title, $text])
            <li><a href="{{ route($r) }}"><x-icon :name="$icon"/><strong>{{ $title }}</strong><span>{{ $text }}</span></a></li>
        @endforeach
    </ul>
</section>

@php($tour = [
    ['graduation', 'Beasiswa', 'Lihat tenggat terdekat, syarat, dan berkas sebelum mendaftar.', 'scholarships.index', 'Cari beasiswa', $openScholarships->map(fn ($x) => [$x->name, 'Ditutup '.$x->close_at->translatedFormat('d M Y')])],
    ['flask', 'PKM', 'Dari gagasan sampai proposal: skema, periode, dan alur pendaftaran.', 'pkm.public.index', 'Buka informasi PKM', $open->map(fn ($x) => [$x->name, 'Ditutup '.$x->close_at->translatedFormat('d M Y')])],
    ['trophy', 'Prestasi', 'Capaian mahasiswa yang sudah diverifikasi dan diterbitkan Direktorat.', 'prestasi.public.index', 'Lihat prestasi', $achievements->take(3)->map(fn ($x) => [$x->title, $x->level?->name.' · '.$x->event_date->year])],
    ['users', 'Ormawa', 'Temukan unit kegiatan dan himpunan yang sesuai minatmu.', 'organizations.index', 'Jelajahi Ormawa', $organizations->map(fn ($x) => [$x->name, $x->interest ?: $x->type])],
])
<section class="tour" data-tour aria-labelledby="tour-title">
    <div class="tour-pin">
        <div class="wrap">
            <div class="section-head"><h2 id="tour-title">Tur layanan</h2>
                <div class="tour-steps" hidden>@foreach($tour as $t)<button type="button" data-tour-go="{{ $loop->index }}">{{ $t[1] }}</button>@endforeach</div>
            </div>
            <div class="tour-bar" aria-hidden="true"><b></b></div>
            <div class="tour-panels">
                @foreach($tour as [$icon, $name, $text, $r, $cta, $rows])
                    <article class="tour-panel" data-tour-panel>
                        <div class="tour-copy">
                            <h3>{{ $name }}</h3>
                            <p class="lead">{{ $text }}</p>
                            <a class="btn btn-amber" href="{{ route($r) }}">{{ $cta }}</a>
                        </div>
                        <div class="tour-art">
                            <x-orbit/>
                            <span class="tour-icon glass-dark"><x-icon :name="$icon"/></span>
                            @if($rows->isNotEmpty())<ul>@foreach($rows as [$title, $meta])<li class="glass" style="--i:{{ $loop->index }}"><strong>{{ $title }}</strong><span>{{ $meta }}</span></li>@endforeach</ul>@endif
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="wrap intro reveal">
    <h2>Tentang Direktorat</h2>
    <div><p class="lead">{{ $site->profile_description }}</p><a href="{{ route('directorate.profile') }}">Baca profil Direktorat</a></div>
</section>

<section class="wrap editorial reveal" aria-labelledby="news-title">
    <div class="section-head"><h2 id="news-title">Berita</h2><a href="{{ route('public.news.index') }}">Semua berita</a></div>
    @if($featured)
        <div class="editorial-grid">
            @include('public.news.lead', ['item' => $featured])
            <ul class="news-list">@foreach($news as $item)<li>@include('public.news.row', ['item' => $item])</li>@endforeach</ul>
        </div>
    @else
        <x-empty title="Belum ada berita" text="Berita yang diterbitkan operator tampil di sini."/>
    @endif
</section>

<section class="wrap split reveal">
    <div>
        <div class="section-head"><h2>Pengumuman</h2><a href="{{ route('public.announcements') }}">Semua pengumuman</a></div>
        <ul class="notice-list">
            @forelse($announcements as $a)
                <li @class(['is-important' => $a->priority === 'penting'])><time>{{ $a->published_at?->translatedFormat('d M Y') }}</time><a href="{{ route('public.announcements.show', $a) }}">{{ $a->title }}</a></li>
            @empty<li class="is-empty"><x-empty title="Belum ada pengumuman" text="Pengumuman aktif tampil di sini."/></li>@endforelse
        </ul>
    </div>
    <div>
        <div class="section-head"><h2>Agenda terdekat</h2><a href="{{ route('public.agenda') }}">Semua agenda</a></div>
        <ol class="timeline">
            @forelse($agendas as $a)
                <li><time datetime="{{ $a->start_at->toIso8601String() }}">{{ $a->start_at->translatedFormat('d M, H.i') }} WITA</time><strong>{{ $a->title }}</strong><span>{{ $a->location }}</span></li>
            @empty<li class="is-empty"><x-empty title="Belum ada agenda" text="Kegiatan mendatang tampil di sini."/></li>@endforelse
        </ol>
    </div>
</section>

<section class="numbers reveal" aria-labelledby="stats-title">
    <x-orbit/>
    <div class="wrap">
        <div class="section-head"><h2 id="stats-title">Angka kemahasiswaan</h2><a href="{{ route('statistics') }}">Buka statistik</a></div>
        <dl>
            @foreach($stats as $metric)
                <div class="glass-dark"><dt>{{ $metric['label'] }}</dt><dd data-count="{{ $metric['total'] }}">{{ $metric['total'] }}</dd><dd class="sumber">@if($metric['sample'])<x-sample/>@else<small>Sumber: database website, {{ now()->translatedFormat('d M Y') }}</small>@endif</dd></div>
            @endforeach
        </dl>
    </div>
</section>

@if($achievements->isNotEmpty())
<section class="wrap reveal">
    <div class="section-head"><h2>Prestasi terbaru</h2><a href="{{ route('prestasi.public.index') }}">Semua prestasi</a></div>
    <div class="mosaic">@foreach($achievements as $item)@include('public.achievements.tile', ['item' => $item])@endforeach</div>
</section>
@endif

@php($photos = $galleries->flatMap->images->take(12))
@if($photos->isNotEmpty())
<section class="reveal">
    <div class="wrap section-head"><h2>Galeri kegiatan</h2><a href="{{ route('public.gallery') }}">Semua album</a></div>
    <div class="strip" data-drag-scroll tabindex="0" aria-label="Geser untuk melihat foto">
        @foreach($photos as $photo)<a href="{{ Storage::url($photo->image_path) }}" data-lightbox="home" data-caption="{{ $photo->caption }}"><img src="{{ Storage::url($photo->image_path) }}" @if($set = \App\Support\Img::srcset($photo->image_path)) srcset="{{ $set }}" sizes="320px" @endif alt="{{ $photo->caption ?: 'Foto kegiatan' }}" loading="lazy" width="320" height="220"></a>@endforeach
    </div>
</section>
@endif

@if($documents->isNotEmpty())
<section class="wrap latest-docs reveal" aria-labelledby="docs-title">
    <div class="section-head"><h2 id="docs-title">Dokumen terbaru</h2><a href="{{ route('public.documents') }}">Semua dokumen</a></div>
    <ul class="docs">@foreach($documents as $d)@include('public.partials.document', ['d' => $d, 'level' => 'h3'])@endforeach</ul>
</section>
@endif

<section class="wrap systems-mini reveal">
    <div class="section-head"><h2>Sistem informasi utama</h2><a href="{{ route('public.systems') }}">Semua sistem</a></div>
    <ul>@foreach($links as $link)<li><a href="{{ $link->url }}" target="_blank" rel="noopener"><strong>{{ $link->name }}</strong><span>{{ $link->description }}</span><x-icon name="external"/></a></li>@endforeach</ul>
</section>
</div>
@endsection
