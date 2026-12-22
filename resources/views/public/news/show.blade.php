@extends('layouts.public')
@section('title',$news->seo_title ?: $news->title)
@section('content')
<article class="news-detail">
    <header><span>{{ $news->category?->name ?? 'Informasi' }} · {{ optional($news->published_at)->translatedFormat('d M Y') }}</span><h1>{{ $news->title }}</h1><p>{{ $news->excerpt }}</p><button type="button" class="reading-save" data-reading-list-item="news-{{ $news->id }}" data-reading-list-title="{{ $news->title }}" data-reading-list-url="{{ route('public.news.show',$news) }}" aria-pressed="false">Simpan untuk nanti</button></header>
    @if($embed = \App\Support\VideoEmbed::url($news->video_url))<iframe src="{{ $embed }}" title="Video: {{ $news->title }}" style="width:100%;aspect-ratio:16/9;border:0;border-radius:16px" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allow="encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe>@endif
    @if($news->featured_image)<figure><img src="{{ asset('storage/'.$news->featured_image) }}" alt="{{ $news->image_caption ?: $news->title }}">@if($news->image_caption)<figcaption>{{ $news->image_caption }}</figcaption>@endif</figure>@endif
    <div class="news-body">{!! $news->content !!}</div>
</article>
@endsection
