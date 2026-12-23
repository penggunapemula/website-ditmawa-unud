@extends('layouts.public')
@section('title','Agenda')
@section('content')
<section class="public-page-head"><span>Kegiatan</span><h1>Agenda Direktorat</h1></section>
<div class="timeline">
@forelse($agendas->getCollection()->groupBy(fn ($a) => $a->start_at->translatedFormat('F Y')) as $month => $items)
    <h2>{{ $month }}</h2>
    @foreach($items as $item)
        <article>
            <time datetime="{{ $item->start_at->toIso8601String() }}"><strong>{{ $item->start_at->format('d') }}</strong><span>{{ $item->start_at->translatedFormat('D') }}</span></time>
            <div><h3>{{ $item->title }}</h3><p>{{ $item->start_at->format('H:i') }}{{ $item->end_at ? ' sampai '.$item->end_at->format('H:i') : '' }}, {{ $item->location ?: 'lokasi belum ditentukan' }}</p>
                <button type="button" class="btn btn-secondary btn-sm" data-ics data-title="{{ $item->title }}" data-place="{{ $item->location }}" data-start="{{ $item->start_at->utc()->format('Ymd\THis\Z') }}" data-end="{{ ($item->end_at ?? $item->start_at->copy()->addHour())->utc()->format('Ymd\THis\Z') }}">Simpan ke kalender</button>
                @if($item->registration_url)<a class="btn btn-primary btn-sm" href="{{ $item->registration_url }}" target="_blank" rel="noopener">Daftar</a>@endif
            </div>
        </article>
    @endforeach
@empty
    <p class="empty-note">Belum ada agenda yang dipublikasikan.</p>
@endforelse
</div>
<div class="public-pagination">{{ $agendas->links() }}</div>
@endsection
