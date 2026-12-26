@extends('layouts.public')
@section('title', 'Pencari Layanan')
@section('content')
<x-page-head title="Pencari Layanan" lead="Jawab tiga pertanyaan untuk mendapat rekomendasi."/>
@php($rules = [
    'dana' => ['Bantuan biaya atau beasiswa', ['Kesejahteraan'], ['Beasiswa dan keuangan'], true],
    'lomba' => ['Ikut lomba, riset, atau PKM', ['Penalaran dan Kreativitas'], ['Kemahasiswaan', 'Nasional'], false],
    'minat' => ['Menyalurkan minat dan berorganisasi', ['Minat dan Bakat', 'Organisasi'], ['Kemahasiswaan'], false],
    'usaha' => ['Merintis usaha', ['Kewirausahaan'], ['Kemahasiswaan'], false],
    'karier' => ['Menyiapkan karier', ['Karier'], ['Karier dan alumni'], false],
])
<div class="wrap-narrow section" data-finder="{{ json_encode($rules) }}">
    <fieldset><legend>1. Apa yang sedang Anda butuhkan?</legend>@foreach($rules as $k => $r)<label class="choice"><input type="radio" name="need" value="{{ $k }}"> {{ $r[0] }}</label>@endforeach</fieldset>
    <fieldset><legend>2. Anda mengerjakannya sendiri atau bersama?</legend><label class="choice"><input type="radio" name="team" value="sendiri"> Sendiri</label><label class="choice"><input type="radio" name="team" value="tim"> Bersama tim</label></fieldset>
    <fieldset><legend>3. Apakah Anda mahasiswa baru?</legend><label class="choice"><input type="radio" name="new" value="ya"> Ya</label><label class="choice"><input type="radio" name="new" value="tidak"> Tidak</label></fieldset>
    <section data-finder-result hidden aria-live="polite">
        <h2>Rekomendasi</h2>
        <ul class="results">
            @foreach($services as $s)<li data-rec="service" data-category="{{ $s->category }}"><a href="{{ route('public.services') }}#{{ $s->slug }}">{{ $s->name }}</a><p>{{ $s->short_description }}</p></li>@endforeach
            @foreach($scholarships as $s)<li data-rec="scholarship"><a href="{{ route('scholarships.show', $s->slug) }}">{{ $s->name }}</a><p>Tenggat {{ $s->close_at->translatedFormat('d F Y') }}</p></li>@endforeach
            @foreach($links as $l)<li data-rec="link" data-category="{{ $l->category }}"><a href="{{ $l->url }}" target="_blank" rel="noopener">{{ $l->name }}</a><p>{{ $l->description }}</p></li>@endforeach
            <li data-rec="team"><a href="{{ route('organizations.index') }}">Cari rekan di Ormawa dan UKM</a></li>
            <li data-rec="new"><a href="{{ route('public.guide') }}">Panduan mahasiswa baru</a></li>
        </ul>
    </section>
</div>
@endsection
