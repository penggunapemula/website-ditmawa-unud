@extends('layouts.app')
@section('title', 'Laporan')
@section('page', 'reports')
@section('content')
<x-page-header title="Laporan & Statistik" desc="Rekap prestasi dan PKM berdasarkan periode, unit, dan status.">
    <a class="btn btn-primary" href="{{ route('reports.export', request()->query()) }}"><x-icon name="download" /> Ekspor Excel (CSV)</a>
</x-page-header>
<form method="GET" class="card" style="margin-bottom:1.4rem"><div class="report-filter">
    <x-field label="Dari tanggal" name="from" type="date" :value="$filters['from']" />
    <x-field label="Sampai tanggal" name="to" type="date" :value="$filters['to']" />
    <x-select label="Fakultas" name="faculty" :options="$faculties->pluck('name', 'id')" :selected="$filters['faculty'] ?? null" placeholder="Semua" />
    <x-select label="Program studi" name="program" :options="$programs->pluck('name', 'id')" :selected="$filters['program'] ?? null" placeholder="Semua" />
    <x-select label="Status prestasi" name="status" :options="collect($statuses)->mapWithKeys(fn ($s) => [$s->value => $s->label()])" :selected="$filters['status'] ?? null" placeholder="Semua" />
    <div class="field"><button class="btn btn-primary btn-block"><x-icon name="filter" /> Terapkan</button></div>
</div></form>
<div class="stat-row">
    <div class="stat"><div class="stat-top">Total prestasi <x-icon name="trophy" /></div><div class="stat-value">{{ $summary['total'] }}</div></div>
    <div class="stat"><div class="stat-top">Dipublikasikan <x-icon name="check-circle" /></div><div class="stat-value">{{ $summary['published'] }}</div></div>
    <div class="stat"><div class="stat-top">Menunggu verifikasi <x-icon name="clock" /></div><div class="stat-value">{{ $summary['waiting'] }}</div></div>
    <div class="stat"><div class="stat-top">Pengajuan PKM <x-icon name="flask" /></div><div class="stat-value">{{ $summary['pkm'] }}</div></div>
</div>
<div class="dash-grid" style="margin-bottom:1.4rem">
    <section class="card"><div class="card-head"><div class="card-title">Prestasi per kategori</div></div>@php($m = max(1, $byCategory->max('total')))
        @forelse ($byCategory as $r)<div class="bar-row"><span>{{ $r->category?->name ?? '-' }}</span><span class="bar-track"><i style="width:{{ $r->total / $m * 100 }}%"></i></span><b>{{ $r->total }}</b></div>@empty<x-empty-state icon="chart" title="Tidak ada data" />@endforelse</section>
    <section class="card"><div class="card-head"><div class="card-title">Prestasi per tingkat</div></div>@php($m2 = max(1, $byLevel->max('total')))
        @forelse ($byLevel as $r)<div class="bar-row"><span>{{ $r->level?->name ?? '-' }}</span><span class="bar-track"><i style="width:{{ $r->total / $m2 * 100 }}%"></i></span><b>{{ $r->total }}</b></div>@empty<x-empty-state icon="chart" title="Tidak ada data" />@endforelse</section>
</div>
<div class="grid-2" style="margin-bottom:1.4rem">
    <section class="card"><div class="card-head"><div class="card-title">Prestasi per status</div></div><ul class="mini-list">@forelse ($achievementsByStatus as $st => $n)<li><span>{{ \App\Modules\Prestasi\Enums\AchievementStatus::tryFrom($st)?->label() ?? $st }}</span><span class="num">{{ $n }}</span></li>@empty<li class="muted">Tidak ada data.</li>@endforelse</ul></section>
    <section class="card"><div class="card-head"><div class="card-title">PKM per status</div></div><ul class="mini-list">@forelse ($pkmByStatus as $st => $n)<li><span>{{ \App\Modules\PKM\Enums\PkmStatus::tryFrom($st)?->label() ?? $st }}</span><span class="num">{{ $n }}</span></li>@empty<li class="muted">Tidak ada data.</li>@endforelse</ul></section>
</div>
<x-data-table :headers="['Prestasi', 'Mahasiswa', 'Prodi', 'Tingkat', 'Status', 'Tanggal']">
    @forelse ($rows as $a)<tr><td><div class="cell-title">{{ $a->title }}</div><div class="cell-sub">{{ $a->category?->name }} · {{ $a->organizer }}</div></td><td><div class="cell-title">{{ $a->student->name }}</div><div class="cell-sub">{{ $a->student->studentProfile?->nim }}</div></td><td>{{ $a->student->studentProfile?->studyProgram?->name }}</td><td>{{ $a->level?->name }}</td><td><x-status-badge :status="$a->status" /></td><td class="muted" style="font-size:.8rem">{{ $a->event_date?->format('d/m/Y') }}</td></tr>
    @empty<tr><td colspan="6"><x-empty-state icon="chart" title="Tidak ada data pada periode ini" /></td></tr>@endforelse
</x-data-table>
<x-pagination :paginator="$rows" />
@endsection
