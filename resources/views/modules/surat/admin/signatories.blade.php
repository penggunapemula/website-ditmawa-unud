@extends('layouts.app')
@section('title', 'Penandatangan')
@section('page', 'surat-admin-signatories')
@push('head') @vite(['resources/css/pages/admin.css']) @endpush
@section('content')
<x-page-header title="Penandatangan Resmi" desc="Dosen hanya berwenang menandatangani bila memiliki penugasan aktif di sini, sesuai prodi/fakultas dan jenis surat." />
<div class="alert alert-info"><x-icon name="info" /><div>Penugasan <strong>tingkat Prodi</strong> (Koordinator/Ketua Prodi) berlaku untuk satu program studi; <strong>tingkat Dekanat</strong> (Dekan/pejabat yang ditunjuk) berlaku untuk satu fakultas. Kosongkan jenis surat agar berlaku untuk semua jenis.</div></div>

<section class="card" style="margin-bottom:1.4rem">
    <div class="card-head"><div class="card-title">Tambah penugasan</div></div>
    <form method="POST" action="{{ route('surat.admin.signatories.store') }}" class="card-pad">
        @csrf
        <div class="form-grid" style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:0 1rem">
            <x-select label="Dosen" name="user_id" :options="$lecturers->pluck('name', 'id')" required />
            <x-select label="Tingkat" name="actor" :options="['prodi_sign' => 'Ketua/Koordinator Program Studi', 'dekanat_sign' => 'Dekan / pejabat Dekanat']" required />
            <x-field label="Jabatan pada surat" name="position_title" required placeholder="Dekan Fakultas Teknik" />
            <x-select label="Program studi (tingkat Prodi)" name="study_program_id" :options="$programs->mapWithKeys(fn ($p) => [$p->id => $p->name.' — '.$p->faculty->code])" />
            <x-select label="Fakultas (tingkat Dekanat)" name="faculty_id" :options="$faculties->pluck('name', 'id')" />
            <x-select label="Jenis surat" name="letter_type_id" :options="$types->pluck('name', 'id')" placeholder="Semua jenis surat" />
            <x-field label="Berlaku dari" name="valid_from" type="date" />
            <x-field label="Berlaku sampai" name="valid_until" type="date" />
        </div>
        <input type="hidden" name="is_active" value="1">
        <button class="btn btn-primary"><x-icon name="plus" /> Tugaskan</button>
    </form>
</section>

<x-data-table :headers="['Dosen', 'Jabatan', 'Cakupan', 'Masa berlaku', 'Status', '']">
    @forelse ($assignments as $a)
        <tr>
            <td><div class="cell-title">{{ $a->user->name }}</div><div class="cell-sub">NIDN {{ $a->user->lecturerProfile?->nidn ?? '-' }}</div></td>
            <td>{{ $a->position_title }}<div class="cell-sub">{{ $a->actor->label() }}</div></td>
            <td>{{ $a->actor->isProdi() ? $a->studyProgram?->name : $a->faculty?->name }}<div class="cell-sub">{{ $a->letterType?->name ?? 'Semua jenis surat' }}</div></td>
            <td class="cell-sub" style="font-size:.8rem">{{ $a->valid_from?->format('d/m/Y') ?? 'sejak awal' }} – {{ $a->valid_until?->format('d/m/Y') ?? 'tanpa batas' }}</td>
            <td><span class="badge {{ $a->is_active ? 'badge-success' : 'badge-neutral' }}">{{ $a->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
            <td style="text-align:right"><x-confirm-form :action="route('surat.admin.signatories.toggle', $a)" :message="$a->is_active ? 'Nonaktifkan penugasan ini? Dosen tidak dapat lagi menandatangani.' : 'Aktifkan kembali penugasan ini?'" :label="$a->is_active ? 'Nonaktifkan' : 'Aktifkan'" class="btn btn-secondary btn-sm" /></td>
        </tr>
    @empty
        <tr><td colspan="6"><x-empty-state icon="pen" title="Belum ada penandatangan" text="Tanpa penugasan, surat tidak dapat melewati tahap tanda tangan." /></td></tr>
    @endforelse
</x-data-table>
@endsection
