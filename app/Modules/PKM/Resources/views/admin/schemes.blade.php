@extends('layouts.app')
@section('title', 'Skema PKM')
@section('content')
<h1 class="page-title" style="margin-bottom:1rem">Skema PKM</h1>
<x-data-table :headers="['Kode', 'Nama', 'Anggota', '']">
    @foreach ($schemes as $s)
        <tr><td class="px-4 py-3">{{ $s->code }}</td><td class="px-4 py-3">{{ $s->name }}</td><td class="px-4 py-3">{{ $s->min_members }}–{{ $s->max_members }}</td>
            <td class="px-4 py-3 text-right"><form method="POST" action="{{ route('pkm.admin.scheme.destroy', $s) }}" onsubmit="return confirm('Hapus skema?')">@csrf @method('DELETE')<button class="text-red-600">Hapus</button></form></td></tr>
    @endforeach
</x-data-table>
<form method="POST" action="{{ route('pkm.admin.scheme.store') }}" class="card card-pad" style="max-width:36rem;margin-top:1.5rem">@csrf
    <h2 class="mb-3 font-semibold">Tambah skema</h2>
    <x-field label="Kode" name="code" /><x-field label="Nama" name="name" /><x-field label="Deskripsi" name="description" type="textarea" />
    <div class="grid grid-cols-2 gap-3"><x-field label="Min anggota" name="min_members" type="number" value="3" /><x-field label="Maks anggota" name="max_members" type="number" value="5" /></div>
    <button class="btn btn-primary">Tambah</button>
</form>
@endsection
