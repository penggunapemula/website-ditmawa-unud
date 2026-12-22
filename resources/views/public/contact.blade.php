@extends('layouts.public')
@section('title','Kontak')
@section('content')
<section class="public-page-head"><span>Hubungi Kami</span><h1>Kontak Direktorat</h1></section>
<div class="contact-grid"><article><span>Alamat</span><p>{{ $settings['address'] ?: 'Alamat belum dipublikasikan.' }}</p></article><article><span>Email</span><p>@if($settings['contact_email'])<a href="mailto:{{ $settings['contact_email'] }}">{{ $settings['contact_email'] }}</a>@else Email belum dipublikasikan.@endif</p></article><article><span>Telepon</span><p>{{ $settings['contact_phone'] ?: 'Nomor telepon belum dipublikasikan.' }}</p></article></div>
@endsection
