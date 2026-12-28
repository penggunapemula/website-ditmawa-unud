@extends('layouts.public')
@section('title', 'Profil Direktorat')
@section('content')
<x-page-head title="Profil Direktorat" :lead="$site->motto"/>
@include('public.partials.about-nav')
<div class="wrap section about-page">
    <div class="narrative">
        <section id="deskripsi" class="about-lead"><h2>Deskripsi</h2><p class="lead">{{ $site->profile_description ?: 'Deskripsi belum diisi.' }}</p><p class="scroll-hint" aria-hidden="true">Gulir untuk melihat selengkapnya<x-icon name="chevron-down"/></p></section>
        <section id="tugas" class="reveal"><h2>Tugas dan fungsi</h2>@if($site->lines('duties'))<ul>@foreach($site->lines('duties') as $line)<li>{{ $line }}</li>@endforeach</ul>@else<x-empty title="Belum dipublikasikan"/>@endif</section>
        <section id="visi-misi" class="vision reveal">
            <h2>Visi</h2><blockquote>{{ $site->vision ?: 'Visi belum dipublikasikan.' }}</blockquote>
            <h2>Misi</h2>@if($site->lines('mission'))<ol class="mission">@foreach($site->lines('mission') as $line)<li class="reveal">{{ $line }}</li>@endforeach</ol>@else<x-empty title="Misi belum dipublikasikan"/>@endif
        </section>
        <section id="dokumen" class="reveal"><h2>Dokumen pendukung</h2>
            @forelse($documents as $d)<p><a href="{{ route('public.documents.download', $d) }}"><x-icon name="download"/> {{ $d->title }}</a></p>@empty<x-empty title="Belum ada dokumen profil"><a href="{{ route('public.documents') }}">Lihat semua dokumen</a></x-empty>@endforelse
        </section>
        <section id="kontak" class="reveal"><h2>Kontak</h2><p>{{ $site->address }}</p><a class="btn btn-primary" href="{{ route('public.contact') }}">Hubungi Direktorat</a></section>
    </div>
</div>
@endsection
