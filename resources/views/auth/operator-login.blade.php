@extends('layouts.auth')
@section('title', 'Masuk operator')
@section('content')
<form class="auth-card glass @if($errors->any()) shake @endif" method="post" action="{{ route('operator.login.attempt') }}" data-masuk>
    @csrf
    <h1>Masuk</h1>
    <p class="muted">Khusus operator Direktorat.</p>
    @if(session('status'))<p class="note" role="status">{{ session('status') }}</p>@endif
    @if($errors->any())<p class="note note-error" role="alert">{{ $errors->first() }}</p>@endif
    <label for="email">Email</label>
    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" autofocus>
    <label for="password">Kata sandi</label>
    <div class="password">
        <input id="password" type="password" name="password" required autocomplete="current-password" data-caps>
        <button type="button" data-toggle-password="password" aria-label="Tampilkan kata sandi"><x-icon name="eye"/></button>
    </div>
    <p class="note note-warn" data-caps-warning hidden>Caps Lock aktif.</p>
    <label class="check"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
    <p class="note note-error" role="alert" data-masuk-error hidden></p>
    <button class="btn btn-primary btn-block btn-masuk"><span>Masuk</span><svg viewBox="0 0 24 24" aria-hidden="true"><path pathLength="1" d="m5 12 5 5L19 7"/></svg></button>
    <p class="auth-links"><a href="{{ route('password.request') }}">Lupa kata sandi?</a><a href="{{ route('public.contact') }}">Butuh bantuan?</a></p>
    <a class="auth-back" href="{{ route('home') }}">Kembali ke beranda</a>
</form>
@endsection
