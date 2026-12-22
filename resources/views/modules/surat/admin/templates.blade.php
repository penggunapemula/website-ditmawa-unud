@extends('layouts.app')
@section('title', 'Template Surat')
@section('page', 'surat-admin-templates')
@push('head') @vite(['resources/css/pages/admin.css']) @endpush
@section('content')
<x-page-header title="Template Surat" desc="Isi surat per jenis dengan placeholder data mahasiswa.">
    <a href="{{ route('surat.admin.templates.create') }}" class="btn btn-primary"><x-icon name="plus" /> Template baru</a>
</x-page-header>
<x-data-table :headers="['Nama', 'Dipakai jenis surat', 'Status', '']">
    @foreach ($templates as $t)<tr><td class="cell-title">{{ $t->name }}</td><td>{{ $t->letter_types_count }}</td><td><span class="badge {{ $t->is_active ? 'badge-success' : 'badge-neutral' }}">{{ $t->is_active ? 'Aktif' : 'Nonaktif' }}</span></td><td style="text-align:right"><a class="btn btn-secondary btn-sm" href="{{ route('surat.admin.templates.edit', $t) }}">Ubah</a></td></tr>@endforeach
</x-data-table>
@endsection
