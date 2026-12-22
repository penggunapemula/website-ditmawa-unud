@extends('layouts.app')
@section('title', 'PKM Saya')
@section('page', 'pkm')
@push('head') @vite('resources/css/pages/pkm.css') @endpush
@section('content')
<x-page-header title="Tim & Proposal PKM Saya" desc="Kelola tim, dosen pembimbing, dan pantau proposal PKM Anda.">
    <a href="{{ route('pkm.mahasiswa.team.create') }}" class="btn btn-primary"><x-icon name="plus" /> Buat tim PKM</a>
</x-page-header>
<x-data-table :headers="['Tim', 'Skema', 'Dosen pembimbing', 'Status proposal', '']">
    @forelse ($teams as $t)
        <tr><td class="px-4 py-3">{{ $t->name }}</td><td class="px-4 py-3">{{ $t->scheme->code }}</td>
            <td class="px-4 py-3">{{ $t->supervisorUsers->pluck('name')->join(', ') }}</td>
            <td class="px-4 py-3">@if ($t->submission)<x-status-badge :status="$t->submission->status" />@else<span class="text-slate-400">Belum ada proposal</span>@endif</td>
            <td class="px-4 py-3 text-right"><a class="link" href="{{ route('pkm.mahasiswa.team.show', $t) }}">Detail</a></td></tr>
    @empty
        <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">Belum ada tim PKM.</td></tr>
    @endforelse
</x-data-table>
<x-pagination :paginator="$teams" />
@endsection
