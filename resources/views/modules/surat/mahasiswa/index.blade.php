@extends('layouts.app')
@section('title', 'Pengajuan Surat')
@section('page', 'surat-index')
@push('head') @vite(['resources/css/pages/dashboard.css', 'resources/css/pages/surat-index.css']) @endpush
@section('content')
<x-page-header title="Pengajuan Surat" desc="Ajukan surat dan pantau prosesnya dari Program Studi sampai Dekanat.">
    <a href="{{ route('surat.mahasiswa.create') }}" class="btn btn-primary"><x-icon name="plus" /> Ajukan surat baru</a>
</x-page-header>

<div class="summary-strip">
    <div class="stat"><div class="stat-top">Sedang diproses</div><div class="stat-value">{{ $counts['active'] }}</div></div>
    <div @class(['stat', 'is-alert' => $counts['revision'] > 0])><div class="stat-top">Perlu revisi</div><div class="stat-value">{{ $counts['revision'] }}</div></div>
    <div class="stat"><div class="stat-top">Selesai</div><div class="stat-value">{{ $counts['done'] }}</div></div>
</div>

<form method="GET" class="filters">
    <input class="input grow" type="search" name="q" value="{{ request('q') }}" placeholder="Cari nomor registrasi atau tujuan surat…">
    <select class="select" name="status" onchange="this.form.submit()">
        <option value="">Semua status</option>
        @foreach ($statuses as $st)<option value="{{ $st->value }}" @selected(request('status') === $st->value)>{{ $st->label() }}</option>@endforeach
    </select>
    <button class="btn btn-secondary"><x-icon name="search" /> Cari</button>
</form>

<div class="letter-cards">
    @forelse ($submissions as $s)
        <a href="{{ route('surat.mahasiswa.show', $s) }}" @class(['letter-card', 'is-revision' => $s->status->value === 'revision', 'is-done' => $s->status->value === 'completed'])>
            <span class="letter-icon"><x-icon :name="$s->status->value === 'completed' ? 'check-circle' : 'file-text'" /></span>
            <span>
                <h3>{{ $s->letterType->name }}</h3>
                <div class="meta">{{ $s->registration_number }} · diajukan {{ $s->submitted_at->locale('id')->translatedFormat('j M Y') }}</div>
                <div class="msg">{{ $s->statusMessage() }}</div>
            </span>
            <span class="letter-side"><x-status-badge :status="$s->status" /><span class="muted" style="font-size:.74rem">{{ $s->updated_at->diffForHumans() }}</span></span>
        </a>
    @empty
        <div class="card"><x-empty-state icon="mail" title="Belum ada pengajuan surat" text="Mulai dengan memilih jenis surat yang Anda butuhkan.">
            <a href="{{ route('surat.mahasiswa.create') }}" class="btn btn-primary btn-sm">Ajukan surat</a></x-empty-state></div>
    @endforelse
</div>
<x-pagination :paginator="$submissions" />
@endsection
