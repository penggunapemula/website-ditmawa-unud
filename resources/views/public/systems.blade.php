@extends('layouts.public')
@section('title','Sistem Informasi')
@section('content')
<section class="public-page-head"><span>Portal</span><h1>Sistem Informasi Universitas Udayana</h1></section>
<div class="quick-access-grid page">@forelse($links as $link)<a class="quick-access-card" href="{{ $link->url }}" target="{{ $link->target }}" rel="noopener"><span class="quick-access-icon">{{ mb_substr($link->name,0,1) }}</span><div><h3>{{ $link->name }}</h3><p>{{ $link->description }}</p></div><span>→</span></a>@empty<p class="muted">Belum ada tautan sistem yang dipublikasikan.</p>@endforelse</div>
@include('public.partials.portals')
@endsection
