@extends('layouts.auth')
@section('title', 'Lupa kata sandi')
@section('content')
<form class="auth-card glass" method="post" action="{{ route('password.email') }}" data-busy>
    @csrf
    <h1>Lupa kata sandi</h1>
    <p class="muted">Tautan atur ulang dikirim ke email operator.</p>
    @if(session('status'))<p class="note" role="status">{{ session('status') }}</p>@endif
    @error('email')<p class="note note-error" role="alert">{{ $message }}</p>@enderror
    <label for="email">Email</label>
    <input id="email" type="email" name="email" required autocomplete="username">
    <button class="btn btn-primary btn-block">Kirim tautan</button>
    <p class="auth-links"><a href="{{ route('operator.login') }}">Kembali ke halaman masuk</a></p>
</form>
@endsection
