@extends('layouts.app')
@section('title', 'Rekap program')
@section('content')
<x-page-header title="Rekap program" description="Pendaftaran, anggaran, dan rekognisi per kompetisi." />
@php($most = max(1, $competitions->max(fn ($c) => $c->registrations->count())))
@forelse ($competitions as $c)
    @php($items = $c->registrations->flatMap->budgetItems)
    <section class="card card-pad mt-5">
        <h2 class="card-title">{{ $c->name }} {{ $c->year }}</h2>
        <progress max="{{ $most }}" value="{{ $c->registrations->count() }}" style="width:100%" aria-label="Jumlah pendaftaran"></progress>
        <p>{{ $c->registrations->count() }} pendaftaran. Anggaran Rp{{ number_format($items->sum('planned'), 0, ',', '.') }}, terpakai Rp{{ number_format($items->flatMap->expenses->sum('amount'), 0, ',', '.') }}.</p>
        @foreach ($c->registrations as $r)
            <p><a class="link" href="{{ route('competitions.details', $r) }}">{{ $r->title }}</a>@if ($r->recognition), rekognisi: {{ $r->recognition->status }}@endif</p>
        @endforeach
    </section>
@empty
    <p class="muted">Belum ada kompetisi.</p>
@endforelse
@endsection
