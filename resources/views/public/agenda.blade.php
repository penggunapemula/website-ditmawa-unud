@extends('layouts.public')
@section('title', 'Agenda Kegiatan')
@section('content')
<x-page-head title="Agenda Kegiatan" lead="Waktu ditampilkan dalam WITA.">
    <form class="toolbar glass">
        <label class="sr-only" for="bulan">Bulan</label><select id="bulan" name="bulan"><option value="">Semua bulan</option>@foreach($months as $m)<option value="{{ $m }}" @selected(request('bulan') === $m)>{{ \Illuminate\Support\Carbon::createFromFormat('!Y-m', $m)->translatedFormat('F Y') }}</option>@endforeach</select>
        <label class="sr-only" for="status">Status</label>
        <select id="status" name="status"><option value="">Semua status</option>@foreach(['mendatang', 'berlangsung', 'selesai'] as $s)<option value="{{ $s }}" @selected($state === $s)>{{ ucfirst($s) }}</option>@endforeach</select>
        <button class="btn btn-primary">Terapkan</button>
    </form>
</x-page-head>
<div class="wrap section agenda-layout" data-agenda>
    <div class="segmented only-mobile" role="tablist" aria-label="Tampilan agenda" data-segmented data-agenda-view><button type="button" role="tab" aria-selected="true" data-view="list">Daftar</button><button type="button" role="tab" aria-selected="false" data-view="calendar">Kalender</button></div>
    <section class="calendar" data-calendar data-month="{{ $month->format('Y-m') }}" data-events="{{ json_encode($all->map(fn ($a) => ['date' => $a->start_at->toDateString(), 'end' => ($a->end_at ?? $a->start_at)->toDateString(), 'title' => $a->title, 'id' => $a->id, 'time' => $a->start_at->format('H.i'), 'place' => $a->location])->values()) }}" aria-label="Kalender bulanan">
        <header><button type="button" class="icon-btn" data-cal="-1" aria-label="Bulan sebelumnya"><x-icon name="chevron-left"/></button><h2 data-cal-title aria-live="polite">{{ $month->translatedFormat('F Y') }}</h2><button type="button" class="icon-btn" data-cal="1" aria-label="Bulan berikutnya"><x-icon name="chevron-right"/></button></header>
        <div class="cal-grid" data-cal-grid></div>
        <div class="cal-detail" data-cal-detail aria-live="polite"><p class="muted">Pilih tanggal yang menyala.</p></div>
    </section>
    <section class="agenda-list">
        @if($list->isEmpty())<x-empty title="Tidak ada kegiatan" text="Pilih bulan atau status lain."/>@endif
        <ol class="timeline">
            @foreach($list as $a)
                <li id="agenda-{{ $a->id }}">
                    <time datetime="{{ $a->start_at->toIso8601String() }}">{{ $a->start_at->translatedFormat('l, d F Y · H.i') }}@if($a->end_at) sampai {{ $a->end_at->translatedFormat($a->end_at->isSameDay($a->start_at) ? 'H.i' : 'd F H.i') }}@endif WITA</time>
                    <strong>{{ $a->title }}</strong>
                    @if($stateOf($a) === 'mendatang')
                        @php($left = (int) today()->diffInDays($a->start_at->copy()->startOfDay()))
                        <div class="ring ring-s" style="--p:{{ max(4, 100 - min(100, round($left / 60 * 100))) }}"><b>{{ $left }}</b><small>hari lagi</small></div>
                    @endif
                    <x-badge :tone="$stateOf($a) === 'berlangsung' ? 'success' : ($stateOf($a) === 'selesai' ? 'muted' : 'info')">{{ ucfirst($stateOf($a)) }}</x-badge>
                    <span>{{ collect([$a->location, $a->organizer])->filter()->join(' · ') }}</span>
                    @if($a->description || $a->poster)<details><summary>Rincian</summary>@if($a->poster)<img src="{{ Storage::url($a->poster) }}" alt="Poster {{ $a->title }}" loading="lazy" width="360" height="480">@endif<p>{{ $a->description }}</p></details>@endif
                    <div class="actions">
                        @if($a->registration_url && $stateOf($a) !== 'selesai')<a class="btn btn-primary" href="{{ $a->registration_url }}" target="_blank" rel="noopener">Daftar kegiatan</a>@endif
                        <a class="btn btn-ghost" href="{{ route('public.agenda.ics', $a) }}"><x-icon name="calendar"/>Tambahkan ke kalender</a>
                        <x-save :id="'agenda-'.$a->id" :title="$a->title" :url="route('public.agenda', ['bulan' => $a->start_at->format('Y-m')]).'#agenda-'.$a->id" type="Agenda" :date="$a->start_at->toDateString()"/>
                        <x-share :url="route('public.agenda', ['bulan' => $a->start_at->format('Y-m')]).'#agenda-'.$a->id" :title="$a->title"/>
                    </div>
                </li>
            @endforeach
        </ol>
    </section>
</div>
@endsection
