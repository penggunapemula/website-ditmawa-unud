@extends('layouts.public')
@section('title', 'Galeri Prestasi')
@push('head') @vite('resources/css/pages/prestasi.css') @endpush
@section('content')
<div class="page-head"><div><h1 class="page-title">Galeri Prestasi Mahasiswa</h1><p class="page-desc">Prestasi yang telah diverifikasi dosen dan admin Kemahasiswaan.</p></div>
    <form method="GET"><input name="q" value="{{ request('q') }}" placeholder="Cari prestasi…" class="input" style="min-width:16rem"></form></div>
<div class="gallery">
    @forelse ($achievements as $a)
        <a href="{{ route('prestasi.public.show', $a) }}" class="gallery-card">
            <div class="gallery-top"><span class="gallery-rank"><x-icon name="trophy" /> {{ $a->rank }}</span><span class="gallery-level">{{ $a->level->name }}</span></div>
            <div class="gallery-body"><h3>{{ $a->title }}</h3><p>{{ $a->student->name }}</p><p>{{ $a->organizer }}</p></div>
        </a>
    @empty
        <div class="card" style="grid-column:1/-1"><x-empty-state icon="trophy" title="Belum ada prestasi dipublikasikan" /></div>
    @endforelse
</div>
<x-pagination :paginator="$achievements" />
@endsection
