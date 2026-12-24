@extends('layouts.public')
@section('title', 'Beranda')
@section('content')
@php($banner = $banners->first())
<section class="home-start">
    <form action="{{ route('public.search') }}" role="search"><img src="{{ asset('images/rektorat.webp') }}" alt="Gedung Rektorat Universitas Udayana di Jimbaran" width="1290" height="1019" fetchpriority="high"><h1><label for="home-q">Apa yang Anda cari hari ini?</label></h1><div><input id="home-q" name="q" type="search" placeholder="Misalnya: beasiswa, PKM, jadwal" required><button>Cari</button></div></form>
    <nav aria-label="Pintasan">
        @foreach([['public.services', '#alur', 'Alur pendaftaran', 'Lihat tahapan dari awal'], ['public.services', '#program', 'Program', 'PKM, PPKO, P2MW, Pilmapres'], ['public.agenda', '', 'Agenda', 'Jadwal kegiatan'], ['public.documents', '', 'Dokumen', 'Panduan dan formulir']] as [$r, $hash, $name, $desc])
            <a href="{{ route($r).$hash }}"><strong>{{ $name }}</strong><span>{{ $desc }}</span></a>
        @endforeach
    </nav>
</section>
@php($next = \App\Models\Competition::whereDate('open_at', '<=', today())->whereDate('close_at', '>=', today())->orderBy('close_at')->first())
@if($next)
<a class="deadline" href="{{ route('public.services') }}#program"><span>Pendaftaran dibuka</span><strong>{{ $next->name }} {{ $next->year }}</strong><em data-deadline="{{ $next->close_at->copy()->endOfDay()->toIso8601String() }}"></em></a>
@endif
<section class="directorate-section">
    <div class="directorate-section-head"><div><span>Kabar Terbaru</span><h2>Berita Kemahasiswaan</h2></div><a class="text-link" href="{{ route('public.news.index') }}">Semua Berita →</a></div>
    @if($featuredNews || $news->isNotEmpty())
        <div class="news-grid">
            @foreach($featuredNews ? collect([$featuredNews])->merge($news)->take(3) : $news->take(3) as $item)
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

<div class="home-duo">
<section class="directorate-section">
    <div class="directorate-section-head"><div><span>Pengumuman</span><h2>Papan Informasi</h2></div><a class="text-link" href="{{ route('public.announcements') }}">Semua Pengumuman →</a></div>
    <div class="announcement-board">
        @forelse($announcements->take(3) as $announcement)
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
        @forelse($agendas->take(3) as $agenda)
            <article><time><strong>{{ $agenda->start_at->format('d') }}</strong><span>{{ $agenda->start_at->translatedFormat('M Y') }}</span></time><div><h3>{{ $agenda->title }}</h3><p>{{ $agenda->location ?: 'Lokasi belum ditentukan' }}</p></div></article>
        @empty
            <p class="muted">Belum ada agenda mendatang.</p>
        @endforelse
    </div>
</section>
</div>
@endsection
