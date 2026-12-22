@extends('layouts.app')
@section('title', 'Verifikasi PKM')
@section('content')
<h1 class="page-title" style="margin-bottom:1rem">Seluruh Pengajuan PKM</h1>
<form class="mb-4 flex gap-2" method="GET">
    <select name="status" class="input" style="width:auto"><option value="">Semua status</option>
        @foreach ($statuses as $s)<option value="{{ $s->value }}" @selected(request('status') === $s->value)>{{ $s->label() }}</option>@endforeach</select>
    <button class="btn btn-primary btn-sm">Filter</button>
</form>
<x-data-table :headers="['Proposal', 'Tim / Ketua', 'Skema', 'Status', '']">
    @forelse ($submissions as $s)
        <tr><td class="px-4 py-3">{{ $s->title }}</td><td class="px-4 py-3">{{ $s->team->name }} / {{ $s->team->leader->name }}</td>
            <td class="px-4 py-3">{{ $s->team->scheme->code }}</td><td class="px-4 py-3"><x-status-badge :status="$s->status" /></td>
            <td class="px-4 py-3 text-right"><a class="link" href="{{ route('pkm.admin.show', $s) }}">Periksa</a></td></tr>
    @empty
        <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">Tidak ada data.</td></tr>
    @endforelse
</x-data-table>
<x-pagination :paginator="$submissions" />
@endsection
