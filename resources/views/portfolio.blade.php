@extends('layouts.app')
@section('title', 'Portofolio')
@section('content')
<section class="unud-hero"><h1>{{ $me->name }}</h1><p>{{ $achievements->count() }} prestasi terverifikasi dan {{ $registrations->count() }} keikutsertaan kompetisi.</p></section>
<div class="comp-grid">
@foreach ($achievements as $a)<article class="card comp"><span class="badge badge-gold">{{ $a->rank }}</span><h2>{{ $a->title }}</h2><p class="muted">{{ $a->organizer }}</p></article>@endforeach
@foreach ($registrations as $x)<article class="card comp"><span class="badge badge-info">{{ $x::LABEL[$x->status] }}</span><h2>{{ $x->title }}</h2><p class="muted">{{ $x->competition->name }} {{ $x->competition->year }}</p></article>@endforeach
</div>
@if ($achievements->isEmpty() && $registrations->isEmpty())<p class="card card-pad">Portofolio terisi setelah Anda mendaftar kompetisi atau prestasi Anda disetujui.</p>@endif
@endsection
