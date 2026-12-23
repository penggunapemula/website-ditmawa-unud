@extends('layouts.public')
@section('title', 'Beranda')
@section('content')
@php($banner = $banners->first())
<section class="home-start">
    <form action="{{ route('public.search') }}" role="search"><img src="{{ asset('images/rektorat.webp') }}" alt="Gedung Rektorat Universitas Udayana di Jimbaran" width="1290" height="1019" fetchpriority="high"><h1><label for="home-q">Apa yang Anda cari hari ini?</label></h1><div><input id="home-q" name="q" type="search" placeholder="Misalnya: beasiswa, PKM, jadwal" required><button>Cari</button></div></form>
    <nav aria-label="Pintasan">
        @foreach([['public.services', 'Program', 'PKM, PPKO, P2MW, Pilmapres'], ['public.student', 'Ruang Mahasiswa', 'Kalkulator IP dan persiapan'], ['public.agenda', 'Agenda', 'Jadwal kegiatan'], ['public.documents', 'Dokumen', 'Panduan dan formulir'], ['public.announcements', 'Pengumuman', 'Kabar resmi terbaru'], ['public.faq', 'Tanya jawab', 'Jawaban cepat']] as [$r, $name, $desc])
            <a href="{{ route($r) }}"><strong>{{ $name }}</strong><span>{{ $desc }}</span></a>
        @endforeach
    </nav>
</section>
@include('public.landing')
@include('public.partials.hub')
@if($links->isNotEmpty())
<section class="directorate-section">
    <div class="directorate-section-head"><div><span>Koneksi Cepat</span><h2>Akses Sistem Informasi</h2></div></div>
    <div class="quick-access-grid">
        @foreach($links as $link)
            <a class="quick-access-card" href="{{ $link->url }}" target="{{ $link->target }}" rel="noopener">
                <span class="quick-access-icon">{{ mb_substr($link->name, 0, 1) }}</span>
                <div><h3>{{ $link->name }}</h3><p>{{ $link->description }}</p></div><span aria-hidden="true">→</span>
            </a>
        @endforeach
    </div>
</section>
@endif

<section class="directorate-section directorate-about">
    <div>
        <span class="directorate-eyebrow dark">Tentang Kami</span>
        <h2>{{ $settings['site_name'] }}</h2>
        <p>{{ $settings['profile_description'] ?: 'Informasi profil Direktorat dapat diperbarui secara mandiri melalui dashboard Operator.' }}</p>
        <a class="text-link" href="{{ route('directorate.about') }}">Selengkapnya tentang Direktorat →</a>
    </div>
    <div class="directorate-stat-grid">
        <article><strong>{{ $news->count() + ($featuredNews ? 1 : 0) }}</strong><span>Berita tersedia</span></article>
        <article><strong>{{ $services->count() }}</strong><span>Layanan aktif</span></article>
    </div>
</section>

<section class="directorate-section" aria-labelledby="values-heading">
    <div class="directorate-section-head"><div><span>Nilai Institusi</span><h2 id="values-heading">Unggul, Mandiri, dan Berbudaya</h2></div><a class="text-link" href="{{ route('directorate.vision') }}">Visi &amp; Misi →</a></div>
    <div class="service-value-grid">
        <article><strong>Unggul</strong><p>Berorientasi pada kualitas dan capaian terbaik.</p></article>
        <article><strong>Mandiri</strong><p>Mampu mengambil inisiatif dan bertanggung jawab.</p></article>
        <article><strong>Berbudaya</strong><p>Berakar pada nilai dan kearifan budaya Indonesia.</p></article>
    </div>
</section>

@if($services->isNotEmpty())
<section class="directorate-section">
    <div class="directorate-section-head"><div><span>Layanan Utama</span><h2>Dukungan untuk Mahasiswa</h2></div><a class="text-link" href="{{ route('public.services') }}">Semua Layanan →</a></div>
    <div class="services-grid">
        @foreach($services as $service)
            <article>
                <span class="quick-access-icon">{{ mb_substr($service->name,0,1) }}</span>
                <h2>{{ $service->name }}</h2>
                <p>{{ $service->short_description ?: 'Informasi layanan dapat dilihat lebih lanjut pada halaman layanan.' }}</p>
                @if($service->external_url)<a class="text-link" href="{{ $service->external_url }}" target="_blank" rel="noopener">Akses layanan →</a>@else<a class="text-link" href="{{ route('public.services') }}">Lihat layanan →</a>@endif
            </article>
        @endforeach
    </div>
