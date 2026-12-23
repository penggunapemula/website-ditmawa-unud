@extends('layouts.public')
@section('title','Galeri')
@section('content')
<section class="public-page-head"><span>Dokumentasi</span><h1>Galeri Kegiatan</h1></section>
<div class="gallery-grid" data-lightbox>@forelse($galleries as $gallery)<article>@if($gallery->cover_image)<img src="{{ asset('storage/'.$gallery->cover_image) }}" alt="{{ $gallery->title }}">@elseif($gallery->images->first())<img src="{{ asset('storage/'.$gallery->images->first()->image_path) }}" alt="{{ $gallery->title }}">@endif<h2>{{ $gallery->title }}</h2><span>{{ optional($gallery->event_date)->translatedFormat('d M Y') }}</span></article>@empty<p class="muted">Belum ada album yang dipublikasikan.</p>@endforelse</div>
<div class="public-pagination">{{ $galleries->links() }}</div>
<dialog class="lightbox" data-lightbox-dialog><img alt=""><p></p><form method="dialog"><button class="btn btn-primary">Tutup</button></form></dialog>
@endsection
