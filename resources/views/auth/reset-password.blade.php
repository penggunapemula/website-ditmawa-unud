@extends('layouts.auth')
@section('title', 'Atur ulang kata sandi')
@section('content')
<form class="auth-card glass" method="post" action="{{ route('password.update') }}" data-busy>
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <h1>Kata sandi baru</h1>
    @if($errors->any())<p class="note note-error" role="alert">{{ $errors->first() }}</p>@endif
    <label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email', $email) }}" required>
    <label for="password">Kata sandi baru (minimal 10 karakter)</label><input id="password" type="password" name="password" required autocomplete="new-password">
    <label for="password_confirmation">Ulangi kata sandi</label><input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
    <button class="btn btn-primary btn-block">Simpan kata sandi</button>
</form>
@endsection
