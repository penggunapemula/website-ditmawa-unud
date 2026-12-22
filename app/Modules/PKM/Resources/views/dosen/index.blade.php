@extends('layouts.app')
@section('title', 'Bimbingan PKM')
@section('content')
<h1 class="page-title" style="margin-bottom:1rem">Proposal PKM Bimbingan</h1>
<x-data-table :headers="['Proposal', 'Tim / Ketua', 'Skema', 'Status', '']">
    @forelse ($submissions as $s)
        <tr><td class="px-4 py-3">{{ $s->title }}</td><td class="px-4 py-3">{{ $s->team->name }} / {{ $s->team->leader->name }}</td>
            <td class="px-4 py-3">{{ $s->team->scheme->code }}</td><td class="px-4 py-3"><x-status-badge :status="$s->status" /></td>
            <td class="px-4 py-3 text-right"><a class="link" href="{{ route('pkm.dosen.show', $s) }}">Periksa</a></td></tr>
    @empty
        <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">Belum ada proposal.</td></tr>
    @endforelse
</x-data-table>
<x-pagination :paginator="$submissions" />
@endsection
