@extends('layouts.app')
@section('title', 'Prestasi Saya')
@section('page', 'prestasi')
@push('head') @vite(['resources/css/pages/dashboard.css', 'resources/css/pages/prestasi.css']) @endpush
@section('content')
<x-page-header title="Prestasi Saya" desc="Ajukan prestasi dan pantau verifikasi dosen pembimbing serta admin.">
    <a href="{{ route('prestasi.mahasiswa.create') }}" class="btn btn-primary"><x-icon name="plus" /> Ajukan prestasi</a>
</x-page-header>
<x-data-table :headers="['Prestasi', 'Kategori', 'Tingkat', 'Status', '']">
    @forelse ($achievements as $a)
        <tr>
            <td><div class="cell-title">{{ $a->title }}</div></td><td>{{ $a->category->name }}</td><td>{{ $a->level->name }}</td>
            <td><x-status-badge :status="$a->status" /></td>
            <td style="text-align:right"><a class="btn btn-secondary btn-sm" href="{{ route('prestasi.mahasiswa.show', $a) }}">Detail</a></td>
        </tr>
    @empty
        <tr><td colspan="5"><x-empty-state icon="trophy" title="Belum ada prestasi" text="Unggah sertifikat prestasi Anda untuk diverifikasi."><a href="{{ route('prestasi.mahasiswa.create') }}" class="btn btn-primary btn-sm">Ajukan prestasi</a></x-empty-state></td></tr>
    @endforelse
</x-data-table>
<x-pagination :paginator="$achievements" />
@endsection
