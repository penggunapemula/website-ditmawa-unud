@extends('layouts.public')
@section('title', 'Program Kreativitas Mahasiswa')
@section('content')
<x-page-head title="Program Kreativitas Mahasiswa" :lead="$period ? $period->name.' dibuka sampai '.$period->close_at->translatedFormat('d F Y H.i').' WITA.' : 'Belum ada periode aktif. Siapkan tim dan gagasan sejak sekarang.'">
    @if($period)<p class="countdown big" data-countdown="{{ $period->close_at->toIso8601String() }}"></p>@endif
    <a class="btn btn-amber" href="https://simbelmawa.kemdiktisaintek.go.id/pkm/" target="_blank" rel="noopener">Buka SIMBelmawa</a>
    <a class="btn btn-glass" href="https://pkm.unud.ac.id" target="_blank" rel="noopener">Buka SIM PKM Unud</a>
</x-page-head>
<div class="wrap section">
    <h2>Skema</h2>
    @if($schemes->isEmpty())
        <dl class="programs">@foreach(config('programs.PKM.items') as $p)<div><dt>{{ $p['code'] }} · {{ $p['name'] }}</dt><dd>{{ $p['description'] }}</dd></div>@endforeach</dl>
    @else
        <dl class="programs">@foreach($schemes as $s)<div><dt>{{ $s->code }} · {{ $s->name }}</dt><dd>{{ $s->description }} <small>{{ $s->min_members }} sampai {{ $s->max_members }} anggota</small></dd></div>@endforeach</dl>
    @endif
    <h2>Syarat dan panduan</h2>
    <p>Ketentuan resmi mengikuti pedoman PKM tahun berjalan. <a href="{{ route('public.documents', ['q' => 'PKM']) }}">Unduh panduan</a></p>
    <h2>Data agregat</h2>
    @if($byScheme->isEmpty())<p class="muted">Belum ada proposal yang tercatat.</p>@else<x-chart :data="$byScheme" title="Proposal per skema"/><p>{{ $funded }} proposal berstatus lolos pendanaan. Sumber: database website, {{ now()->translatedFormat('d F Y') }}.</p>@endif
    @if($flow)<h2>Alur</h2><x-flowchart :flows="collect([$flow])"/>@endif
</div>
@endsection
