@extends('layouts.app')
@section('title','Dashboard CMS')
@section('breadcrumb')
<x-breadcrumb :items="[['label'=>'CMS Direktorat']]" />
@endsection
@section('content')
<x-page-header title="Dashboard CMS" description="Ringkasan konten dan aktivitas website Direktorat Kemahasiswaan." />
<div class="stat-grid">
    <article><span>Berita</span><strong>{{ $counts['news'] }}</strong><small>{{ $counts['published_news'] }} dipublikasikan</small></article>
    <article><span>Pengumuman Aktif</span><strong>{{ $counts['active_announcements'] }}</strong><small>{{ $counts['announcements'] }} total</small></article>
    <article><span>Agenda Mendatang</span><strong>{{ $counts['upcoming_agendas'] }}</strong><small>{{ $counts['agendas'] }} total</small></article>
    <article><span>Layanan</span><strong>{{ $counts['services'] }}</strong><small>{{ $counts['documents'] }} dokumen</small></article>
</div>
<div class="cms-action-grid">
    <a class="cms-action" href="{{ route('operator.reports.index') }}">Lihat Analitik Program</a>
    <a class="cms-action" href="{{ route('live-chat.inbox') }}">Buka Inbox Live Chat</a>
    <a class="cms-action" href="{{ route('operator.news.create') }}">+ Tambah Berita</a>
    <a class="cms-action" href="{{ route('admin.announcements.create') }}">+ Tambah Pengumuman</a>
    <a class="cms-action" href="{{ route('operator.cms.section','agenda') }}">+ Kelola Agenda</a>
    <a class="cms-action" href="{{ route('operator.cms.section','organisasi') }}">+ Kelola Struktur</a>
</div>
<section class="surface-card operator-overview">
    <div>
        <span class="operator-kicker">Ringkasan program</span>
        <h2>Pantau dampak kegiatan mahasiswa</h2>
        <p>Lihat tren prestasi, pengajuan PKM, P2MW, dan Pilmapres berdasarkan periode yang Anda pilih.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('operator.reports.index') }}">Buka laporan &amp; analitik</a>
</section>
<div class="cms-dashboard-grid">
    <section class="surface-card"><h2>Berita Terbaru</h2><div class="simple-list">@forelse($latestNews as $item)<article><div><strong>{{ $item->title }}</strong><span>{{ $item->status }}</span></div><a href="{{ route('operator.news.edit',$item) }}">Edit</a></article>@empty<p>Belum ada berita.</p>@endforelse</div></section>
    <section class="surface-card"><h2>Agenda Mendatang</h2><div class="simple-list">@forelse($upcomingAgendas as $item)<article><div><strong>{{ $item->title }}</strong><span>{{ $item->start_at->translatedFormat('d M Y H:i') }}</span></div></article>@empty<p>Belum ada agenda mendatang.</p>@endforelse</div></section>
</div>
<section class="surface-card"><h2>Aktivitas Terbaru</h2><div class="activity-list">@forelse($activities as $activity)<article><span>{{ $activity->created_at->diffForHumans() }}</span><div><strong>{{ $activity->user?->name ?? 'Sistem' }}</strong><p>{{ $activity->description }}</p></div></article>@empty<p>Belum ada aktivitas.</p>@endforelse</div></section>
@endsection
