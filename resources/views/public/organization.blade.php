@extends('layouts.public')
@section('title', 'Struktur Organisasi')
@section('content')
<x-page-head title="Struktur Organisasi" lead="Susunan jabatan di Direktorat Kemahasiswaan."/>
@include('public.partials.about-nav')
<div class="wrap section" data-org>
    @if($positions->isEmpty())
        <x-empty title="Struktur belum dipublikasikan" text="Operator sedang melengkapi data pejabat."/>
    @else
        <div class="toolbar">
            <label class="sr-only" for="org-q">Cari pejabat</label><input id="org-q" type="search" placeholder="Cari nama atau jabatan" data-org-search>
            <button type="button" class="btn btn-ghost" data-zoom="-0.1" aria-label="Perkecil">−</button>
            <button type="button" class="btn btn-ghost" data-zoom="0.1" aria-label="Perbesar">+</button>
            <button type="button" class="btn btn-ghost" data-print><x-icon name="print"/>Cetak</button>
        </div>
        <div class="org" data-drag-scroll tabindex="0"><ul class="org-tree" data-org-tree>
            @foreach($positions->filter(fn ($p) => ! $p->parent_id || ! $positions->contains('id', $p->parent_id)) as $node)@include('public.partials.org-node', ['node' => $node, 'all' => $positions, 'depth' => 0])@endforeach
        </ul></div>
        <dialog class="modal" id="org-modal" aria-labelledby="org-modal-name">
            <button type="button" class="icon-btn" data-close aria-label="Tutup"><x-icon name="x"/></button>
            <img data-org-photo alt="" width="120" height="120" hidden>
            <h2 id="org-modal-name" data-org-name></h2><p data-org-title></p><p data-org-desc></p><p data-org-contact></p>
        </dialog>
    @endif
</div>
@endsection
