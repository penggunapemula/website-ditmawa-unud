@extends('layouts.public')
@section('title', 'Profil Direktorat')
@section('content')
<section class="public-page-head"><span>Profil</span><h1>{{ $settings['site_name'] }}</h1></section>
<article class="public-content-card">
    <p>{{ $settings['profile_description'] ?: 'Belum ada deskripsi profil yang dipublikasikan oleh Operator.' }}</p>
</article>
@endsection
