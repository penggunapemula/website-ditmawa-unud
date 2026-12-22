@extends('layouts.app')
@section('title', 'Pusat Dokumen')
@section('page', 'documents')
@section('content')
<x-page-header title="Pusat Dokumen" desc="Seluruh dokumen Anda: bukti prestasi dan dokumen PKM yang pernah diunggah." />
<section class="doc-section"><h2><x-icon name="trophy" /> Bukti prestasi</h2>
    <div class="card">@if ($achievementDocs->isEmpty())<x-empty-state icon="trophy" title="Belum ada bukti prestasi" />@else<ul class="doc-list">@foreach ($achievementDocs as $d)<li><span class="doc-ico"><x-icon name="paperclip" /></span><span class="doc-name"><strong>{{ $d->original_name }}</strong><span>{{ $d->achievement->title }}</span></span><a class="btn btn-secondary btn-sm" href="{{ route('prestasi.document.download', $d) }}"><x-icon name="download" /></a></li>@endforeach</ul>@endif</div></section>
<section class="doc-section"><h2><x-icon name="flask" /> Dokumen PKM</h2>
    <div class="card">@if ($pkmDocs->isEmpty())<x-empty-state icon="flask" title="Belum ada dokumen PKM" />@else<ul class="doc-list">@foreach ($pkmDocs as $d)<li><span class="doc-ico"><x-icon name="paperclip" /></span><span class="doc-name"><strong>{{ $d->original_name }}</strong><span>{{ $d->submission->title }}</span></span><a class="btn btn-secondary btn-sm" href="{{ route('pkm.document.download', $d) }}"><x-icon name="download" /></a></li>@endforeach</ul>@endif</div></section>
@endsection
