@extends('layouts.public')
@section('title','Pencarian')
@section('content')
<section class="public-page-head"><span>Pencarian Publik</span><h1>Cari Informasi</h1></section>
<form class="public-filter" method="get"><input type="search" name="q" value="{{ $term }}" placeholder="Masukkan kata kunci" required><button class="btn btn-primary">Cari</button></form>
@if($term !== '')
<div class="search-results">
@foreach($news as $item)<article><span>Berita</span><h2><a href="{{ route('public.news.show',$item) }}">{{ $item->title }}</a></h2></article>@endforeach
@foreach($announcements as $item)<article><span>Pengumuman</span><h2>{{ $item->title }}</h2></article>@endforeach
@foreach($services as $item)<article><span>Layanan</span><h2><a href="{{ route('public.services') }}">{{ $item->name }}</a></h2></article>@endforeach
</div>
@endif
@endsection
