@extends('layouts.public')
@section('title', $item->name)
@section('description', Str::limit($item->description, 150))
@section('content')
<article class="article wrap-narrow">
    <nav class="crumbs" aria-label="Remah roti"><a href="{{ route('home') }}">Beranda</a><a href="{{ route('scholarships.index') }}">Beasiswa</a></nav>
    <x-badge :tone="['dibuka' => 'success', 'segera' => 'info', 'ditutup' => 'muted'][$item->state()]">{{ ucfirst($item->state()) }}</x-badge>
    <h1>{{ $item->name }}</h1>
    <p class="muted">{{ $item->provider }} · {{ $item->type }} · {{ $item->open_at->translatedFormat('d F Y') }} sampai {{ $item->close_at->translatedFormat('d F Y') }}</p>
    @if($item->state() === 'dibuka')<p class="countdown big" data-countdown="{{ $item->close_at->endOfDay()->toIso8601String() }}"></p>@endif
    <div class="actions">
        @if($item->official_url)<a class="btn btn-primary" href="{{ $item->official_url }}" target="_blank" rel="noopener">Daftar di situs resmi</a>@endif
        <x-save :id="'beasiswa-'.$item->id" :title="$item->name" :url="route('scholarships.show', $item->slug)" type="Beasiswa" :date="$item->close_at->toDateString()"/>
        <x-share :url="route('scholarships.show', $item->slug)" :title="$item->name"/>
    </div>
    <p class="prose">{{ $item->description }}</p>
    @if($item->coverage)<h2>Cakupan</h2><p class="prose">{{ $item->coverage }}</p>@endif
    @if($list = array_merge($item->lines('requirements'), $item->lines('documents')))<h2>Daftar periksa persyaratan dan dokumen</h2>@include('public.partials.checklist', ['key' => 'beasiswa-'.$item->id, 'items' => $list])@endif
</article>
@endsection
