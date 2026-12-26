@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<section class="greet"><x-orbit/><div><h2>Halo, {{ Str::before(auth()->user()->name, ' ') }}</h2><p>{{ now('Asia/Makassar')->translatedFormat('l, d F Y') }} (WITA)</p></div>
    <div class="actions"><a class="btn btn-amber" href="{{ route('operator.news.create') }}"><x-icon name="plus"/>Buat berita</a><a class="btn btn-glass" href="{{ route('home') }}">Lihat website</a></div></section>
<section class="panel todo"><h2>Perlu ditindaklanjuti</h2>
    @forelse($todo as [$label, $count, $url])<a href="{{ $url }}"><b>{{ $count }}</b><span>{{ $label }}</span><x-icon name="chevron-right"/></a>@empty<p class="muted">Tidak ada yang menunggu. Semua sudah ditangani.</p>@endforelse
</section>
<dl class="kpis">@foreach($figures as [$label, $value, $url])<a href="{{ $url }}" class="glass"><dt>{{ $label }}</dt><dd data-count="{{ $value }}">{{ $value }}</dd></a>@endforeach</dl>
<section class="panel"><div class="section-head"><h2>Tren kemahasiswaan</h2><span class="chips">@foreach([1, 6, 12] as $m)<a href="?bulan={{ $m }}" @if($months === $m) aria-current="true" @endif>{{ $m }} bulan</a>@endforeach</span></div>
    <div class="charts">@foreach($series as $name => $values)<x-chart :type="$months === 1 ? 'bar' : 'line'" :data="array_combine($labels, $values)" :title="$name"/>@endforeach</div>
</section>
<div class="split">
    <section class="panel"><h2>Agenda terdekat</h2>@forelse($agendas as $a)<p class="row"><strong>{{ $a->title }}</strong><span>{{ $a->start_at->translatedFormat('d M H.i') }}</span></p>@empty<p class="muted">Belum ada agenda.</p>@endforelse</section>
    <section class="panel"><h2>Berita terbaru</h2>@forelse($news as $n)<p class="row"><a href="{{ route('operator.news.edit', $n) }}">{{ $n->title }}</a><x-badge :tone="$n->status === 'published' ? 'success' : 'muted'">{{ $n->status === 'published' ? 'Terbit' : 'Draf' }}</x-badge></p>@empty<p class="muted">Belum ada berita.</p>@endforelse</section>
    <section class="panel"><h2>Aktivitas terbaru</h2>@forelse($activities as $log)<p class="row"><span>{{ $log->description }}</span><small>{{ $log->created_at->diffForHumans() }}</small></p>@empty<p class="muted">Belum ada aktivitas.</p>@endforelse</section>
    <section class="panel"><h2>Umpan balik halaman</h2>@forelse($feedback as $f)<p class="row"><span>{{ $f->path }}</span><span>{{ $f->yes }} dari {{ $f->total }} terbantu</span></p>@empty<p class="muted">Belum ada umpan balik.</p>@endforelse</section>
</div>
@endsection
