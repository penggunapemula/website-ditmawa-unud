@extends('layouts.app')
@section('title', 'Profil Saya')
@section('page', 'profile')
@section('content')
@php($p = $user->studentProfile ?? $user->lecturerProfile)
<x-page-header title="Profil Saya" desc="{{ config('simak.mode') === 'simak' ? 'Identitas Anda bersumber dari SIMAK-NG dan diperbarui otomatis setiap kali masuk.' : 'Informasi akun Anda. Data akademik dikelola oleh admin.' }}" />
<div class="profile-grid">
    <section class="card profile-card">
        <span class="avatar">{{ $user->initials() }}</span>
        <h2>{{ $user->name }}</h2><span class="role">{{ $user->role->label() }}</span>
        <dl class="kv">
            <dt>Email</dt><dd>{{ $user->email }}</dd>
            @if ($user->studentProfile)
                <dt>NIM</dt><dd>{{ $user->studentProfile->nim }}</dd>
                <dt>Prodi</dt><dd>{{ $user->studentProfile->studyProgram?->name }} ({{ $user->studentProfile->studyProgram?->level }})</dd>
                <dt>Fakultas</dt><dd>{{ $user->studentProfile->studyProgram?->faculty?->name }}</dd>
                <dt>Angkatan</dt><dd>{{ $user->studentProfile->entry_year }}</dd>
            @elseif ($user->lecturerProfile)
                <dt>NIDN</dt><dd>{{ $user->lecturerProfile->nidn ?? '-' }}</dd>
                <dt>Fakultas</dt><dd>{{ $user->lecturerProfile->faculty?->name }}</dd>
            @endif
        </dl>
    </section>
    <div class="stack">
        @if ($p)
        <section class="card card-pad"><div class="card-title" style="margin-bottom:.9rem">Kontak</div>
            <form method="POST" action="{{ route('profile.update') }}">@csrf @method('PUT')
                <x-field label="Nomor telepon" name="phone" :value="$p->phone" placeholder="08xxxxxxxxxx" />
                <button class="btn btn-primary">Simpan</button></form></section>
        @endif
        @if (config('simak.mode') !== 'simak')
        <section class="card card-pad"><div class="card-title" style="margin-bottom:.9rem">Ganti kata sandi</div>
            <form method="POST" action="{{ route('profile.password') }}">@csrf @method('PUT')
                <x-field label="Kata sandi saat ini" name="current_password" type="password" required autocomplete="current-password" />
                <x-field label="Kata sandi baru" name="password" type="password" required hint="Minimal 8 karakter." autocomplete="new-password" />
                <x-field label="Ulangi kata sandi baru" name="password_confirmation" type="password" required autocomplete="new-password" />
                <button class="btn btn-primary">Ganti kata sandi</button></form></section>
        @endif
    </div>
</div>
@endsection
