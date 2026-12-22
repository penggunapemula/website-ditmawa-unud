@extends('layouts.public')
@section('title','Berita')
@section('content')
<section class="public-page-head"><span>Informasi</span><h1>Berita Direktorat</h1></section>
<form class="public-filter" method="get"><input type="search" name="q" value="{{ request('q') }}" placeholder="Cari berita"><select name="kategori"><option value="">Semua kategori</option>@foreach($categories as $category)<option value="{{ $category->slug }}" @selected(request('kategori') === $category->slug)>{{ $category->name }}</option>@endforeach</select><button class="btn btn-primary">Cari</button></form>
<div class="news-list">@forelse($news as $item)<article>@if($item->thumbnail)<img src="{{ asset('storage/'.$item->thumbnail) }}" alt="">@endif<div><span>{{ $item->category?->name ?? 'Informasi' }} · {{ optional($item->published_at)->translatedFormat('d M Y') }}</span><h2><a href="{{ route('public.news.show',$item) }}">{{ $item->title }}</a></h2><p>{{ $item->excerpt }}</p></div></article>@empty<p class="muted">Belum ada berita yang dipublikasikan.</p>@endforelse</div>
<div class="public-pagination">{{ $news->links() }}</div>
@endsection
