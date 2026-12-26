@extends('layouts.public')
@section('title', 'Kebijakan Privasi')
@section('content')
<x-page-head title="Kebijakan Privasi"/>
<div class="wrap-narrow section prose">
    @if($site->privacy_policy){!! nl2br(e($site->privacy_policy)) !!}
    @else
        <p><b>Ringkasan teknis (belum disahkan sebagai kebijakan resmi).</b></p>
        <p>Pengunjung tidak perlu membuat akun. Formulir aspirasi menyimpan isi pesan, lampiran, serta nama dan kontak bila diisi, dan hanya dibaca operator. Live chat menyimpan isi percakapan. Umpan balik halaman disimpan tanpa identitas.</p>
        <p>Daftar tersimpan dan centang berkas hanya berada di perangkat Anda. Cookie dipakai untuk menjaga sesi dan keamanan formulir.</p>
    @endif
</div>
@endsection
