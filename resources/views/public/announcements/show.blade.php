@extends('layouts.public')
@section('title', $item->title)
@section('description', (string) ($item->excerpt ?: Str::limit(strip_tags((string) $item->body), 150)))
@section('content')
<div class="read-progress" data-read-progress aria-hidden="true"></div>
<article class="article wrap-narrow" data-article>
    <nav class="crumbs" aria-label="Remah roti"><a href="{{ route('home') }}">Beranda</a><a href="{{ route('public.announcements') }}">Pengumuman</a></nav>
    @if($item->priority === 'penting')<x-badge tone="amber">Penting</x-badge>@endif
    <h1>{{ $item->title }}</h1>
    <p class="muted">{{ $item->announcement_number }} {{ $item->published_at?->translatedFormat('d F Y') }}@if($item->expires_at) · berlaku sampai {{ $item->expires_at->translatedFormat('d F Y') }}@endif</p>
    <div class="actions"><x-share :url="route('public.announcements.show', $item)" :title="$item->title"/><x-save :id="'pengumuman-'.$item->id" :title="$item->title" :url="route('public.announcements.show', $item)" type="Pengumuman" :date="$item->expires_at?->toDateString()"/><button type="button" class="btn btn-ghost" data-print><x-icon name="print"/>Cetak</button></div>
    <div class="prose">{!! nl2br(e(strip_tags($item->body))) !!}</div>
    <div class="actions">
        @if($item->attachment)<a class="btn btn-primary" href="{{ Storage::url($item->attachment) }}" download><x-icon name="download"/>Unduh lampiran</a>@endif
        @if($item->external_url)<a class="btn btn-ghost" href="{{ $item->external_url }}" target="_blank" rel="noopener"><x-icon name="external"/>Buka tautan</a>@endif
    </div>
</article>
@endsection
