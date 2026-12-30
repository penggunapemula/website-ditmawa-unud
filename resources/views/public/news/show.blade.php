@extends('layouts.public')
@section('title', $news->seo_title ?: $news->title)
@section('description', (string) ($news->meta_description ?: $news->excerpt ?: Str::limit(strip_tags((string) $news->content), 150)))
@section('content')
<div class="read-progress" data-read-progress aria-hidden="true"></div>
<article class="article wrap-narrow" data-article>
    <nav class="crumbs" aria-label="Remah roti"><a href="{{ route('home') }}">Beranda</a><a href="{{ route('public.news.index') }}">Berita</a><span aria-current="page">{{ Str::limit($news->title, 40) }}</span></nav>
    <h1>{{ $news->title }}</h1>
    <p class="muted">{{ $news->published_at?->translatedFormat('l, d F Y') }} · {{ $news->author?->name ?? 'Operator Direktorat' }} · {{ max(1, (int) ceil(str_word_count(strip_tags($news->content)) / 200)) }} menit baca</p>
    <div class="actions">
        <x-share :url="route('public.news.show', $news)" :title="$news->title"/>
        <x-save :id="'berita-'.$news->id" :title="$news->title" :url="route('public.news.show', $news)" type="Berita"/>
        <button type="button" class="btn btn-ghost" data-print><x-icon name="print"/>Cetak</button>
    </div>
    @if($news->featured_image)<figure style="view-transition-name:news-{{ $news->id }}"><img src="{{ Storage::url($news->featured_image) }}" @if($set = \App\Support\Img::srcset($news->featured_image)) srcset="{{ $set }}" sizes="(min-width: 900px) 800px, 100vw" @endif alt="{{ $news->image_caption ?: $news->title }}" width="900" height="560"><figcaption>{{ $news->image_caption }}</figcaption></figure>@endif
    <div class="prose">{!! nl2br(e(strip_tags($news->content))) !!}</div>
    @if($embed = \App\Support\VideoEmbed::url($news->video_url))<div class="video"><iframe src="{{ $embed }}" title="Video: {{ $news->title }}" loading="lazy" allowfullscreen></iframe></div>@endif
</article>
@if($related->isNotEmpty())
<section class="wrap section"><h2>Berita terkait</h2><ul class="news-list three">@foreach($related as $item)<li>@include('public.news.row', ['item' => $item])</li>@endforeach</ul></section>
@endif
@endsection
