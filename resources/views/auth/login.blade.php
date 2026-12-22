@extends('layouts.auth')
@section('page', 'login')
@section('content')
<x-alert />
@if ($errors->any())
    <div class="alert alert-danger" role="alert"><x-icon name="alert" /><div>{{ $errors->first() }}</div></div>
@endif
<form method="POST" action="{{ route('login.attempt') }}" data-loading-form>
    @csrf
    <div class="field">
        <label class="field-label" for="email">NIM atau email</label>
        <input class="input" id="email" name="email" type="text" value="{{ old('email') }}" autocomplete="username" required autofocus placeholder="NIM atau nama@unud.ac.id">
    </div>
    <div class="field">
        <label class="field-label" for="password">Kata sandi</label>
        <div class="pw-wrap">
            <input class="input" id="password" name="password" type="password" autocomplete="current-password" required>
            <button type="button" class="pw-toggle" data-pw-toggle aria-label="Tampilkan kata sandi"><x-icon name="eye" /></button>
        </div>
    </div>
    <label class="check" style="margin-bottom:1.2rem"><input type="checkbox" name="remember" value="1"> Ingat saya di perangkat ini</label>
    <button class="btn btn-primary btn-block" style="padding:.75rem"><span>Masuk</span></button>
</form>
@env('local')
<div class="demo-row">
    @foreach (['Admin' => 'admin@unud.ac.id', 'Mahasiswa' => 'mahasiswa1@student.unud.ac.id', 'Dosen' => 'dosen1@unud.ac.id'] as $label => $mail)
        <button type="button" class="btn btn-secondary btn-sm" data-demo="{{ $mail }}">{{ $label }}</button>
    @endforeach
</div>
@endenv
@endsection
