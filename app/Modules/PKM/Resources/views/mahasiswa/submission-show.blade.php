@extends('layouts.app')
@section('title', 'Proposal PKM')
@section('breadcrumb')<x-breadcrumb :items="['PKM' => route('pkm.mahasiswa.index'), 'Proposal' => null]" />@endsection
@section('content')
<x-stage-track :status="$submission->status" />
@php $adminId = \App\Models\User::role(\App\Enums\UserRole::Admin)->where('is_active', true)->value('id'); @endphp
<div class="mb-4 flex flex-wrap gap-2">
    <a href="{{ route('pkm.monitoring.show', $submission) }}" class="btn btn-secondary btn-sm">Pembinaan & Monev</a>
    @can('update', $submission)<a href="{{ route('pkm.mahasiswa.submission.edit', $submission) }}" class="btn btn-secondary btn-sm">Ubah / unggah dokumen</a>@endcan
    @can('submit', $submission)
        <form method="POST" action="{{ route('pkm.mahasiswa.submission.submit', $submission) }}">@csrf
            <button class="btn btn-success btn-sm">Kirim pengajuan PKM</button></form>
    @endcan
    @foreach ($submission->team->supervisorUsers as $lecturer)
        <x-chat-start :user-id="$lecturer->id" type="bimbingan" context-type="pkm_submission" :context-id="$submission->id" label="Chat Bimbingan: {{ $lecturer->name }}" />
    @endforeach
    @if ($adminId)
        <x-chat-start :user-id="$adminId" type="bantuan_admin" context-type="pkm_submission" :context-id="$submission->id" label="Chat dengan Admin" />
    @endif
</div>
@include('pkm::partials.detail')
@endsection
