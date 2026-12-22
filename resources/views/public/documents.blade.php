@extends('layouts.public')
@section('title','Dokumen')
@section('content')
<section class="public-page-head"><span>Pusat Dokumen</span><h1>Dokumen Publik</h1></section>
<form class="public-filter" method="get"><input type="search" name="q" value="{{ request('q') }}" placeholder="Cari dokumen"><button class="btn btn-primary">Cari</button></form>
<div class="document-grid">@forelse($documents as $document)<article><div><span>{{ $document->category }}</span><h2>{{ $document->title }}</h2><p>{{ $document->description }}</p></div><a class="btn btn-secondary btn-sm" href="{{ route('public.documents.download',$document) }}">Unduh</a></article>@empty<p class="muted">Belum ada dokumen publik.</p>@endforelse</div>
<div class="public-pagination">{{ $documents->links() }}</div>
@endsection
