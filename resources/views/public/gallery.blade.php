@extends('layouts.public')
@section('title', 'Galeri')
@section('content')
<x-page-head title="Galeri" lead="Dokumentasi kegiatan kemahasiswaan.">
    <form class="toolbar glass" action="{{ route('public.gallery') }}" data-autosubmit data-ajax-filter="#galeri-hasil"><label class="sr-only" for="tahun">Tahun</label><select id="tahun" name="tahun"><option value="">Semua tahun</option>@foreach($years as $y)<option @selected((int) request('tahun') === $y)>{{ $y }}</option>@endforeach</select><button class="btn btn-primary">Terapkan</button></form>
</x-page-head>
<div class="wrap section" id="galeri-hasil">
    @if($galleries->isEmpty())<x-empty title="Belum ada album"/>@endif
    @foreach($galleries as $g)
        @php($cover = $g->cover_image ?: $g->images->first()?->image_path)
        <section class="album">
            <header>@if($cover)<img src="{{ Storage::url($cover) }}" alt="" width="160" height="110" loading="lazy">@endif<div><h2>{{ $g->title }}</h2><p class="muted">{{ $g->event_date?->translatedFormat('d F Y') }} · {{ $g->images->count() }} foto</p><p>{{ $g->description }}</p></div></header>
            @if($g->images->isEmpty())<x-empty title="Album ini belum berisi foto"/>@endif
            <div class="photos">@foreach($g->images as $p)<a href="{{ Storage::url($p->image_path) }}" data-lightbox="g{{ $g->id }}" data-caption="{{ $p->caption ?: $g->title }}"><img src="{{ Storage::url($p->image_path) }}" @if($set = \App\Support\Img::srcset($p->image_path)) srcset="{{ $set }}" sizes="(min-width: 900px) 220px, 45vw" @endif alt="{{ $p->caption ?: $g->title }}" loading="lazy" width="300" height="220"></a>@endforeach</div>
        </section>
    @endforeach
    {{ $galleries->links('pagination') }}
</div>
@endsection
