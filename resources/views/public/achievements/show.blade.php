@extends('layouts.public')
@section('title', $item->title)
@section('content')
<article class="article wrap-narrow">
    <nav class="crumbs" aria-label="Remah roti"><a href="{{ route('home') }}">Beranda</a><a href="{{ route('prestasi.public.index') }}">Prestasi</a></nav>
    <h1>{{ $item->title }}</h1>
    @if($item->photo)<figure style="view-transition-name:prestasi-{{ $item->id }}"><a href="{{ Storage::url($item->photo) }}" data-lightbox="p" data-caption="{{ $item->title }}"><img src="{{ Storage::url($item->photo) }}" @if($set = \App\Support\Img::srcset($item->photo)) srcset="{{ $set }}" sizes="(min-width: 900px) 800px, 100vw" @endif alt="Dokumentasi {{ $item->title }}" width="900" height="600"></a></figure>@endif
    {{-- Foto prestasi lain ikut dalam penampil, jadi bisa digeser tanpa kembali ke daftar. --}}
    @if($item->photo)@foreach($others as $other)<a hidden href="{{ Storage::url($other->photo) }}" data-lightbox="p" data-caption="{{ $other->title }}"></a>@endforeach @endif
    <dl class="facts">
        @foreach(['Mahasiswa atau tim' => $item->participant_name, 'Fakultas' => $item->faculty, 'Kategori' => $item->category?->name, 'Tingkat' => $item->level?->name, 'Peringkat' => $item->rank, 'Penyelenggara' => $item->organizer, 'Tanggal' => $item->event_date->translatedFormat('d F Y')] as $k => $v)
            @if($v)<div><dt>{{ $k }}</dt><dd>{{ $v }}</dd></div>@endif
        @endforeach
    </dl>
    <p class="prose">{{ $item->description }}</p>
    @if($story)<p><a class="btn btn-primary" href="{{ route('stories.show', $story->slug) }}">Baca cerita di balik prestasi ini</a></p>@endif
    <x-share :url="route('prestasi.public.show', $item)" :title="$item->title"/>
</article>
@endsection
