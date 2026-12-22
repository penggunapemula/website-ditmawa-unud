@extends('layouts.public')
@section('title', 'Verifikasi Dokumen')
@push('head') @vite('resources/css/pages/surat-verification.css') @endpush
@section('content')
<div class="verify-wrap">
    <div class="verify-result">
        <div class="verify-banner is-unknown"><x-icon name="qr" /><div><h1>Verifikasi keaslian dokumen</h1><p>Pindai QR Code pada surat, atau tempel kode/tautannya di bawah ini.</p></div></div>
        <div class="verify-body">
            @if ($errors->any())<div class="alert alert-danger"><x-icon name="alert" /><div>{{ $errors->first() }}</div></div>@endif
            <form method="POST" action="{{ route('surat.verify.lookup') }}" class="verify-form">@csrf
                <input class="input" name="token" placeholder="Tempel kode atau tautan verifikasi" required autofocus>
                <button class="btn btn-primary">Periksa</button>
            </form>
            <p class="verify-note">Pemeriksaan membandingkan isi dokumen dengan catatan sistem saat penandatanganan, serta keutuhan berkas PDF akhir.</p>
        </div>
    </div>
</div>
@endsection
