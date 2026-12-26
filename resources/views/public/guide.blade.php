@extends('layouts.public')
@section('title', 'Panduan Mahasiswa Baru')
@section('content')
<x-page-head title="Panduan Mahasiswa Baru" lead="Hal yang perlu dilakukan, akun yang perlu aktif, dan sistem yang dipakai."/>
<div class="wrap-narrow section">
    @if($items->isEmpty())<x-empty title="Panduan belum tersedia"/>@else
    <div class="checklist steps" data-checklist="panduan">
        <p class="muted"><span data-check-count>0</span> dari {{ $items->count() }} selesai.</p>
        @foreach($items as $g)<article><label><input type="checkbox" value="{{ $g->id }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path pathLength="1" d="m5 12 5 5L19 7"/></svg><span><strong>{{ $g->title }}</strong></span></label><p>{{ $g->description }}</p>@if($g->url)<a href="{{ $g->url }}" target="_blank" rel="noopener">Buka {{ parse_url($g->url, PHP_URL_HOST) }}</a>@endif</article>@endforeach
    </div>
    @endif
</div>
@endsection
