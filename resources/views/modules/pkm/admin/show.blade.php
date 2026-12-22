@extends('layouts.app')
@section('title', 'Periksa Proposal PKM')
@section('breadcrumb')<x-breadcrumb :items="['Verifikasi PKM' => route('pkm.admin.index'), 'Detail' => null]" />@endsection
@section('content')
<x-page-header :title="$__env->yieldContent('title')" />
@php use App\Enums\PkmStatus; @endphp
<div class="space-y-4">
    <div><x-chat-start :user-id="$submission->team->leader_id" type="bantuan_admin" context-type="pkm_submission" :context-id="$submission->id" label="Chat dengan Ketua Tim" /></div>
    @include('modules.pkm.partials.detail')
    @can('verifyAsAdmin', $submission)<x-review-form :action="route('pkm.admin.verify', $submission)" title="Pemeriksaan Admin (Setuju = masuk seleksi internal)" />@endcan

    @if ($submission->status === PkmStatus::InternalSelection)
        <form method="POST" action="{{ route('pkm.admin.selection.internal', $submission) }}" class="card card-pad row">
            @csrf <span class="text-sm font-medium">Hasil seleksi internal:</span>
            <button name="passed" value="1" class="btn btn-success btn-sm">Lolos (catat ke SIMBELMAWA)</button>
            <button name="passed" value="0" class="btn btn-danger btn-sm">Tidak lolos</button>
        </form>
    @elseif ($submission->status === PkmStatus::WaitingExternal)
        <form method="POST" action="{{ route('pkm.admin.selection.external', $submission) }}" class="card card-pad row">
            @csrf <span class="text-sm font-medium">Hasil seleksi eksternal:</span>
            <button name="funded" value="1" class="btn btn-success btn-sm">Didanai</button>
            <button name="funded" value="0" class="btn btn-danger btn-sm">Tidak didanai</button>
        </form>
    @endif
</div>
@endsection
