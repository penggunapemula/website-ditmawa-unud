@extends('layouts.public')
@section('title', $item->title)
@section('content')
<div class="read-progress" data-read-progress aria-hidden="true"></div>
<article class="article wrap-narrow" data-article>
    <nav class="crumbs" aria-label="Remah roti"><a href="{{ route('home') }}">Beranda</a><a href="{{ route('stories.index') }}">Cerita Mahasiswa</a></nav>
    <h1>{{ $item->title }}</h1>
    @if($item->photo)<img src="{{ Storage::url($item->photo) }}" alt="{{ $item->title }}" width="900" height="600" style="view-transition-name:cerita-{{ $item->id }}">@endif
    <div class="prose">{!! nl2br(e($item->body)) !!}</div>
    @if($item->achievement?->published_at)<p><a href="{{ route('prestasi.public.show', $item->achievement) }}">Lihat data prestasinya</a></p>@endif
    <x-share :url="route('stories.show', $item->slug)" :title="$item->title"/>
</article>
@endsection
