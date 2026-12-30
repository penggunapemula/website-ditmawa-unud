@extends('layouts.app')
@section('title', 'Pustaka Media')
@section('content')
<form method="post" action="{{ route('operator.media.store') }}" enctype="multipart/form-data" class="panel form" data-busy>@csrf
    <div class="dropzone" data-dropzone><label for="files">Unggah berkas</label><input id="files" type="file" name="files[]" multiple required data-max="4194304"><small>Gambar dikompresi otomatis. Maksimal 4 MB per berkas.</small></div><button class="btn btn-primary">Unggah</button>
</form>
<form class="toolbar"><label class="sr-only" for="q">Cari</label><input id="q" name="q" value="{{ request('q') }}" placeholder="Nama berkas"><button class="btn btn-ghost">Cari</button></form>
@if($items->isEmpty())<x-empty title="Pustaka masih kosong"/>@endif
<ul class="media-grid">@foreach($items as $m)<li class="panel">@if(str_starts_with((string) $m->mime, 'image/'))<img src="{{ Storage::url($m->path) }}" alt="" loading="lazy" width="200" height="150">@else<x-icon name="file-text"/>@endif<strong>{{ $m->name }}</strong><small>{{ \App\Support\FileSize::format((int) $m->size) }}</small><div class="actions"><button type="button" class="btn btn-ghost" data-copy="{{ url(Storage::url($m->path)) }}">Salin URL</button><form method="post" action="{{ route('operator.media.destroy', $m) }}" data-confirm="Hapus berkas ini?">@csrf @method('delete')<button class="btn btn-danger-ghost">Hapus</button></form></div></li>@endforeach</ul>
{{ $items->links('pagination') }}
@endsection
