@extends('layouts.app')
@section('title', 'Periode PKM')
@section('content')
<h1 class="page-title" style="margin-bottom:1rem">Periode PKM</h1>
<x-data-table :headers="['Nama', 'Dibuka', 'Ditutup', 'Status', '']">
    @foreach ($periods as $p)
        <tr><td class="px-4 py-3">{{ $p->name }}</td><td class="px-4 py-3">{{ $p->open_at->format('d M Y H:i') }}</td><td class="px-4 py-3">{{ $p->close_at->format('d M Y H:i') }}</td>
            <td class="px-4 py-3">{{ $p->isOpen() ? 'Dibuka' : 'Ditutup' }}</td>
            <td class="px-4 py-3 text-right"><form method="POST" action="{{ route('pkm.admin.period.destroy', $p) }}" onsubmit="return confirm('Hapus periode?')">@csrf @method('DELETE')<button class="text-red-600">Hapus</button></form></td></tr>
    @endforeach
</x-data-table>
<form method="POST" action="{{ route('pkm.admin.period.store') }}" class="card card-pad" style="max-width:36rem;margin-top:1.5rem">@csrf
    <h2 class="mb-3 font-semibold">Tambah periode</h2>
    <x-field label="Nama" name="name" /><x-field label="Dibuka" name="open_at" type="datetime-local" /><x-field label="Ditutup" name="close_at" type="datetime-local" />
    <input type="hidden" name="is_active" value="1">
    <button class="btn btn-primary">Tambah</button>
</form>
@endsection
