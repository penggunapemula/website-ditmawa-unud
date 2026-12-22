@extends('layouts.public')
@section('title', 'Struktur Organisasi')
@section('content')
@php
    $tree = $positions->where('unit_name', '!=', 'Penasihat');
    $advisors = $positions->where('unit_name', 'Penasihat');
    $kids = fn ($id) => $tree->where('parent_id', $id);
    $all = function ($id) use (&$all, $kids) { return $kids($id)->flatMap(fn ($n) => collect([$n])->merge($all($n->id))); };
@endphp
<section class="unud-hero"><h1>Struktur Organisasi</h1><p>Direktorat Kemahasiswaan Universitas Udayana. Ketuk nama untuk melihat rincian.</p></section>
<div class="org-tools">
    <input class="input" type="search" placeholder="Cari nama atau jabatan…" data-org-search aria-label="Cari nama atau jabatan">
    <button type="button" class="btn btn-secondary" data-org-zoom="-0.1" aria-label="Perkecil">−</button>
    <button type="button" class="btn btn-secondary" data-org-zoom="0.1" aria-label="Perbesar">+</button>
    <button type="button" class="btn btn-secondary" onclick="print()">Cetak / PDF</button>
    @if (auth()->user()?->role->value === 'admin')<a class="btn btn-primary" href="{{ route('operator.cms.section', 'organisasi') }}">Ubah susunan</a>@endif
</div>
<div class="org-scroll"><div class="org" data-org>
    @forelse ($tree->whereNull('parent_id') as $root)
        @include('public.org-node', ['n' => $root, 'tone' => 'top'])
        @php($staff = $kids($root->id)->where('unit_name', 'Staf')->values())
        @if ($staff->isNotEmpty())
            <div class="org-staff">
                @foreach ($staff as $s)
                    <div>@include('public.org-node', ['n' => $s, 'tone' => 'lead'])
                        <div class="org-row">@foreach ($all($s->id) as $m)@include('public.org-node', ['n' => $m, 'tone' => 'member'])@endforeach</div></div>
                @endforeach
            </div>
        @endif
        <div class="org-divisions">
            @foreach ($kids($root->id)->where('unit_name', '!=', 'Staf') as $d)
                <div class="org-col">@include('public.org-node', ['n' => $d, 'tone' => 'lead'])
                    <div class="org-members">@foreach ($all($d->id) as $m)@include('public.org-node', ['n' => $m, 'tone' => 'member'])@endforeach</div></div>
            @endforeach
        </div>
    @empty
        <p>Struktur organisasi belum dipublikasikan.</p>
    @endforelse
    @if ($advisors->isNotEmpty())
        <fieldset class="org-advisors"><legend>Penasihat</legend>@foreach ($advisors as $a)@include('public.org-node', ['n' => $a, 'tone' => 'advisor'])@endforeach</fieldset>
    @endif
</div></div>
<dialog class="cmdk" data-org-dialog><h2></h2><p></p><form method="dialog"><button class="btn btn-primary">Tutup</button></form></dialog>
@endsection
