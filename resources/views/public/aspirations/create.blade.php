@extends('layouts.public')
@section('title', 'Aspirasi dan Pengaduan')
@section('content')
<x-page-head title="Aspirasi dan Pengaduan" lead="Tanpa akun. Anda menerima nomor tiket untuk melacak tanggapan."><a class="btn btn-glass" href="{{ route('aspirations.track') }}">Lacak tiket</a></x-page-head>
<div class="wrap-narrow section">
    @if($ticket = session('ticket'))
        <div class="card ticket" role="status"><x-orbit/><svg class="sukses" viewBox="0 0 52 52" aria-hidden="true"><circle cx="26" cy="26" r="23" pathLength="1"/><path d="m15 27 8 8 15-17" pathLength="1"/></svg><h2>Terkirim</h2><p>Simpan keduanya. Kode rahasia hanya ditampilkan sekali.</p>
            <dl class="facts"><div><dt>Nomor tiket</dt><dd>{{ $ticket['ticket'] }}</dd></div><div><dt>Kode rahasia</dt><dd>{{ $ticket['secret'] }}</dd></div></dl>
            <button type="button" class="btn btn-ghost" data-copy="Tiket {{ $ticket['ticket'] }}, kode {{ $ticket['secret'] }}">Salin keduanya</button>
        </div>
    @endif
    <div class="card">@include('public.aspirations.form')</div>
</div>
@endsection
