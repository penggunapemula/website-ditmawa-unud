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
        @foreach($documents as $d)
            @php($exists = Storage::disk('public')->exists($d->file_path))
            <li><x-icon name="file-text"/><div><h2>{{ $d->title }}</h2><p>{{ $d->description }}</p><small>{{ $d->category }} · {{ strtoupper(pathinfo($d->original_filename, PATHINFO_EXTENSION)) }} · {{ \App\Support\FileSize::format((int) $d->file_size) }} · {{ $d->published_at?->translatedFormat('d M Y') }} · {{ $d->download_count }} unduhan</small></div>
                @if($exists)
                    <div class="actions">@if($d->mime_type === 'application/pdf')<a class="btn btn-ghost" href="{{ route('public.documents.download', [$d, 'lihat' => 1]) }}" target="_blank">Pratinjau</a>@endif<a class="btn btn-primary" href="{{ route('public.documents.download', $d) }}"><x-icon name="download"/>Unduh</a></div>
                @else<x-badge tone="danger">Berkas tidak tersedia</x-badge>@endif
            </li>
        @endforeach
    </ul>
    {{ $documents->links('pagination') }}
</div>
@endsection
