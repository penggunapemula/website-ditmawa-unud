@extends('layouts.app')
@section('title', 'Profil Saya')
@section('content')
<form method="post" action="{{ route('operator.account.update') }}" class="panel form" data-dirty data-busy>@csrf @method('put')
    <label for="name">Nama</label><input id="name" name="name" value="{{ old('name', auth()->user()->name) }}" required>@error('name')<p class="field-error">{{ $message }}</p>@enderror
    <label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required>@error('email')<p class="field-error">{{ $message }}</p>@enderror
    <h2>Ganti kata sandi</h2>
    <label for="current_password">Kata sandi saat ini</label><input id="current_password" type="password" name="current_password" autocomplete="current-password">@error('current_password')<p class="field-error">{{ $message }}</p>@enderror
    <label for="password">Kata sandi baru (minimal 10 karakter)</label><input id="password" type="password" name="password" autocomplete="new-password">@error('password')<p class="field-error">{{ $message }}</p>@enderror
    <label for="password_confirmation">Ulangi kata sandi baru</label><input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password">
    <button class="btn btn-primary">Simpan</button>
</form>
@endsection
