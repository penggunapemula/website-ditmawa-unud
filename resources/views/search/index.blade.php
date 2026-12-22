@extends('layouts.app')
@section('title', 'Pencarian')
@section('page', 'search')
@section('content')
<x-page-header title="Pencarian" :desc="$term ? 'Hasil untuk “'.$term.'” — hanya data yang boleh Anda akses.' : 'Cari prestasi, PKM, atau mahasiswa.'" />
<form method="GET" action="{{ route('search') }}" class="filters"><input class="input grow" type="search" name="q" value="{{ $term }}" minlength="2" placeholder="Ketik minimal 2 karakter…" autofocus><button class="btn btn-primary"><x-icon name="search" /> Cari</button></form>
@php($none = $results['achievements']->isEmpty() && $results['pkm']->isEmpty() && $results['people']->isEmpty())
@if ($term && mb_strlen($term) < 2)<div class="alert alert-warning"><x-icon name="info" /><div>Masukkan minimal 2 karakter.</div></div>
@elseif ($term && $none)<div class="card"><x-empty-state icon="search" title="Tidak ada hasil" text="Coba kata kunci lain." /></div>@endif

@if ($results['achievements']->isNotEmpty())<div class="search-group"><h2><x-icon name="trophy" size="16" /> Prestasi</h2><div class="card" style="overflow:hidden">
    @foreach ($results['achievements'] as $a)@php($route = match (auth()->user()->role->value) { 'mahasiswa' => 'prestasi.mahasiswa.show', 'dosen' => 'prestasi.dosen.show', 'admin' => 'prestasi.admin.show', default => 'prestasi.public.show' })
        <a class="search-hit" href="{{ route($route, $a) }}"><span><span class="t">{{ $a->title }}</span></span><x-status-badge :status="$a->status" /></a>@endforeach</div></div>@endif
@if ($results['pkm']->isNotEmpty())<div class="search-group"><h2><x-icon name="flask" size="16" /> PKM</h2><div class="card" style="overflow:hidden">
    @foreach ($results['pkm'] as $p)@php($route = match (auth()->user()->role->value) { 'mahasiswa' => 'pkm.mahasiswa.submission.show', 'dosen' => 'pkm.dosen.show', default => 'pkm.admin.show' })
        <a class="search-hit" href="{{ route($route, $p) }}"><span><span class="t">{{ $p->title }}</span></span><x-status-badge :status="$p->status" /></a>@endforeach</div></div>@endif
@if ($results['people']->isNotEmpty())<div class="search-group"><h2><x-icon name="users" size="16" /> Mahasiswa</h2><div class="card" style="overflow:hidden">
    @foreach ($results['people'] as $u)<div class="search-hit"><span><span class="t">{{ $u->name }}</span><br><span class="s">{{ $u->studentProfile?->nim }} · {{ $u->studentProfile?->studyProgram?->name }}</span></span></div>@endforeach</div></div>@endif
@endsection
