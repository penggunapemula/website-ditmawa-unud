@extends('layouts.app')
@section('title', 'Percakapan Baru')
@section('page', 'chat')
@push('head') @vite(['resources/css/pages/chat.css', 'resources/css/pages/surat-create.css']) @endpush
@section('breadcrumb')<x-breadcrumb :items="['Chat' => route('chat.index'), 'Baru' => null]" />@endsection
@section('content')
@php($isStudent = auth()->user()->isMahasiswa())
<x-page-header :title="$isStudent ? 'Mulai Bimbingan dengan Dosen' : 'Percakapan Baru'" :desc="$isStudent ? 'Bimbingan hanya dapat dilakukan dengan dosen pembimbing Anda (PKM atau prestasi).' : 'Pilih penerima percakapan.'" />
@if ($contacts->isEmpty())
    <div class="card"><x-empty-state icon="users" :title="$isStudent ? 'Belum ada dosen pembimbing' : 'Tidak ada penerima'" :text="$isStudent ? 'Pilih dosen pembimbing terlebih dahulu melalui pembuatan tim PKM atau pengajuan prestasi, lalu bimbingan dapat dimulai.' : 'Belum ada pengguna yang dapat dihubungi.'">
        @if ($isStudent)<a href="{{ route('pkm.mahasiswa.team.create') }}" class="btn btn-primary btn-sm">Buat tim PKM</a>@endif</x-empty-state></div>
@else
<form method="POST" action="{{ route('chat.store') }}" class="card card-pad" style="max-width:40rem">
    @csrf
    @if ($isStudent)
        <input type="hidden" name="type" value="bimbingan">
        <x-select label="Dosen pembimbing" name="participant_ids" :options="$contacts->mapWithKeys(fn ($u) => [$u->id => $u->name])->all()" required />
    @else
        <x-select label="Jenis percakapan" name="type" :options="collect($types)->mapWithKeys(fn ($t) => [$t->value => $t->label()])->all()" />
        <x-select label="Penerima (pilih lebih dari satu untuk grup)" name="participant_ids" multiple :options="$contacts->mapWithKeys(fn ($u) => [$u->id => $u->name.' ('.$u->role->label().')'])->all()" />
        <x-field label="Judul grup (wajib bila lebih dari satu penerima)" name="title" />
    @endif
    <x-field label="Pesan pertama (opsional)" name="body" type="textarea" />
    <button class="btn btn-primary"><x-icon name="send" /> Mulai percakapan</button>
</form>
@endif
@endsection
