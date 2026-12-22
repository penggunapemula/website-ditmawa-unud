@extends('layouts.app')
@section('title', 'Detail Tim PKM')
@section('breadcrumb')<x-breadcrumb :items="['PKM' => route('pkm.mahasiswa.index'), $team->name => null]" />@endsection
@section('content')
<x-page-header :title="$__env->yieldContent('title')" />
<div class="card card-pad" style="font-size:.875rem">
    <h2 class="mb-2 text-lg font-semibold">{{ $team->name }}</h2>
    <p>Skema: {{ $team->scheme->code }} — {{ $team->scheme->name }} · Periode: {{ $team->period->name }}</p>
    <p>Ketua: {{ $team->leader->name }}</p>
    <p>Anggota: {{ $team->memberUsers->pluck('name')->join(', ') }}</p>
    <p>Dosen pembimbing: {{ $team->supervisorUsers->pluck('name')->join(', ') }}</p>
    <div class="mt-4 flex flex-wrap gap-2">
        @if ($team->submission)
            <a class="btn btn-primary btn-sm" href="{{ route('pkm.mahasiswa.submission.show', $team->submission) }}">Buka proposal</a>
        @else
            @can('manage', $team)<a class="btn btn-primary btn-sm" href="{{ route('pkm.mahasiswa.submission.create', $team) }}">Susun proposal</a>@endcan
        @endif
    </div>
</div>
@endsection
