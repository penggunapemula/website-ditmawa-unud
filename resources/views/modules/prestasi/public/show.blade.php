@extends('layouts.public')
@section('title', $achievement->title)
@section('content')
<a href="{{ route('prestasi.public.index') }}" class="link" style="font-size:.85rem">← Kembali</a>
<div class="mt-3 rounded-lg border bg-white p-6">
    <h1 class="page-title">{{ $achievement->title }}</h1>
    <p class="mt-1 text-sm text-slate-600">{{ $achievement->student->name }}@if ($achievement->memberUsers->isNotEmpty()), {{ $achievement->memberUsers->pluck('name')->join(', ') }}@endif</p>
    <dl class="mt-4 grid gap-2 text-sm md:grid-cols-2">
        <div><dt class="text-slate-500">Penyelenggara</dt><dd>{{ $achievement->organizer }}</dd></div>
        <div><dt class="text-slate-500">Tanggal</dt><dd>{{ $achievement->event_date->translatedFormat('d F Y') }}</dd></div>
        <div><dt class="text-slate-500">Tingkat</dt><dd>{{ $achievement->level->name }}</dd></div>
        <div><dt class="text-slate-500">Capaian</dt><dd>{{ $achievement->rank ?? '-' }}</dd></div>
    </dl>
    <p class="mt-4 whitespace-pre-line text-sm">{{ $achievement->description }}</p>
</div>
@endsection