</section>
@endif

<section class="directorate-section">
    <div class="directorate-section-head"><div><span>Kabar Terbaru</span><h2>Berita Kemahasiswaan</h2></div><a class="text-link" href="{{ route('public.news.index') }}">Semua Berita →</a></div>
    @if($featuredNews || $news->isNotEmpty())
        <div class="news-grid">
            @foreach($featuredNews ? collect([$featuredNews])->merge($news) : $news as $item)
                @php($itemUrl = route('public.news.show', $item))
                <article class="@if($loop->first) news-featured @endif">
                    @if($item->thumbnail)<img src="{{ asset('storage/'.$item->thumbnail) }}" alt="{{ $item->title }}">@endif
                    <div><span>{{ $item->category?->name ?? 'Informasi' }} · {{ optional($item->published_at)->translatedFormat('d M Y') }}</span><h3><a href="{{ $itemUrl }}">{{ $item->title }}</a></h3><p>{{ $item->excerpt }}</p><button type="button" class="reading-save" data-reading-list-item="news-{{ $item->id }}" data-reading-list-title="{{ $item->title }}" data-reading-list-url="{{ $itemUrl }}" aria-pressed="false">Simpan untuk nanti</button></div>
                </article>
            @endforeach
        </div>
    @else
        <x-empty-state title="Belum ada berita" message="Berita yang dipublikasikan Operator akan tampil di sini." />
    @endif
</section>

@if($galleries->isNotEmpty())
<section class="directorate-section">
    <div class="directorate-section-head"><div><span>Dokumentasi</span><h2>Galeri Kegiatan</h2></div><a class="text-link" href="{{ route('public.gallery') }}">Semua Galeri →</a></div>
    <div class="gallery-grid">
        @foreach($galleries as $gallery)
            <article>
                @if($gallery->cover_image)<img src="{{ asset('storage/'.$gallery->cover_image) }}" alt="{{ $gallery->title }}" loading="lazy">@elseif($gallery->images->first())<img src="{{ asset('storage/'.$gallery->images->first()->image_path) }}" alt="{{ $gallery->title }}" loading="lazy">@endif
                <h3>{{ $gallery->title }}</h3>
                <span>{{ optional($gallery->event_date)->translatedFormat('d M Y') }}</span>
            </article>
        @endforeach
    </div>
</section>
@endif

<section class="directorate-section">
    <div class="directorate-section-head"><div><span>Pengumuman</span><h2>Papan Informasi</h2></div><a class="text-link" href="{{ route('public.announcements') }}">Semua Pengumuman →</a></div>
    <div class="announcement-board">
        @forelse($announcements as $announcement)
            @php($announcementUrl = route('public.announcements.show', $announcement))
            <article class="@if($announcement->priority === 'urgent') is-important @endif">
                <time>{{ optional($announcement->published_at)->translatedFormat('d M') }}</time>
                <div><span>{{ $announcement->category }}</span><h3><a href="{{ $announcementUrl }}">{{ $announcement->title }}</a></h3><p>{{ \Illuminate\Support\Str::limit($announcement->excerpt ?: strip_tags($announcement->body), 130) }}</p><a class="text-link" href="{{ $announcementUrl }}">Baca pengumuman →</a><br><button type="button" class="reading-save" data-reading-list-item="announcement-{{ $announcement->id }}" data-reading-list-title="{{ $announcement->title }}" data-reading-list-url="{{ $announcementUrl }}" aria-pressed="false">Simpan untuk nanti</button></div>
            </article>
        @empty
            <p class="muted">Belum ada pengumuman aktif.</p>
        @endforelse
    </div>
</section>

<section class="directorate-section">
    <div class="directorate-section-head"><div><span>Agenda</span><h2>Kegiatan Mendatang</h2></div><a class="text-link" href="{{ route('public.agenda') }}">Semua Agenda →</a></div>
    <div class="agenda-grid">
        @forelse($agendas as $agenda)
            <article><time><strong>{{ $agenda->start_at->format('d') }}</strong><span>{{ $agenda->start_at->translatedFormat('M Y') }}</span></time><div><h3>{{ $agenda->title }}</h3><p>{{ $agenda->location ?: 'Lokasi belum ditentukan' }}</p></div></article>
        @empty
            <p class="muted">Belum ada agenda mendatang.</p>
        @endforelse
    </div>
</section>
@endsection
