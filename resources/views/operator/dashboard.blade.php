@extends('layouts.app')
@section('title','Dashboard CMS')
@section('breadcrumb')
<x-breadcrumb :items="[['label'=>'CMS Direktorat']]" />
@endsection
@section('content')
@php($metrics = [
    ['label' => 'Berita terbit', 'value' => $counts['published_news'], 'note' => $counts['draft_news'].' draf menunggu', 'route' => route('operator.news.index'), 'tone' => 'blue'],
    ['label' => 'Pengumuman aktif', 'value' => $counts['active_announcements'], 'note' => $counts['announcements'].' pengumuman tersimpan', 'route' => route('admin.announcements.index'), 'tone' => 'gold'],
    ['label' => 'Agenda mendatang', 'value' => $counts['upcoming_agendas'], 'note' => $counts['agendas'].' agenda keseluruhan', 'route' => route('operator.cms.section', 'agenda'), 'tone' => 'blue'],
    ['label' => 'Dokumen layanan', 'value' => $counts['documents'], 'note' => $counts['services'].' layanan tersedia', 'route' => route('operator.cms.section', 'dokumen'), 'tone' => 'gold'],
])
<section class="operator-welcome">
    <div class="operator-welcome-copy">
        <span class="operator-eyebrow">Direktorat Kemahasiswaan · Universitas Udayana</span>
        <h1>Selamat datang, {{ auth()->user()->name }}</h1>
        <p>Kelola informasi dan layanan kemahasiswaan dalam satu ruang kerja.</p>
        <div class="operator-welcome-actions">
            <a class="btn btn-primary" href="{{ route('operator.news.create') }}">Buat berita</a>
            <a class="btn btn-light" href="{{ route('operator.reports.index') }}">Lihat analitik</a>
        </div>
    </div>
    <div class="operator-welcome-aside" aria-label="Ringkasan publikasi">
        <span class="operator-live-dot"></span>
        <span class="operator-aside-label">Ruang pengelola aktif</span>
        <strong>{{ $counts['published_news'] + $counts['active_announcements'] }}</strong>
        <span>informasi dipublikasikan</span>
        <a href="{{ route('home') }}">Lihat halaman publik <span aria-hidden="true">→</span></a>
    </div>
</section>

<section class="operator-section" aria-labelledby="operator-overview-title">
    <div class="operator-section-heading">
        <div><span class="operator-eyebrow operator-eyebrow-dark">Ringkasan website</span><h2 id="operator-overview-title">Gambaran hari ini</h2></div>
        <span class="operator-date">{{ now()->translatedFormat('l, d F Y') }}</span>
    </div>
    <div class="operator-metrics">
        @foreach($metrics as $metric)
            <a class="operator-metric operator-metric-{{ $metric['tone'] }}" href="{{ $metric['route'] }}">
                <span>{{ $metric['label'] }}</span>
                <strong>{{ number_format($metric['value']) }}</strong>
                <small>{{ $metric['note'] }}</small>
                <span class="operator-metric-arrow" aria-hidden="true">↗</span>
            </a>
        @endforeach
    </div>
</section>

<section class="operator-section" aria-labelledby="operator-shortcuts-title">
    <div class="operator-section-heading">
        <div><span class="operator-eyebrow operator-eyebrow-dark">Akses cepat</span><h2 id="operator-shortcuts-title">Apa yang ingin dikelola?</h2></div>
    </div>
    <div class="operator-shortcut-grid">
        <a href="{{ route('operator.news.index') }}"><span class="operator-shortcut-mark">01</span><span><strong>Berita</strong><small>Tulis, sunting, dan terbitkan kabar terbaru</small></span><b aria-hidden="true">→</b></a>
        <a href="{{ route('admin.announcements.index') }}"><span class="operator-shortcut-mark">02</span><span><strong>Pengumuman</strong><small>Atur informasi penting untuk mahasiswa</small></span><b aria-hidden="true">→</b></a>
        <a href="{{ route('operator.schedule.index') }}"><span class="operator-shortcut-mark">03</span><span><strong>Jadwal program</strong><small>Kelola jadwal dan periode pendaftaran</small></span><b aria-hidden="true">→</b></a>
        <a href="{{ route('live-chat.inbox') }}"><span class="operator-shortcut-mark">04</span><span><strong>Live chat</strong><small>Tanggapi pertanyaan dari pengunjung</small></span><b aria-hidden="true">→</b></a>
    </div>
</section>

<div class="operator-dashboard-columns">
    <section class="operator-panel">
        <div class="operator-panel-heading"><div><span class="operator-eyebrow operator-eyebrow-dark">Konten terbaru</span><h2>Berita terbaru</h2></div><a href="{{ route('operator.news.index') }}">Semua berita <span aria-hidden="true">→</span></a></div>
        <div class="operator-record-list">
            @forelse($latestNews as $item)
                <article>
                    <span class="operator-record-mark" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <div><strong>{{ $item->title }}</strong><small>{{ $item->category?->name ?? 'Berita' }} · {{ $item->updated_at->translatedFormat('d M Y') }}</small></div>
                    <span class="operator-status operator-status-{{ $item->status }}">{{ $item->status === 'published' ? 'Terbit' : ($item->status === 'draft' ? 'Draf' : 'Arsip') }}</span>
                    <a class="operator-record-edit" href="{{ route('operator.news.edit', $item) }}">Sunting</a>
                </article>
            @empty
                <p class="operator-empty">Belum ada berita. Mulai dengan membuat publikasi pertama.</p>
            @endforelse
        </div>
    </section>
    <section class="operator-panel">
        <div class="operator-panel-heading"><div><span class="operator-eyebrow operator-eyebrow-dark">Selanjutnya</span><h2>Agenda mendatang</h2></div><a href="{{ route('operator.cms.section', 'agenda') }}">Kelola agenda <span aria-hidden="true">→</span></a></div>
        <div class="operator-agenda-list">
            @forelse($upcomingAgendas as $item)
                <article>
                    <time datetime="{{ $item->start_at->toDateString() }}"><strong>{{ $item->start_at->format('d') }}</strong><span>{{ $item->start_at->translatedFormat('M') }}</span></time>
                    <div><strong>{{ $item->title }}</strong><small>{{ $item->start_at->translatedFormat('l, H:i') }} · {{ $item->location ?: 'Lokasi belum ditentukan' }}</small></div>
                </article>
            @empty
                <p class="operator-empty">Belum ada agenda terjadwal.</p>
            @endforelse
        </div>
    </section>
</div>

<section class="operator-panel operator-activity">
    <div class="operator-panel-heading"><div><span class="operator-eyebrow operator-eyebrow-dark">Jejak kerja</span><h2>Aktivitas terbaru</h2></div></div>
    <div class="operator-activity-list">
        @forelse($activities as $activity)
            <article><span class="operator-activity-dot" aria-hidden="true"></span><div><strong>{{ $activity->user?->name ?? 'Sistem' }}</strong><p>{{ $activity->description }}</p></div><time datetime="{{ $activity->created_at->toIso8601String() }}">{{ $activity->created_at->diffForHumans() }}</time></article>
        @empty
            <p class="operator-empty">Aktivitas akan muncul di sini saat konten mulai dikelola.</p>
        @endforelse
    </div>
</section>
@endsection
