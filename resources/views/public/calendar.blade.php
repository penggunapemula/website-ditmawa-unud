@extends('layouts.public')
@section('title', 'Kalender Tenggat')
@section('content')
<x-page-head title="Kalender Tenggat" lead="Beasiswa, PKM, P2MW, Pilmapres, dan agenda dalam satu urutan.">
    <a class="btn btn-amber" href="{{ route('public.calendar.ics') }}"><x-icon name="calendar"/>Unduh semua (.ics)</a>
    <button type="button" class="btn btn-glass" data-copy="{{ route('public.calendar.ics') }}">Salin tautan langganan</button>
</x-page-head>
<div class="wrap section" data-directory>
    <div class="chips"><button type="button" data-filter="" aria-pressed="true">Semua</button>@foreach($events->pluck('type')->unique() as $t)<button type="button" data-filter="{{ $t }}" aria-pressed="false">{{ $t }}</button>@endforeach</div>
    @if($events->isEmpty())<x-empty title="Belum ada tenggat mendatang"/>@endif
    <ol class="timeline">
        @foreach($events as $e)
            <li data-item data-category="{{ $e['type'] }}" data-text=""><time>{{ $e['start']->translatedFormat('d F Y') }}</time><a href="{{ $e['url'] }}"><strong>{{ $e['title'] }}</strong></a><x-badge>{{ $e['type'] }}</x-badge><span class="countdown" data-countdown="{{ $e['end']->copy()->endOfDay()->toIso8601String() }}"></span></li>
        @endforeach
    </ol>
    <x-empty title="Tidak ada tenggat di kategori ini" data-filter-empty hidden/>
</div>
@endsection
