@extends('layouts.app')
@section('title', 'Verifikasi Prestasi')
@section('content')
<h1 class="page-title" style="margin-bottom:1rem">Seluruh Pengajuan Prestasi</h1>
<form class="mb-4 flex gap-2" method="GET">
    <input name="q" value="{{ request('q') }}" placeholder="Cari judul…" class="input" style="width:auto">
    <select name="status" class="input" style="width:auto"><option value="">Semua status</option>
        @foreach ($statuses as $s)<option value="{{ $s->value }}" @selected(request('status') === $s->value)>{{ $s->label() }}</option>@endforeach</select>
    <button class="btn btn-primary btn-sm">Filter</button>
</form>
<x-data-table :headers="['Prestasi', 'Mahasiswa', 'Tingkat', 'Status', '']">
    @forelse ($achievements as $a)
        <tr><td class="px-4 py-3">{{ $a->title }}</td><td class="px-4 py-3">{{ $a->student->name }}</td><td class="px-4 py-3">{{ $a->level->name }}</td>
            <td class="px-4 py-3"><x-status-badge :status="$a->status" /></td>
            <td class="px-4 py-3 text-right"><a class="link" href="{{ route('prestasi.admin.show', $a) }}">Periksa</a></td></tr>
    @empty
        <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">Tidak ada data.</td></tr>
    @endforelse
</x-data-table>
<x-pagination :paginator="$achievements" />
@endsection
