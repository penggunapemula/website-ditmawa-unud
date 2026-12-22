@extends('layouts.public')
@section('title', $announcement->title)
@section('meta_description', $announcement->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($announcement->body), 160))
@section('content')
<article class="news-detail">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Beranda</a><span>/</span><a href="{{ route('public.announcements') }}">Pengumuman</a><span>/</span><span>{{ $announcement->title }}</span></nav>
    <header>
        <span>{{ $announcement->category }} · {{ optional($announcement->published_at)->translatedFormat('d M Y') }}</span>
        @if($announcement->announcement_number)<p>Nomor: {{ $announcement->announcement_number }}</p>@endif
        <h1>{{ $announcement->title }}</h1>
        @if($announcement->excerpt)<p>{{ $announcement->excerpt }}</p>@endif
    </header>
    <div class="news-body">{!! nl2br(e($announcement->body)) !!}</div>
    @if($announcement->attachment)
        <div class="document-grid"><article><div><span>Lampiran</span><h2>Unduh lampiran pengumuman</h2></div><a class="btn btn-primary btn-sm" href="{{ asset('storage/'.$announcement->attachment) }}" target="_blank" rel="noopener">Unduh</a></article></div>
    @endif
    @if($announcement->external_url)<p><a class="text-link" href="{{ $announcement->external_url }}" target="_blank" rel="noopener">Buka tautan tambahan →</a></p>@endif
</article>
@endsection
