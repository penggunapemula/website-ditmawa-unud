@extends('layouts.public')
@section('title','Layanan')
@section('content')
<section class="k-head"><h1>Layanan Direktorat</h1><p>Temukan program kemahasiswaan, saring menurut kategori, lalu unduh daftarnya.</p></section>
@include('public.partials.flowchart')
<section id="program" class="k-section" data-programs data-export="{{ url('/layanan/ekspor') }}">
    <div class="prog-bar">
        <div class="prog-tabs" role="group" aria-label="Kategori">
            <button type="button" data-cat="" aria-pressed="true">Semua</button>
            @foreach($programs as $key => $group)<button type="button" data-cat="{{ $key }}" aria-pressed="false">{{ $key }} <small>{{ count($group['items']) }}</small></button>@endforeach
        </div>
        <input class="input" type="search" placeholder="Cari program" aria-label="Cari program" data-prog-search>
        <a class="btn btn-secondary" data-prog-export="csv" href="{{ route('public.programs.export', 'csv') }}">Unduh CSV</a>
        <a class="btn btn-primary" data-prog-export="pdf" href="{{ route('public.programs.export', 'pdf') }}">Unduh PDF</a>
    </div>
    <p data-prog-count aria-live="polite"></p>
    <ul class="prog-list">
        @foreach($programs as $key => $group)
            @foreach($group['items'] as $item)
                <li data-cat="{{ $key }}"><b class="c-{{ $key }}">{{ $item['code'] }}</b><div><h3>{{ $item['name'] }}</h3><p>{{ $item['description'] }}</p></div><span>{{ $item['participant'] }}</span></li>
            @endforeach
        @endforeach
    </ul>
</section>
@if($schedule->isNotEmpty())
<h2 class="k-title">Jadwal pendaftaran</h2>
<div class="schedule">@foreach($schedule as $c)<article><span @class(['pill', 'open' => $c->isOpen()])>{{ $c->isOpen() ? 'Dibuka' : 'Segera' }}</span><h3>{{ $c->name }} {{ $c->year }}</h3><p>{{ $c->open_at->translatedFormat('d M') }} sampai {{ $c->close_at->translatedFormat('d M Y') }}</p>@if($c->isOpen())<strong data-deadline="{{ $c->close_at->copy()->endOfDay()->toIso8601String() }}"></strong>@endif</article>@endforeach</div>
@endif
<h2 class="k-title">Layanan lainnya</h2>
<div class="services-grid">@forelse($services as $service)<article><span class="quick-access-icon">{{ mb_substr($service->name,0,1) }}</span><h2>{{ $service->name }}</h2><p>{{ $service->short_description }}</p>@if($service->external_url)<a class="btn btn-primary btn-sm" href="{{ $service->external_url }}" target="_blank" rel="noopener">Akses Layanan</a>@endif</article>@empty<p class="muted">Belum ada layanan aktif.</p>@endforelse</div>
@endsection
