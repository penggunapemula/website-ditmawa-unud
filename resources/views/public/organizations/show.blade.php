@extends('layouts.public')
@section('title', $item->name)
@section('content')
<article class="article wrap-narrow">
    <nav class="crumbs" aria-label="Remah roti"><a href="{{ route('home') }}">Beranda</a><a href="{{ route('organizations.index') }}">Ormawa dan UKM</a></nav>
    @if($item->logo)<img class="org-logo" src="{{ Storage::url($item->logo) }}" alt="Logo {{ $item->name }}" width="96" height="96" style="view-transition-name:ormawa-{{ $item->id }}">@endif
    <h1>{{ $item->name }}</h1>
    <p class="muted">{{ $item->type }} · {{ $item->level }}{{ $item->faculty ? ' · '.$item->faculty : '' }}{{ $item->interest ? ' · '.$item->interest : '' }}</p>
    <x-badge :tone="$item->is_recruiting ? 'success' : 'muted'">{{ $item->is_recruiting ? 'Rekrutmen dibuka' : 'Rekrutmen belum dibuka' }}</x-badge>
    <p class="prose">{{ $item->description }}</p>
    @if($item->activities)<h2>Kegiatan</h2><ul>@foreach(array_filter(preg_split('/\R/', $item->activities)) as $l)<li>{{ $l }}</li>@endforeach</ul>@endif
    @if($item->contact)<p><b>Kontak resmi:</b> {{ $item->contact }}</p>@endif
    @if($item->social_url)<a class="btn btn-ghost" href="{{ $item->social_url }}" target="_blank" rel="noopener">Media sosial</a>@endif
</article>
@endsection
