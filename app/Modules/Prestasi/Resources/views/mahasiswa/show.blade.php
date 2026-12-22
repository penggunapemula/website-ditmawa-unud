@extends('layouts.app')
@section('title', 'Detail Prestasi')
@section('breadcrumb')<x-breadcrumb :items="['Prestasi' => route('prestasi.mahasiswa.index'), 'Detail' => null]" />@endsection
@section('content')
<x-stage-track :status="$achievement->status" type="prestasi" />
@php $adminId = \App\Models\User::role(\App\Enums\UserRole::Admin)->where('is_active', true)->value('id'); @endphp
<div class="mb-4 flex flex-wrap gap-2">
    @can('update', $achievement)<a href="{{ route('prestasi.mahasiswa.edit', $achievement) }}" class="btn btn-secondary btn-sm">Ubah data</a>@endcan
    @can('submit', $achievement)
        <form method="POST" action="{{ route('prestasi.mahasiswa.submit', $achievement) }}">@csrf
            <button class="btn btn-success btn-sm">Kirim pengajuan</button></form>
    @endcan
    @if ($achievement->supervisor_id)
        <x-chat-start :user-id="$achievement->supervisor_id" type="bimbingan" context-type="achievement" :context-id="$achievement->id" label="Chat dengan Dosen" />
    @endif
    @if ($adminId)
        <x-chat-start :user-id="$adminId" type="bantuan_admin" context-type="achievement" :context-id="$achievement->id" label="Chat dengan Admin" />
    @endif
</div>
@include('prestasi::partials.detail')
@endsection
