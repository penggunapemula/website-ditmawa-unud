@extends('layouts.auth')
@section('title', 'Sesi SIMAK-NG')
@section('heading', 'Buka dari SIMAK-NG')
@section('content')
    @if (session('sso_error'))
        <div class="alert alert-danger" role="alert"><x-icon name="alert" /><div>{{ session('sso_error') }}</div></div>
    @endif
    <p class="muted" style="font-size:.9rem;margin:0 0 1.4rem">Layanan ini diakses melalui <strong>SIMAK-NG</strong>. Masuklah ke SIMAK-NG, lalu pilih menu <strong>Kemahasiswaan</strong>; Anda akan otomatis masuk tanpa mengisi kata sandi lagi.</p>
    <a href="{{ config('simak.portal_url') }}" class="btn btn-primary btn-block"><x-icon name="arrow-right" /> Buka SIMAK-NG</a>
@endsection
