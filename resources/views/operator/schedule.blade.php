@extends('layouts.app')
@section('title', 'Jadwal Pendaftaran')
@section('content')
<x-page-header title="Jadwal pendaftaran" description="Jadwal di sini tampil di Beranda dan halaman Layanan." />
@if($errors->any())<div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ $edit ? route('operator.schedule.update', $edit) : route('operator.schedule.store') }}" class="surface-card form-grid">
    @csrf
    @if($edit) @method('PUT') @endif
    <label>Nama program<input class="input" name="name" required value="{{ old('name', $edit?->name) }}"></label>
    <label>Tahun<input class="input" type="number" name="year" required value="{{ old('year', $edit?->year ?? now()->year) }}"></label>
    <label>Peserta<select class="input" name="mode">@foreach(['tim' => 'Tim', 'individu' => 'Individu'] as $k => $t)<option value="{{ $k }}" @selected(old('mode', $edit?->mode) === $k)>{{ $t }}</option>@endforeach</select></label>
    <label>Dibuka<input class="input" type="date" name="open_at" required value="{{ old('open_at', $edit?->open_at?->toDateString()) }}"></label>
    <label>Ditutup<input class="input" type="date" name="close_at" required value="{{ old('close_at', $edit?->close_at?->toDateString()) }}"></label>
    <label>Keterangan<input class="input" name="description" value="{{ old('description', $edit?->description) }}"></label>
    <button class="btn btn-primary">{{ $edit ? 'Simpan perubahan' : 'Tambah jadwal' }}</button>
</form>
<div class="surface-card simple-list">
    @forelse($items as $item)
        <article><div><strong>{{ $item->name }} {{ $item->year }}</strong><span>{{ $item->open_at->translatedFormat('d M Y') }} sampai {{ $item->close_at->translatedFormat('d M Y') }}, {{ $item->registrations_count }} pendaftar</span></div>
            <div class="row-actions"><a class="btn btn-secondary btn-sm" href="{{ route('operator.schedule.index', ['edit' => $item->id]) }}">Ubah</a>
            <form method="POST" action="{{ route('operator.schedule.destroy', $item) }}" onsubmit="return confirm('Hapus jadwal ini?')">@csrf @method('DELETE')<button class="btn btn-secondary btn-sm">Hapus</button></form></div></article>
    @empty
        <p>Belum ada jadwal. Tambahkan lewat formulir di atas.</p>
    @endforelse
</div>
@endsection
