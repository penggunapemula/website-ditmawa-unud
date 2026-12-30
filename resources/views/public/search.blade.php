@extends('layouts.public')
@section('title', 'Pencarian')
@section('content')
<x-page-head title="Pencarian">
    <form class="hero-search glass" action="{{ route('public.search') }}" role="search" data-suggest="{{ route('public.search.suggest') }}"><x-icon name="search"/><label class="sr-only" for="q">Kata kunci</label><input id="q" name="q" value="{{ $term }}" minlength="2" maxlength="80" autocomplete="off" required autofocus><button class="btn btn-primary">Cari</button></form>
</x-page-head>
<div class="wrap section" data-directory>
    @if($term === '')<p class="muted">Ketik kata kunci untuk mulai mencari.</p>
    @elseif(mb_strlen($term) < 2)<x-empty title="Kata kunci terlalu pendek" text="Gunakan minimal dua huruf."/>
    @elseif(! $groups)<x-empty title="Tidak ada hasil untuk “{{ $term }}”" text="Coba kata yang lebih umum, misalnya beasiswa, PKM, atau organisasi."/>
    @else
        <p aria-live="polite">{{ collect($groups)->sum->count() }} hasil untuk “{{ $term }}”</p>
        <div class="chips"><button type="button" data-filter="" aria-pressed="true">Semua</button>@foreach($groups as $name => $rows)<button type="button" data-filter="{{ $name }}" aria-pressed="false">{{ $name }} ({{ $rows->count() }})</button>@endforeach</div>
        @foreach($groups as $name => $rows)
            <section data-group><h2>{{ $name }}</h2><ul class="results" data-term="{{ $term }}">@foreach($rows as $r)<li data-item data-category="{{ $name }}" data-text=""><a href="{{ $r['url'] }}" data-mark>{{ $r['title'] }}</a><p data-mark>{{ Str::limit($r['text'], 160) }}</p></li>@endforeach</ul></section>
        @endforeach
    @endif
</div>
@endsection
