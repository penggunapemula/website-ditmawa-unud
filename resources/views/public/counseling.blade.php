@extends('layouts.public')
@section('title', 'Bantuan Konseling')
@section('content')
<x-page-head title="Bantuan Konseling" lead="Anda tidak harus menunggu masalah menjadi berat untuk bercerita."/>
<div class="wrap-narrow section">
    <section class="card"><h2>{{ $site->counseling_name ?: 'Kanal konseling' }}</h2>
        @if($site->counseling_contact || $site->counseling_url)
            <p>{{ $site->counseling_contact }}</p><p>{{ $site->counseling_hours }}</p>
            @if($site->counseling_url)<a class="btn btn-primary" href="{{ $site->counseling_url }}" target="_blank" rel="noopener">Buat janji konseling</a>@endif
        @else<p class="muted">Kontak konseling belum diisi. Untuk sementara, hubungi Direktorat lewat halaman <a href="{{ route('public.contact') }}">Kontak</a>.</p>@endif
    </section>
    <section class="card"><h2>Kontak darurat</h2>
        @forelse($site->lines('emergency_contact') as $line)<p>{{ $line }}</p>@empty<p>Kontak darurat kampus belum diisi. Bila ada bahaya yang mendesak, hubungi layanan darurat 112 atau datangi fasilitas kesehatan terdekat.</p>@endforelse
        @if($site->taskforce_contact)<p><b>Satgas penanganan kekerasan:</b> {{ $site->taskforce_contact }}</p>@endif
    </section>
</div>
@endsection
