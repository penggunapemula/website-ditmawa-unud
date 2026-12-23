@extends('layouts.public')
@section('title','FAQ')
@section('content')
<section class="public-page-head"><span>Bantuan</span><h1>Pertanyaan Umum</h1></section>
<input class="input page-search" type="search" placeholder="Cari pertanyaan" aria-label="Cari pertanyaan" data-faq-search>
<p class="empty-note" data-faq-none hidden>Tidak ada pertanyaan yang cocok. Coba kata lain atau buka live chat.</p>
<div class="faq-list">@forelse($faqs as $faq)<details><summary>{{ $faq->question }}</summary><p>{{ $faq->answer }}</p></details>@empty<p class="muted">Belum ada pertanyaan yang dipublikasikan.</p>@endforelse</div>
@endsection
