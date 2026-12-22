@extends('layouts.app')
@section('title', $submission->registration_number)
@section('page', 'surat-detail')
@push('head') @vite(['resources/css/pages/surat-detail.css', 'resources/css/pages/dosen.css']) @endpush
@section('breadcrumb')<x-breadcrumb :items="['Semua Pengajuan' => route('surat.admin.index'), $submission->registration_number => null]" />@endsection
@section('content')
<x-page-header :title="$submission->letterType->name" :desc="$submission->registration_number.' · '.$submission->student->name"><x-status-badge :status="$submission->status" /></x-page-header>
<div class="detail-layout">
    <div class="stack">
        <section class="card"><div class="card-head"><div class="card-title">Rincian</div></div>@include('modules.surat.partials.summary', ['showStudent' => true])</section>
        <section class="card"><div class="card-head"><div class="card-title">Dokumen</div></div>@include('modules.surat.partials.documents')</section>
        @if ($submission->signatures->isNotEmpty())<section class="card"><div class="card-head"><div class="card-title">Persetujuan elektronik</div></div>@include('modules.surat.partials.signatures')</section>@endif
    </div>
    <div class="stack">
        <section class="card"><div class="card-head"><div class="card-title">Perjalanan surat</div></div>@include('modules.surat.partials.timeline')</section>
        <section class="card"><div class="card-head"><div class="card-title">Riwayat proses</div></div>@include('modules.surat.partials.approval-history')</section>
        @can('downloadFinal', $submission)<a class="btn btn-primary" href="{{ route('surat.final', $submission) }}"><x-icon name="download" /> Unduh PDF final</a>@endcan
    </div>
</div>
@endsection
