@extends('layouts.public')
@section('title','Layanan')
@section('content')
<section class="public-page-head"><span>Kemahasiswaan</span><h1>Layanan Direktorat</h1></section>
<div class="services-grid">@forelse($services as $service)<article><span class="quick-access-icon">{{ mb_substr($service->name,0,1) }}</span><h2>{{ $service->name }}</h2><p>{{ $service->short_description }}</p>@if($service->external_url)<a class="btn btn-primary btn-sm" href="{{ $service->external_url }}" target="_blank" rel="noopener">Akses Layanan</a>@endif</article>@empty<p class="muted">Belum ada layanan aktif.</p>@endforelse</div>
@endsection
