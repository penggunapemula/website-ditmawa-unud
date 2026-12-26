@extends('layouts.public')
@section('title', 'Tanya Jawab')
@section('content')
<x-page-head title="Tanya Jawab" lead="Jawaban untuk pertanyaan yang sering diajukan."/>
<div class="wrap-narrow section" data-directory data-highlight>
    <label for="faq-q">Cari pertanyaan</label><input id="faq-q" type="search" data-filter-text placeholder="Ketik kata kunci">
    <div class="chips"><button type="button" data-filter="" aria-pressed="true">Semua</button>@foreach($faqs->keys() as $k)<button type="button" data-filter="{{ $k }}" aria-pressed="false">{{ ucfirst($k) }}</button>@endforeach</div>
    @foreach($faqs as $category => $rows)@foreach($rows as $f)
        <details class="accordion" id="tanya-{{ $f->id }}" data-item data-category="{{ $category }}" data-text="{{ Str::lower($f->question.' '.$f->answer) }}">
            <summary><span data-mark>{{ $f->question }}</span></summary>
            <p data-mark>{{ $f->answer }}</p>
            <button type="button" class="btn btn-ghost" data-copy="{{ route('public.faq') }}#tanya-{{ $f->id }}">Salin tautan pertanyaan</button>
        </details>
    @endforeach @endforeach
    <x-empty title="Tidak ada hasil" data-filter-empty hidden><a class="btn btn-primary" href="{{ route('aspirations.create') }}">Kirim pertanyaan</a></x-empty>
    <p>Belum terjawab? <a href="{{ route('aspirations.create') }}">Kirim aspirasi atau pertanyaan</a>.</p>
</div>
@endsection
