@extends('layouts.app')
@section('title', $area === 'prodi' ? 'Dashboard Program Studi' : 'Dashboard Dekanat')
@section('page', 'dashboard-staff')
@push('head') @vite(['resources/css/pages/dashboard.css', "resources/css/pages/{$area}.css"]) @endpush
@section('content')
@php($listRoute = "surat.{$area}.index")
@if ($area === 'prodi')
    <section class="inbox-hero">
        <div><h1>Surat masuk — {{ $scopeName }}</h1><p>Periksa kelengkapan berkas, beri catatan, dan teruskan ke tahap berikutnya.</p></div>
        <div class="queue-count"><b>{{ $counts['tindakan'] }}</b><span>menunggu pemeriksaan Anda</span></div>
    </section>
    <div class="stat-row">
        <a class="stat" href="{{ route($listRoute, ['tab' => 'tindakan']) }}"><div class="stat-top">Perlu tindakan <x-icon name="inbox" /></div><div class="stat-value">{{ $counts['tindakan'] }}</div></a>
        <a class="stat" href="{{ route($listRoute, ['tab' => 'revisi']) }}"><div class="stat-top">Menunggu revisi <x-icon name="refresh" /></div><div class="stat-value">{{ $counts['revisi'] }}</div></a>
        <a class="stat" href="{{ route($listRoute, ['tab' => 'proses']) }}"><div class="stat-top">Di tahap lain <x-icon name="pen" /></div><div class="stat-value">{{ $counts['proses'] }}</div><div class="stat-note">tanda tangan / Dekanat</div></a>
        <a class="stat" href="{{ route($listRoute, ['tab' => 'selesai']) }}"><div class="stat-top">Selesai <x-icon name="check-circle" /></div><div class="stat-value">{{ $counts['selesai'] }}</div><div class="stat-note">{{ $doneThisMonth }} bulan ini</div></a>
    </div>
@else
    <x-page-header :title="'Dekanat — '.$scopeName" desc="Surat dari seluruh program studi dalam fakultas Anda." />
    <div class="pipeline">
        <a class="pipe {{ $counts['tindakan'] ? 'is-hot' : '' }}" href="{{ route($listRoute, ['tab' => 'tindakan']) }}"><div class="pipe-label">Perlu diproses</div><div class="pipe-num">{{ $counts['tindakan'] }}</div></a>
        <a class="pipe" href="{{ route($listRoute, ['tab' => 'proses']) }}"><div class="pipe-label">Menunggu pejabat / Prodi</div><div class="pipe-num">{{ $counts['proses'] }}</div></a>
        <a class="pipe" href="{{ route($listRoute, ['tab' => 'revisi']) }}"><div class="pipe-label">Menunggu revisi</div><div class="pipe-num">{{ $counts['revisi'] }}</div></a>
        <a class="pipe" href="{{ route($listRoute, ['tab' => 'selesai']) }}"><div class="pipe-label">Selesai</div><div class="pipe-num">{{ $counts['selesai'] }}</div></a>
    </div>
@endif

<div class="dash-grid">
    <div class="dash-col">
        <section class="card">
            <div class="card-head"><div><div class="card-title">Antrean pekerjaan</div><div class="card-sub">Terlama lebih dulu</div></div><a href="{{ route($listRoute) }}" class="btn btn-secondary btn-sm">Buka semua</a></div>
            @forelse ($queue as $s)
                <a class="inbox-item" href="{{ route("surat.{$area}.show", $s) }}">
                    <span class="avatar">{{ $s->student->initials() }}</span>
                    <span><span class="t">{{ $s->letterType->name }}</span><br><span class="s">{{ $s->student->name }} · {{ $s->student->studentProfile?->nim }} @if ($area === 'dekanat')· <span class="prodi-tag">{{ $s->studyProgram->code }}</span>@endif</span></span>
                    <span @class(['age', 'is-old' => $s->updated_at->diffInDays() >= 3])>{{ $s->updated_at->diffForHumans(short: true) }}</span>
                </a>
            @empty
                <x-empty-state icon="check-circle" title="Antrean kosong" text="Tidak ada surat yang menunggu tindakan Anda saat ini." />
            @endforelse
        </section>
    </div>
    <div class="dash-col">
        <section class="card">
            <div class="card-head"><div class="card-title">Jenis surat terbanyak</div></div>
            <ul class="mini-list">@forelse ($byType as $row)<li><span>{{ $row->letterType->name }}</span><span class="num">{{ $row->total }}</span></li>@empty<li class="muted">Belum ada data.</li>@endforelse</ul>
        </section>
        <section class="card">
            <div class="card-head"><div class="card-title">Aktivitas terbaru</div></div>
            @forelse ($recent as $s)
                <a class="track" href="{{ route("surat.{$area}.show", $s) }}"><div class="track-top"><div><div class="track-title" style="font-size:.85rem">{{ $s->student->name }}</div><div class="track-sub">{{ $s->letterType->name }} · {{ $s->updated_at->diffForHumans() }}</div></div><x-status-badge :status="$s->status" /></div></a>
            @empty
                <x-empty-state icon="clock" title="Belum ada aktivitas" />
            @endforelse
        </section>
    </div>
</div>
@endsection
