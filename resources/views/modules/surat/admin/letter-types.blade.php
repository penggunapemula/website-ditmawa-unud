@extends('layouts.app')
@section('title', 'Jenis & Alur Surat')
@section('page', 'surat-admin-types')
@push('head') @vite(['resources/css/pages/admin.css']) @endpush
@section('content')
<x-page-header title="Jenis & Alur Surat" desc="Setiap jenis surat memiliki persyaratan, formulir, template, dan alur persetujuan sendiri.">
    <a href="{{ route('surat.admin.templates.index') }}" class="btn btn-secondary"><x-icon name="file-text" /> Template</a>
    <a href="{{ route('surat.admin.types.create') }}" class="btn btn-primary"><x-icon name="plus" /> Jenis surat baru</a>
</x-page-header>
<x-data-table :headers="['Jenis surat', 'Alur persetujuan', 'Pengajuan', 'Status', '']">
    @foreach ($types as $t)
        <tr>
            <td><div class="cell-title">{{ $t->name }}</div><div class="cell-sub"><span class="mono">{{ $t->code }}</span> · {{ count($t->requiredDocuments()) }} dokumen · {{ count($t->extraFields()) }} isian tambahan</div></td>
            <td><div class="flow-line">@forelse ($t->workflows as $w)@if (! $loop->first)<span class="arrow">→</span>@endif<span class="step {{ $w->actor->isSignature() ? 'sign' : '' }}">{{ $w->actor->label() }}</span>@empty<span class="muted">Belum diatur</span>@endforelse</div></td>
            <td>{{ $t->submissions_count }}</td>
            <td><span class="badge {{ $t->is_active ? 'badge-success' : 'badge-neutral' }}">{{ $t->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
            <td style="text-align:right;white-space:nowrap">
                <a class="btn btn-secondary btn-sm" href="{{ route('surat.admin.types.edit', $t) }}">Ubah</a>
                <a class="btn btn-secondary btn-sm" href="{{ route('surat.admin.types.workflow', $t) }}">Alur</a>
                <x-confirm-form :action="route('surat.admin.types.toggle', $t)" :message="$t->is_active ? 'Nonaktifkan jenis surat ini? Mahasiswa tidak dapat mengajukannya lagi.' : 'Aktifkan jenis surat ini?'" :label="$t->is_active ? 'Nonaktifkan' : 'Aktifkan'" class="btn btn-ghost btn-sm" />
            </td>
        </tr>
    @endforeach
</x-data-table>
@endsection
