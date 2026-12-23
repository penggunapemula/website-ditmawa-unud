@extends('layouts.public')
@section('title', 'Visi dan Misi')
@section('content')
<section class="public-page-head"><span>Identitas Institusi</span><h1>Visi dan Misi</h1></section>
<div class="vision-grid">
    <article><span>Visi</span><h2>{{ $settings['vision'] ?: 'Visi resmi dapat dikelola oleh Operator.' }}</h2></article>
    <article><span>Misi</span><ul class="mission">@foreach(array_filter(array_map('trim', preg_split('/\R/', $settings['mission'] ?: 'Informasi misi resmi belum dipublikasikan.'))) as $line)<li>{{ $line }}</li>@endforeach</ul></article>
</div>
@endsection
