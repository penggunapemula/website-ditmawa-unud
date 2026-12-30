@extends('layouts.public')
@section('title', 'Dokumen')
@section('content')
<x-page-head title="Dokumen" lead="Panduan, formulir, dan berkas resmi.">
    <form class="toolbar glass"><label class="sr-only" for="q">Cari</label><input id="q" name="q" value="{{ request('q') }}" placeholder="Judul dokumen">
        <label class="sr-only" for="kategori">Kategori</label><select id="kategori" name="kategori"><option value="">Semua kategori</option>@foreach($categories as $c)<option @selected(request('kategori') === $c)>{{ $c }}</option>@endforeach</select>
        <button class="btn btn-primary">Cari</button></form>
</x-page-head>
<div class="wrap section">
    @if($documents->isEmpty())<x-empty title="Dokumen tidak ditemukan"/>@endif
    <ul class="docs">
        @foreach($documents as $d)@include('public.partials.document', ['d' => $d, 'level' => 'h2'])@endforeach
    </ul>
    {{ $documents->links('pagination') }}
</div>
@endsection
