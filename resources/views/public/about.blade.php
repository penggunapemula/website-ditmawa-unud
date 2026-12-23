@extends('layouts.public')
@section('title', 'Tentang')
@section('content')
@php
    $tree = $positions->where('unit_name', '!=', 'Penasihat');
    $advisors = $positions->where('unit_name', 'Penasihat');
@endphp
<section class="k-head"><h1>Tentang {{ $settings['site_name'] }}</h1>
    <p>{{ $settings['profile_description'] ?: 'Belum ada deskripsi profil yang dipublikasikan oleh Operator.' }}</p>
    <nav><a href="#organisasi">Struktur organisasi</a><a href="{{ route('directorate.vision') }}">Visi dan misi</a></nav>
</section>
<section id="organisasi" class="k-section">
    <h2>Struktur organisasi</h2>
    <p>Ketuk kartu untuk melihat rincian. Geser bagan untuk melihat seluruh unit.</p>
    @if($isDummy)<p class="org-note">Nama di bagan ini masih contoh. Data asli tampil otomatis setelah operator mengisinya.</p>@endif
    <div class="org-tools">
        <input class="input" type="search" placeholder="Cari nama atau jabatan" data-org-search aria-label="Cari nama atau jabatan">
        <button type="button" class="btn btn-secondary" data-org-zoom="-0.1" aria-label="Perkecil">−</button>
        <button type="button" class="btn btn-secondary" data-org-zoom="0.1" aria-label="Perbesar">+</button>
        <button type="button" class="btn btn-secondary" onclick="print()">Cetak / PDF</button>
        @if (auth()->user()?->role->value === 'admin')<a class="btn btn-primary" href="{{ route('operator.cms.section', 'organisasi') }}">Ubah susunan</a>@endif
    </div>
    <div class="org-scroll"><div class="org" data-org>
        @if ($tree->isEmpty())<p>Struktur organisasi belum dipublikasikan.</p>@else
        <ul class="tree">@foreach ($tree->whereNull('parent_id') as $root)@include('public.org-node', ['n' => $root, 'depth' => 0])@endforeach</ul>
        @endif
        @if ($advisors->isNotEmpty())
            <h3>Penasihat</h3>
            <ul class="tree is-flat">@foreach ($advisors as $a)@include('public.org-node', ['n' => $a, 'depth' => 3, 'tree' => collect()])@endforeach</ul>
        @endif
    </div></div>
</section>
<dialog class="cmdk" data-org-dialog><h2></h2><p></p><form method="dialog"><button class="btn btn-primary">Tutup</button></form></dialog>
@endsection
