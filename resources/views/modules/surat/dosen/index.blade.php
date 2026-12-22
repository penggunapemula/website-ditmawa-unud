@extends('layouts.app')
@section('title', 'Persetujuan Surat')
@section('page', 'surat-dosen')
@push('head') @vite(['resources/css/pages/dashboard.css', 'resources/css/pages/surat-index.css', 'resources/css/pages/dosen.css']) @endpush
@section('content')
<x-page-header title="Persetujuan & Tanda Tangan Surat" desc="Surat yang menunggu persetujuan Anda berdasarkan penugasan penandatangan." />
@if ($assignments->isEmpty())
    <div class="alert alert-warning"><x-icon name="info" /><div>Anda belum memiliki penugasan penandatangan yang aktif. Penugasan ditetapkan oleh Admin; hubungi Admin bila seharusnya Anda berwenang.</div></div>
@else
    <div class="assign-chips" style="margin-bottom:1.2rem">@foreach ($assignments as $a)<span class="chip"><x-icon name="badge-check" /> {{ $a->position_title }}@if ($a->letterType) · {{ $a->letterType->name }}@endif</span>@endforeach</div>
@endif

<nav class="tabs">@foreach ($tabs as $key => $label)<a href="{{ route('surat.dosen.index', ['tab' => $key]) }}" @class(['tab', 'is-active' => $filters['tab'] === $key])>{{ $label }} <span class="tab-count">{{ $counts[$key] }}</span></a>@endforeach</nav>
<form method="GET" class="filters"><input type="hidden" name="tab" value="{{ $filters['tab'] }}"><input class="input grow" type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari nama, NIM, atau nomor registrasi…"><button class="btn btn-secondary"><x-icon name="search" /> Cari</button></form>

<div class="letter-cards">
    @forelse ($submissions as $s)
        <a href="{{ route('surat.dosen.show', $s) }}" class="letter-card">
            <span class="letter-icon"><x-icon name="pen" /></span>
            <span><h3>{{ $s->letterType->name }}</h3><div class="meta">{{ $s->student->name }} · {{ $s->student->studentProfile?->nim }} · {{ $s->studyProgram->name }}</div><div class="msg">{{ $s->statusMessage() }}</div></span>
            <span class="letter-side"><x-status-badge :status="$s->status" /><span class="muted" style="font-size:.74rem">{{ $s->updated_at->diffForHumans() }}</span></span>
        </a>
    @empty
        <div class="card"><x-empty-state icon="check-circle" title="Tidak ada surat" text="Tidak ada surat pada tab ini." /></div>
    @endforelse
</div>
<x-pagination :paginator="$submissions" />
@endsection
