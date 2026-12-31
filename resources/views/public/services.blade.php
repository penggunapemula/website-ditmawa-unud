@extends('layouts.public')
@section('title', 'Katalog Layanan')
@section('content')
<x-page-head title="Katalog Layanan" lead="Temukan layanan menurut kebutuhan. Belum yakin mulai dari mana?">
    <a class="btn btn-amber" href="{{ route('public.finder') }}">Jawab tiga pertanyaan</a>
</x-page-head>
<div class="wrap section directory" data-directory data-highlight data-favorites="layanan">
    <aside class="filters">
        <label for="svc-q">Cari layanan</label><input id="svc-q" type="search" data-filter-text placeholder="Nama atau kata kunci">
        <fieldset><legend>Kategori</legend>
            <button type="button" data-filter="" aria-pressed="true">Semua</button>
            @foreach(config('ditmawa.service_categories') as $category)<button type="button" data-filter="{{ $category }}" aria-pressed="false">{{ $category }}</button>@endforeach
        </fieldset>
    </aside>
    <div>
        <ul class="dir-list">
            @foreach($services as $s)
                <li id="{{ $s->slug }}" data-item data-category="{{ $s->category }}" data-text="{{ Str::lower($s->name.' '.$s->short_description) }}">
                    <button type="button" data-open="svc-{{ $s->id }}"><x-icon :name="$s->icon ?: 'layers'"/><span><strong data-mark>{{ $s->name }}</strong><small data-mark>{{ $s->short_description }}</small></span><x-badge>{{ $s->category ?: 'Umum' }}</x-badge></button>
                    <dialog class="sheet" id="svc-{{ $s->id }}" aria-labelledby="svc-t-{{ $s->id }}">
                        <button type="button" class="icon-btn" data-close aria-label="Tutup"><x-icon name="x"/></button>
                        <h2 id="svc-t-{{ $s->id }}">{{ $s->name }}</h2>
                        @if($s->image)<img src="{{ Storage::url($s->image) }}" alt="" loading="lazy" width="480" height="270">@endif
                        <p>{{ $s->content ?: $s->short_description }}</p>
                        @if($s->participants)<p><b>Peserta:</b> {{ $s->participants }}</p>@endif
                        @if($s->requirements)<h3>Persyaratan</h3><ul>@foreach(array_filter(preg_split('/\R/', $s->requirements)) as $l)<li>{{ $l }}</li>@endforeach</ul>@endif
                        @if($s->procedure)<h3>Alur</h3><ol>@foreach(array_filter(preg_split('/\R/', $s->procedure)) as $l)<li>{{ $l }}</li>@endforeach</ol>@endif
                        @if($s->contact)<p><b>Kontak:</b> {{ $s->contact }}</p>@endif
                        <div class="actions">
                            @if($s->attachment)<a class="btn btn-ghost" href="{{ Storage::url($s->attachment) }}" download><x-icon name="download"/>Unduh dokumen</a>@endif
                            @if($s->external_url)<a class="btn btn-primary" href="{{ $s->external_url }}" target="_blank" rel="noopener">Buka sistem terkait</a>@endif
                        </div>
                    </dialog>
                </li>
            @endforeach
        </ul>
        <x-empty title="Tidak ada layanan yang cocok" text="Coba kata kunci lain atau pilih Semua." data-filter-empty hidden/>
    </div>
</div>
<section class="wrap section" id="program">
    <div class="section-head"><h2>Daftar program</h2><span><a href="{{ route('public.programs.export', 'csv') }}">Unduh CSV</a> <a href="{{ route('public.programs.export', 'pdf') }}">Unduh PDF</a></span></div>
    @foreach($programs as $key => $group)
        <details class="accordion" @if($loop->first) open @endif><summary>{{ $group['title'] }} <x-badge>{{ $key }}</x-badge></summary>
            <dl class="programs">@foreach($group['items'] as $p)<div><dt>{{ $p['code'] }} · {{ $p['name'] }}</dt><dd>{{ $p['description'] }} <small>Peserta: {{ $p['participant'] }}</small></dd></div>@endforeach</dl>
        </details>
    @endforeach
    <p class="muted">Cocokkan dengan pedoman tahun berjalan sebelum mendaftar.</p>
</section>
<section class="wrap section" id="jadwal">
    <h2>Jadwal pendaftaran</h2>
    @forelse($schedule as $c)
        <p class="row"><strong>{{ $c->name }} {{ $c->year }}</strong><span>{{ $c->open_at->translatedFormat('d M') }} sampai {{ $c->close_at->translatedFormat('d M Y') }}</span><x-badge :tone="$c->state() === 'dibuka' ? 'success' : 'info'">{{ ucfirst($c->state()) }}</x-badge></p>
    @empty<x-empty title="Belum ada jadwal dibuka" text="Jadwal baru tampil di sini."/>@endforelse
</section>
@endsection
