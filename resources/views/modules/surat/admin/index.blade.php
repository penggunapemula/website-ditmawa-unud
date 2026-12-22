@extends('layouts.app')
@section('title', 'Semua Pengajuan Surat')
@section('page', 'surat-admin')
@push('head') @vite(['resources/css/pages/dashboard.css', 'resources/css/pages/admin.css']) @endpush
@section('content')
<x-page-header title="Semua Pengajuan Surat" desc="Pemantauan seluruh pengajuan lintas fakultas dan program studi (hanya baca).">
    <a href="{{ route('reports.index') }}" class="btn btn-secondary"><x-icon name="chart" /> Laporan & ekspor</a>
</x-page-header>
<div class="stat-row">
    <div class="stat"><div class="stat-top">Total</div><div class="stat-value">{{ $summary['total'] }}</div></div>
    <div class="stat"><div class="stat-top">Diproses</div><div class="stat-value">{{ $summary['process'] }}</div></div>
    <div class="stat"><div class="stat-top">Perlu revisi</div><div class="stat-value">{{ $summary['revision'] }}</div></div>
    <div class="stat"><div class="stat-top">Selesai</div><div class="stat-value">{{ $summary['done'] }}</div></div>
</div>
<form method="GET" class="filters">
    <input class="input grow" type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama, NIM, nomor…">
    <select class="select" name="faculty"><option value="">Semua fakultas</option>@foreach ($faculties as $f)<option value="{{ $f->id }}" @selected(request('faculty') == $f->id)>{{ $f->name }}</option>@endforeach</select>
    <select class="select" name="type"><option value="">Semua jenis</option>@foreach ($types as $t)<option value="{{ $t->id }}" @selected(request('type') == $t->id)>{{ $t->name }}</option>@endforeach</select>
    <select class="select" name="status"><option value="">Semua status</option>@foreach ($statuses as $st)<option value="{{ $st->value }}" @selected(request('status') === $st->value)>{{ $st->label() }}</option>@endforeach</select>
    <button class="btn btn-secondary"><x-icon name="filter" /> Terapkan</button>
</form>
<x-data-table :headers="['Mahasiswa', 'Jenis surat', 'Unit', 'Status', 'Diperbarui', '']">
    @forelse ($submissions as $s)
        <tr>
            <td><div class="cell-title">{{ $s->student->name }}</div><div class="cell-sub">{{ $s->student->studentProfile?->nim }}</div></td>
            <td><div class="cell-title">{{ $s->letterType->name }}</div><div class="cell-sub mono">{{ $s->registration_number }}</div></td>
            <td><div class="cell-sub" style="font-size:.8rem">{{ $s->studyProgram->name }}<br>{{ $s->faculty->name }}</div></td>
            <td><x-status-badge :status="$s->status" /></td>
            <td class="muted" style="font-size:.8rem">{{ $s->updated_at->diffForHumans() }}</td>
            <td style="text-align:right"><a class="btn btn-secondary btn-sm" href="{{ route('surat.admin.show', $s) }}">Detail</a></td>
        </tr>
    @empty
        <tr><td colspan="6"><x-empty-state icon="mail" title="Belum ada pengajuan" /></td></tr>
    @endforelse
</x-data-table>
<x-pagination :paginator="$submissions" />
@endsection
