@extends('layouts.public')
@section('title', 'Berita')
@section('content')
<x-page-head title="Berita" lead="Kabar kegiatan dan capaian kemahasiswaan Universitas Udayana.">
    <form class="toolbar glass" role="search">
        <label class="sr-only" for="q">Cari berita</label><input id="q" name="q" value="{{ request('q') }}" placeholder="Cari judul berita">
        <label class="sr-only" for="kategori">Kategori</label>
        <select id="kategori" name="kategori"><option value="">Semua kategori</option>@foreach($categories as $c)<option value="{{ $c->slug }}" @selected(request('kategori') === $c->slug)>{{ $c->name }}</option>@endforeach</select>
        <button class="btn btn-primary">Cari</button>
    </form>
</x-page-head>
<div class="wrap section">
    @if($news->isEmpty())
        <x-empty title="Berita tidak ditemukan" text="Ubah kata kunci atau pilih semua kategori."><a class="btn btn-ghost" href="{{ route('public.news.index') }}">Hapus filter</a></x-empty>
    @else
        <div class="editorial-grid">
            @include('public.news.lead', ['item' => $news->first(), 'level' => 'h2', 'eager' => true])
            <ul class="news-list">@foreach($news->slice(1) as $item)<li>@include('public.news.row', ['item' => $item])</li>@endforeach</ul>
        </div>
        {{ $news->links('pagination') }}
    @endif
</div>
@endsection
