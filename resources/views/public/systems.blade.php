@extends('layouts.public')
@section('title', 'Sistem Informasi')
@section('content')
<x-page-head title="Sistem Informasi" lead="Satu direktori untuk sistem kampus dan nasional. Semua tautan membuka situs lain."/>
@php($all = $groups->flatten(1))
@if($all->count() > 3)
<div class="pita" aria-label="Pintasan sistem">
    <div class="pita-track">
        @foreach([false, true] as $copy)
            <ul @if($copy) aria-hidden="true" @endif>@foreach($all as $l)<li><a href="{{ $l->url }}" target="{{ $l->target }}" rel="noopener" @if($copy) tabindex="-1" @endif>@if($l->logo)<img src="{{ Storage::url($l->logo) }}" alt="" width="32" height="32">@else<b aria-hidden="true">{{ Str::upper(Str::substr($l->name, 0, 2)) }}</b>@endif<span>{{ $l->name }}</span></a></li>@endforeach</ul>
        @endforeach
    </div>
</div>
@endif
<div class="wrap section directory" data-directory data-highlight data-favorites="sistem">
    <aside class="filters">
        <label for="sys-q">Cari sistem</label><input id="sys-q" type="search" data-filter-text placeholder="Contoh: beasiswa">
        <fieldset><legend>Kategori</legend><button type="button" data-filter="" aria-pressed="true">Semua</button>@foreach($groups->keys() as $k)<button type="button" data-filter="{{ $k }}" aria-pressed="false">{{ $k }}</button>@endforeach</fieldset>
    </aside>
    <div>
        @foreach($groups as $category => $links)
            <section data-group><h2>{{ $category }}</h2><ul class="dir-list">
                @foreach($links as $l)
                    <li data-item data-category="{{ $category }}" data-text="{{ Str::lower($l->name.' '.$l->description) }}">
                        <a href="{{ $l->url }}" target="{{ $l->target }}" rel="noopener">
                            @if($l->logo)<img src="{{ Storage::url($l->logo) }}" alt="" width="40" height="40" loading="lazy">@else<x-icon name="link"/>@endif
                            <span><strong data-mark>{{ $l->name }}</strong><small data-mark>{{ $l->description }}</small><small class="host">{{ parse_url($l->url, PHP_URL_HOST) }}</small></span><x-icon name="external"/>
                        </a>
                    </li>
                @endforeach
            </ul></section>
        @endforeach
        <x-empty title="Sistem tidak ditemukan" data-filter-empty hidden/>
    </div>
</div>
@endsection
