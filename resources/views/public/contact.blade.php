@extends('layouts.public')
@section('title','Kontak')
@section('content')
<section class="public-page-head"><span>Hubungi Kami</span><h1>Kontak Direktorat</h1></section>
<div class="contact-grid"><article><span>Alamat</span><p>{{ $settings['address'] ?: 'Alamat belum dipublikasikan.' }}</p></article><article><span>Email</span><p>@if($settings['contact_email'])<a href="mailto:{{ $settings['contact_email'] }}">{{ $settings['contact_email'] }}</a>@else Email belum dipublikasikan.@endif</p></article><article><span>Telepon</span><p>{{ $settings['contact_phone'] ?: 'Nomor telepon belum dipublikasikan.' }}</p></article></div>
@if($settings['contact_email'])
<form class="compose" data-no-loading data-compose="{{ $settings['contact_email'] }}">
    <h2>Tulis pesan</h2>
    <p>Pesan akan dibuka di aplikasi email Anda untuk dikirim.</p>
    <label>Nama<input class="input" name="nama" required></label>
    <label>Keperluan<select class="input" name="topik"><option>PKM</option><option>PPKO</option><option>P2MW</option><option>Pilmapres</option><option>Lainnya</option></select></label>
    <label class="wide">Pesan<textarea class="input" name="pesan" rows="5" required></textarea></label>
    <button class="btn btn-primary">Buka email</button>
</form>
@endif
<section class="operator-contact">
    <div>
        <span class="directorate-eyebrow dark">Ruang pengelola</span>
        <h2>Operator website</h2>
        <p>Kelola berita, pantau program kemahasiswaan, unduh laporan, dan tanggapi pertanyaan mahasiswa melalui live chat.</p>
    </div>
    <a class="btn btn-primary" href="{{ route(auth()->user()?->isAdmin() ? 'operator.dashboard' : 'operator.login') }}">Portal Operator</a>
    <small>Portal ini khusus untuk akun operator. Silakan hubungi Direktorat untuk memperoleh akses.</small>
</section>
@endsection
