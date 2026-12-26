@extends('layouts.public')
@section('title', 'Profil Direktorat')
@section('content')
<x-page-head title="Profil Direktorat" :lead="$site->motto"/>
<div class="wrap section side-layout">
    <nav class="sticky-nav" aria-label="Isi halaman" data-spy>
        <a href="#deskripsi">Deskripsi</a><a href="#tugas">Tugas dan fungsi</a><a href="#visi-misi">Visi dan misi</a><a href="#dokumen">Dokumen</a><a href="#kontak">Kontak</a><a href="{{ route('directorate.organization') }}">Struktur organisasi</a>
    </nav>
    <div class="narrative">
        <section id="deskripsi"><h2>Deskripsi</h2><p class="lead">{{ $site->profile_description ?: 'Deskripsi belum diisi.' }}</p></section>
        <section id="tugas" class="reveal"><h2>Tugas dan fungsi</h2>@if($site->lines('duties'))<ul>@foreach($site->lines('duties') as $line)<li>{{ $line }}</li>@endforeach</ul>@else<p class="muted">Belum dipublikasikan.</p>@endif</section>
        <section id="visi-misi" class="vision reveal">
            <h2>Visi</h2><blockquote>{{ $site->vision ?: 'Visi belum dipublikasikan.' }}</blockquote>
            <h2>Misi</h2>@if($site->lines('mission'))<ol class="mission">@foreach($site->lines('mission') as $line)<li class="reveal">{{ $line }}</li>@endforeach</ol>@else<p class="muted">Misi belum dipublikasikan.</p>@endif
        </section>
        <section id="dokumen" class="reveal"><h2>Dokumen pendukung</h2>
            @forelse($documents as $d)<p><a href="{{ route('public.documents.download', $d) }}"><x-icon name="download"/> {{ $d->title }}</a></p>@empty<p class="muted">Belum ada dokumen profil. <a href="{{ route('public.documents') }}">Lihat semua dokumen</a></p>@endforelse
        </section>
        <section id="kontak" class="reveal"><h2>Kontak</h2><p>{{ $site->address }}</p><a class="btn btn-primary" href="{{ route('public.contact') }}">Hubungi Direktorat</a></section>
    </div>
</div>
@endsection
