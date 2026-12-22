@extends('layouts.app')
@section('title', $user->exists ? 'Ubah Akun' : 'Akun Baru')
@section('page', 'admin-user-form')
@section('breadcrumb')<x-breadcrumb :items="['Pengguna' => route('admin.users.index'), ($user->exists ? 'Ubah' : 'Baru') => null]" />@endsection
@section('content')
@php($role = old('role', $user->role?->value ?? 'mahasiswa'))
<x-page-header :title="$user->exists ? 'Ubah: '.$user->name : 'Akun Baru'" />
<form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" class="card" style="max-width:52rem">
    @csrf @if ($user->exists) @method('PUT') @endif
    <section class="form-section"><div class="section-title">Akun</div><div class="form-grid">
        <x-field label="Nama lengkap" name="name" :value="$user->name" required />
        <x-field label="Email" name="email" type="email" :value="$user->email" required />
        <x-select label="Role" name="role" :options="collect($roles)->mapWithKeys(fn ($r) => [$r->value => $r->label()])" :selected="$role" required id="role-select" />
        <x-field :label="$user->exists ? 'Kata sandi baru (kosongkan bila tidak diganti)' : 'Kata sandi'" name="password" type="password" :required="! $user->exists" autocomplete="new-password" />
        <div class="field"><label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active))> Akun aktif</label></div>
    </div></section>
    <section class="form-section"><div class="section-title">Profil & wilayah kerja</div>
        <p class="field-hint" style="margin:0 0 1rem">Isi sesuai role: Mahasiswa (NIM, program studi) atau Dosen (fakultas, NIDN, bidang keahlian).</p>
        <div class="form-grid">
            <x-field label="NIM (mahasiswa)" name="nim" :value="$user->studentProfile?->nim" />
            <x-field label="Tahun angkatan" name="entry_year" type="number" :value="$user->studentProfile?->entry_year" />
            <x-select label="Program studi (mahasiswa)" name="study_program_id" :options="$programs->mapWithKeys(fn ($p) => [$p->id => $p->name.' — '.$p->faculty->code])" :selected="$user->studentProfile?->study_program_id" />
            <x-select label="Fakultas (dosen)" name="faculty_id" :options="$faculties->pluck('name', 'id')" :selected="$user->lecturerProfile?->faculty_id" />
            <x-field label="NIDN (dosen)" name="nidn" :value="$user->lecturerProfile?->nidn" />
            <x-field label="Bidang keahlian (dosen)" name="expertise" :value="$user->lecturerProfile?->expertise" />
            <x-field label="Telepon" name="phone" :value="$user->studentProfile?->phone ?? $user->lecturerProfile?->phone" />
        </div></section>
    <section class="form-section"><div class="section-title">Skema PKM yang dibimbing (khusus dosen)</div>
        <p class="field-hint" style="margin:0 0 .8rem">Mahasiswa hanya dapat memilih dosen yang menangani skema PKM-nya dan berada di fakultas yang sama.</p>
        @php($mine = collect(old('pkm_scheme_ids', $user->exists ? $user->pkmSchemes->pluck('id')->all() : []))->map(fn ($v) => (int) $v))
        <div class="placeholder-list" style="gap:.6rem">@foreach ($schemes as $sc)<label class="check"><input type="checkbox" name="pkm_scheme_ids[]" value="{{ $sc->id }}" @checked($mine->contains($sc->id))> <span>{{ $sc->code }}</span></label>@endforeach</div></section>
    <div class="form-actions"><a href="{{ route('admin.users.index') }}" class="btn btn-ghost">Batal</a><button class="btn btn-primary">Simpan</button></div>
</form>
@endsection
