@extends('layouts.app')
@section('title', $submission->registration_number)
@section('page', 'surat-detail')
@push('head') @vite(['resources/css/pages/surat-detail.css', 'resources/css/pages/dosen.css', 'resources/js/pages/surat-detail.js']) @endpush
@section('breadcrumb')<x-breadcrumb :items="['Pengajuan Surat' => route('surat.mahasiswa.index'), $submission->registration_number => null]" />@endsection
@section('content')
<x-page-header :title="$submission->letterType->name" :desc="'Diajukan '.$submission->submitted_at->locale('id')->translatedFormat('j F Y, H:i')">
    @can('update', $submission)<a href="{{ route('surat.mahasiswa.edit', $submission) }}" class="btn btn-gold"><x-icon name="pen" /> Perbaiki & kirim ulang</a>@endcan
    @can('downloadFinal', $submission)<a href="{{ route('surat.final', $submission) }}" class="btn btn-primary"><x-icon name="download" /> Unduh surat (PDF)</a>@endcan
    @can('cancel', $submission)<x-confirm-form :action="route('surat.mahasiswa.cancel', $submission)" message="Batalkan pengajuan ini? Tindakan tidak dapat diulang." label="Batalkan" class="btn btn-ghost btn-sm" />@endcan
</x-page-header>

<div class="detail-layout">
    <section class="card" id="status-panel" data-status-url="{{ route('surat.mahasiswa.status', $submission) }}" data-version="{{ $submission->updated_at->timestamp }}-{{ $submission->histories->count() }}">
        @include('modules.surat.partials.status-panel', ['progress' => $progress])
    </section>

    <div class="stack">
        @can('downloadFinal', $submission)
            <section class="card">
                <div class="card-head"><div class="card-title">Surat final</div><span class="badge badge-success">Siap diunduh</span></div>
                @include('modules.surat.partials.signatures')
                @include('modules.surat.partials.document-preview')
                <div style="padding:1rem 1.4rem" class="row">
                    <a class="btn btn-primary btn-sm" href="{{ route('surat.final', $submission) }}"><x-icon name="download" /> Unduh PDF</a>
                    @if ($token = $submission->signatures->where('revoked_at', null)->first()?->verificationToken?->token)
                        <a class="link" style="font-size:.82rem" href="{{ route('surat.verify', $token) }}" target="_blank" rel="noopener">Buka halaman verifikasi</a>
                    @endif
                </div>
            </section>
        @endcan
        <section class="card"><div class="card-head"><div class="card-title">Rincian pengajuan</div></div>@include('modules.surat.partials.summary')</section>
        <section class="card"><div class="card-head"><div class="card-title">Dokumen yang Anda unggah</div></div>@include('modules.surat.partials.documents')</section>
        <section class="card"><div class="card-head"><div class="card-title">Riwayat proses</div></div>@include('modules.surat.partials.approval-history')</section>
    </div>
</div>
@endsection
