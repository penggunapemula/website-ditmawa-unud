@extends('layouts.public')
@section('title', 'Beranda')
@section('content')
<section class="pub-hero">
    <h1 class="site-name">Profil Direktorat <em>Universitas Udayana</em></h1>
    <p><strong>Satu pintu layanan kemahasiswaan.</strong></p>
    <p>Kelola prestasi dan PKM, jadwalkan bimbingan, serta berkonsultasi dengan dosen pembimbing — dalam satu aplikasi Universitas Udayana.</p>
<<<<<<< HEAD
    <div class="row"><a class="btn btn-glass" href="{{ route('public.services') }}">Lihat layanan</a><a class="btn btn-glass" href="{{ route('directorate.profile') }}">Profil Direktorat</a></div>
=======
    <div class="row"><a class="btn btn-glass" href="{{ route('public.services') }}">Lihat layanan</a><a class="btn btn-glass" href="{{ route('directorate.about') }}">Tentang Direktorat</a></div>
>>>>>>> main
</section>
<div class="pub-features">
    <div class="pub-feature"><x-icon name="trophy" /><h3>Pengajuan Prestasi</h3><p>Unggah bukti prestasi, lalu pantau verifikasi dosen pembimbing dan admin.</p></div>
    <div class="pub-feature"><x-icon name="flask" /><h3>Program PKM</h3><p>Bentuk tim, pilih dosen sesuai skema dan fakultas, lalu ajukan proposal.</p></div>
    <div class="pub-feature"><x-icon name="calendar" /><h3>Jadwal Bimbingan</h3><p>Ajukan jadwal bimbingan dan simpan catatan hasilnya dalam logbook.</p></div>
    <a class="pub-feature" href="{{ route('prestasi.public.index') }}"><x-icon name="image" /><h3>Galeri Prestasi</h3><p>Prestasi mahasiswa yang telah diverifikasi dan dipublikasikan.</p></a>
</div>
@include('public.partials.flows')
@include('public.partials.portals')
@endsection
