@extends('layouts.public')
@section('title', 'Ormawa dan UKM')
@section('content')
<x-page-head title="Ormawa dan UKM" lead="Cari organisasi menurut fakultas atau minat.">
    <form class="toolbar glass">
        <label class="sr-only" for="q">Nama</label><input id="q" name="q" value="{{ request('q') }}" placeholder="Nama organisasi">
        <label class="sr-only" for="fakultas">Fakultas</label><select id="fakultas" name="fakultas"><option value="">Semua fakultas</option>@foreach(config('ditmawa.faculties') as $f)<option @selected(request('fakultas') === $f)>{{ $f }}</option>@endforeach</select>
        <label class="sr-only" for="minat">Minat</label><select id="minat" name="minat"><option value="">Semua minat</option>@foreach(config('ditmawa.interests') as $f)<option @selected(request('minat') === $f)>{{ $f }}</option>@endforeach</select>
        <button class="btn btn-primary">Cari</button>
    </form>
</x-page-head>
<div class="wrap section">
    @if($items->isEmpty())<x-empty title="Belum ada organisasi yang cocok"><a class="btn btn-ghost" href="https://sinmawa.unud.ac.id/beranda/kemahasiswaan" target="_blank" rel="noopener">Lihat daftar di SINMAWA</a></x-empty>@endif
    <ul class="org-dir">@foreach($items as $o)<li><a href="{{ route('organizations.show', $o->slug) }}">@if($o->logo)<img src="{{ Storage::url($o->logo) }}" alt="" width="56" height="56" loading="lazy" style="view-transition-name:ormawa-{{ $o->id }}">@else<span class="avatar">{{ Str::substr($o->name, 0, 1) }}</span>@endif<span><strong>{{ $o->name }}</strong><small>{{ $o->type }} · {{ $o->faculty ?: $o->level }}</small>@if($o->is_recruiting)<x-badge tone="success">Rekrutmen dibuka</x-badge>@endif</span></a></li>@endforeach</ul>
    {{ $items->links('pagination') }}
</div>
@endsection
