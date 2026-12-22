@extends('layouts.app')
@section('title', 'Pembinaan & Monev PKM')
@section('content')
<x-page-header title="Pembinaan & Monev PKM" desc="Pantau sesi pembinaan, laporan progres, milestone, temuan, dan tindak lanjut proposal yang menjadi tanggung jawab Anda." />
<x-data-table :headers="['Proposal', 'Tim / Ketua', 'Skema', 'Periode', 'Status', '']">
    @forelse ($submissions as $submission)
        <tr>
            <td class="px-4 py-3">{{ $submission->title }}</td>
            <td class="px-4 py-3">{{ $submission->team->name }} / {{ $submission->team->leader->name }}</td>
            <td class="px-4 py-3">{{ $submission->team->scheme->code }}</td>
            <td class="px-4 py-3">{{ $submission->team->period->name }}</td>
            <td class="px-4 py-3"><x-status-badge :status="$submission->status" /></td>
            <td class="px-4 py-3 text-right"><a class="link" href="{{ route('pkm.monitoring.show', $submission) }}">Buka Monev</a></td>
        </tr>
    @empty
        <tr><td colspan="6" class="px-4 py-6 text-center text-slate-500">Belum ada proposal yang dapat dipantau.</td></tr>
    @endforelse
</x-data-table>
<x-pagination :paginator="$submissions" />
@endsection
