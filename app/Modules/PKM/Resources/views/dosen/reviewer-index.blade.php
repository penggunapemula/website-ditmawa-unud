@extends('layouts.app')
@section('title', 'Review Proposal PKM')
@section('breadcrumb')<x-breadcrumb :items="['Review Proposal PKM' => null]" />@endsection
@section('content')
<x-page-header title="Review Proposal PKM" description="Deklarasikan konflik kepentingan sebelum membuka dokumen proposal." />
<div class="space-y-3">
    @forelse ($assignments as $assignment)
        <a class="card card-pad block" href="{{ route('pkm.dosen.reviewer.show', $assignment) }}">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <strong>{{ $assignment->submission->title }}</strong>
                    <p class="mt-1 text-sm text-slate-500">{{ $assignment->submission->team->name }} · {{ $assignment->submission->team->scheme->code }} · {{ $assignment->submission->team->period->name }}</p>
                </div>
                <span class="badge badge-info">{{ str_replace('_', ' ', ucfirst($assignment->assignment_status)) }}</span>
            </div>
        </a>
    @empty
        <x-empty-state title="Belum ada tugas review" description="Proposal yang ditugaskan kepada Anda akan tampil di sini." />
    @endforelse
    {{ $assignments->links() }}
</div>
@endsection
