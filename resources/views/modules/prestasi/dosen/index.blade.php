@extends('layouts.app')
@section('title', 'Verifikasi Prestasi')
@section('content')
<h1 class="page-title" style="margin-bottom:1rem">Pengajuan Prestasi yang Ditugaskan</h1>
<x-data-table :headers="['Prestasi', 'Mahasiswa', 'Status', '']">
    @forelse ($achievements as $a)
        <tr><td class="px-4 py-3">{{ $a->title }}</td><td class="px-4 py-3">{{ $a->student->name }}</td>
            <td class="px-4 py-3"><x-status-badge :status="$a->status" /></td>
            <td class="px-4 py-3 text-right"><a class="link" href="{{ route('prestasi.dosen.show', $a) }}">Periksa</a></td></tr>
    @empty
        <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">Belum ada pengajuan.</td></tr>
    @endforelse
</x-data-table>
<x-pagination :paginator="$achievements" />
@endsection
