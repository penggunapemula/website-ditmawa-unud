@extends('layouts.app')
@section('title', 'PKM Saya')
@section('page', 'pkm')
@section('content')
<x-page-header title="Tim & Proposal PKM Saya" desc="Kelola tim, dosen pembimbing, dan pantau proposal PKM Anda.">
    <a href="{{ route('pkm.mahasiswa.team.create') }}" class="btn btn-primary"><x-icon name="plus" /> Buat tim PKM</a>
</x-page-header>
<x-info-panel title="Keterangan alur PKM">
    <ol class="req-list"><li>Buat tim dan pilih skema PKM; dosen pembimbing disaring sesuai skema dan fakultas.</li><li>Unggah proposal sebelum batas periode pendaftaran.</li><li>Proposal diperiksa dosen pembimbing, lalu admin, kemudian masuk seleksi internal.</li></ol>
</x-info-panel>
<x-data-table :headers="['Tim', 'Skema', 'Dosen pembimbing', 'Status proposal', '']">
    @forelse ($teams as $t)
        <tr><td class="px-4 py-3">{{ $t->name }}</td><td class="px-4 py-3">{{ $t->scheme->code }}</td>
            <td class="px-4 py-3">{{ $t->supervisorUsers->pluck('name')->join(', ') }}</td>
            <td class="px-4 py-3">@if ($t->submission)<x-status-badge :status="$t->submission->status" />@else<span class="text-slate-400">Belum ada proposal</span>@endif</td>
            <td class="px-4 py-3 text-right"><a class="link" href="{{ route('pkm.mahasiswa.team.show', $t) }}">Detail</a></td></tr>
    @empty
        <tr><td colspan="5"><x-empty-state icon="flask" title="Belum ada tim PKM" text="Bentuk tim dan pilih dosen pembimbing untuk memulai."><a href="{{ route('pkm.mahasiswa.team.create') }}" class="btn btn-primary btn-sm">Buat tim PKM</a></x-empty-state></td></tr>
    @endforelse
</x-data-table>
<x-pagination :paginator="$teams" />
@endsection
