@extends('layouts.app')
@section('title', 'Berita')
@section('content')
@include('operator.partials.list', ['type' => 'berita', 'indexRoute' => 'operator.news.index', 'createRoute' => route('operator.news.create'), 'paginator' => $news,
    'rows' => $news->getCollection()->map(fn ($n) => ['id' => $n->id, 'title' => $n->title, 'image' => $n->thumbnail,
        'meta' => ($n->category?->name ?? 'Tanpa kategori').' · diubah '.$n->updated_at->diffForHumans(),
        'live' => $n->status === 'published', 'state' => $n->trashed() ? 'Sampah' : ['draft' => 'Draf', 'published' => 'Terbit', 'archived' => 'Arsip'][$n->status] ?? $n->status,
        'edit' => $n->trashed() ? '' : route('operator.news.edit', $n), 'destroy' => $n->trashed() ? '' : route('operator.news.destroy', $n)])])
@endsection
