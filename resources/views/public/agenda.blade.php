@extends('layouts.public')
@section('title','Agenda')
@section('content')
<section class="public-page-head"><span>Kegiatan</span><h1>Agenda Direktorat</h1></section>
<div class="agenda-grid page">@forelse($agendas as $item)<article><time><strong>{{ $item->start_at->format('d') }}</strong><span>{{ $item->start_at->translatedFormat('M Y') }}</span></time><div><h2>{{ $item->title }}</h2><p>{{ $item->location ?: 'Lokasi belum ditentukan' }}</p><p>{{ $item->start_at->format('H:i') }}{{ $item->end_at ? ' — '.$item->end_at->format('H:i') : '' }}</p>@if($item->registration_url)<a class="text-link" href="{{ $item->registration_url }}" target="_blank" rel="noopener">Pendaftaran →</a>@endif</div></article>@empty<p class="muted">Belum ada agenda yang dipublikasikan.</p>@endforelse</div>
<div class="public-pagination">{{ $agendas->links() }}</div>
@endsection
