@extends('layouts.app')
@section('title', $submission->registration_number)
@section('page', 'surat-detail')
@push('head') @vite(['resources/css/pages/surat-detail.css', 'resources/css/pages/dosen.css']) @endpush
@section('breadcrumb')<x-breadcrumb :items="['Persetujuan Surat' => route('surat.dosen.index'), $submission->registration_number => null]" />@endsection
@section('content')
<x-page-header :title="$submission->letterType->name" :desc="$submission->registration_number.' · '.$submission->student->name">
    <x-status-badge :status="$submission->status" />
    @if ($canSign)<a href="{{ route('surat.dosen.sign', $submission) }}" class="btn btn-gold"><x-icon name="pen" /> Tinjau & tanda tangani</a>@endif
</x-page-header>
<div class="detail-layout">
    <div class="stack">
        <section class="card"><div class="card-head"><div class="card-title">Informasi mahasiswa & surat</div></div>@include('modules.surat.partials.summary', ['showStudent' => true])</section>
        @if ($staffNotes->isNotEmpty())
            <section class="card"><div class="card-head"><div class="card-title">Catatan petugas</div></div>
                <ul class="history">@foreach ($staffNotes as $n)<li><div class="h-title">{{ $n->step_actor->label() }}</div><div class="h-meta">{{ $n->actor->name }} · {{ $n->acted_at->diffForHumans() }}</div><div class="h-note">{{ $n->note }}</div></li>@endforeach</ul></section>
        @endif
        <section class="card"><div class="card-head"><div class="card-title">Dokumen pendukung</div></div>@include('modules.surat.partials.documents')</section>
    </div>
    <div class="stack">
        <section class="card"><div class="card-head"><div class="card-title">Perjalanan surat</div></div>@include('modules.surat.partials.timeline')</section>
        <section class="card"><div class="card-head"><div class="card-title">Riwayat verifikasi</div></div>
            @php($submission->loadMissing('histories.changedBy'))
            @include('modules.surat.partials.approval-history')</section>
    </div>
</div>
@endsection
