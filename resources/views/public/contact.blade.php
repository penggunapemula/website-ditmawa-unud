@extends('layouts.public')
@section('title', 'Kontak')
@section('content')
<x-page-head title="Kontak" :lead="$site->isOpenNow() === null ? 'Hubungi Direktorat Kemahasiswaan.' : 'Layanan kantor saat ini: '.($site->isOpenNow() ? 'Buka' : 'Tutup').' (WITA).'"/>
<div class="wrap section">
    <ul class="contact-cards">
        @foreach([['pin', 'Alamat', $site->address, $site->map_url, 'Buka peta'], ['mail', 'Email', $site->contact_email, $site->contact_email ? 'mailto:'.$site->contact_email : '', 'Tulis email'], ['phone', 'Telepon', $site->contact_phone, $site->contact_phone ? 'tel:'.preg_replace('/[^0-9+]/', '', $site->contact_phone) : '', 'Telepon'], ['clock', 'Jam layanan', $site->service_hours, '', '']] as [$icon, $label, $value, $href, $action])
            @if($value)<li class="card"><x-icon :name="$icon"/><h2>{{ $label }}</h2><p>{{ $value }}</p><div class="actions"><button type="button" class="btn btn-ghost" data-copy="{{ $value }}">Salin</button>@if($href)<a class="btn btn-ghost" href="{{ $href }}">{{ $action }}</a>@endif</div></li>@endif
        @endforeach
        @unless($site->address || $site->contact_email || $site->contact_phone)<li class="card"><p>Alamat dan nomor kontak belum dipublikasikan. Gunakan formulir atau live chat.</p></li>@endunless
    </ul>
    @php($place = $site->address ?: 'Rektorat Universitas Udayana, Jimbaran')
    <section class="card contact-map" aria-labelledby="map-title">
        <header><h2 id="map-title">Peta lokasi</h2><a class="btn btn-ghost" href="{{ $site->map_url ?: 'https://www.google.com/maps/search/?api=1&query='.urlencode($place) }}" target="_blank" rel="noopener"><x-icon name="external"/>Buka di Google Maps</a></header>
        <iframe src="https://www.google.com/maps?q={{ urlencode($place) }}&output=embed" title="Peta lokasi {{ $place }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
    </section>
    <div class="split">
        <section class="card"><h2>Kirim pesan</h2>@include('public.aspirations.form')</section>
        <section class="contact-faq-section">
            <h2>Butuh jawaban cepat?</h2><button type="button" class="btn btn-primary" data-open="chat"><x-icon name="chat"/>Buka live chat</button>
            <div class="contact-faq-list">
                @foreach($faqs as $f)<details class="accordion"><summary>{{ $f->question }}</summary><p>{{ $f->answer }}</p></details>@endforeach
            </div>
        </section>
    </div>
    <div class="operator-card card"><x-icon name="lock"/><span><strong>Khusus operator</strong></span>
        @auth<a class="btn btn-primary" href="{{ route('operator.dashboard') }}">Buka dashboard</a>@else<a class="btn btn-ghost" href="{{ route('operator.login') }}">Masuk</a>@endauth
    </div>
</div>
@endsection
