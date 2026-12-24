@extends('layouts.app')
@section('title', $news->exists ? 'Ubah Berita' : 'Tulis Berita')
@section('content')
<div class="op-head"><div><h1>{{ $news->exists ? 'Ubah berita' : 'Tulis berita' }}</h1><p>Cukup isi judul dan isi berita. Sisanya boleh dikosongkan.</p></div><a class="btn btn-secondary" href="{{ route('operator.news.index') }}">Kembali</a></div>
<form class="editor" method="post" data-no-loading data-editor="news-{{ $news->id ?? 'baru' }}" action="{{ $news->exists ? route('operator.news.update', $news) : route('operator.news.store') }}" enctype="multipart/form-data">
    @csrf @if($news->exists) @method('PUT') @endif
    <input type="hidden" name="status" value="{{ old('status', $news->status ?: 'draft') }}">
    <div class="surface-card editor-main">
        <label>Judul<input class="input editor-title" name="title" value="{{ old('title', $news->title) }}" required maxlength="200" data-count></label>
        <span class="label">Isi berita</span>
        <div class="rich-editor" data-rich-editor>
            <div class="rich-editor-toolbar" aria-label="Format tulisan">
                <button type="button" data-command="bold"><b>Tebal</b></button>
                <button type="button" data-command="italic"><i>Miring</i></button>
                <button type="button" data-command="insertUnorderedList">Daftar</button>
                <button type="button" data-command="formatBlock" data-value="h2">Subjudul</button>
                <button type="button" data-command="formatBlock" data-value="p">Paragraf</button>
            </div>
            <div class="rich-editor-area" contenteditable="true" role="textbox" aria-multiline="true" aria-label="Isi berita">{!! old('content', $news->content) !!}</div>
            <textarea name="content" hidden>{{ old('content', $news->content) }}</textarea>
        </div>
        <label>Ringkasan (otomatis bila kosong)<textarea class="input" name="excerpt" rows="3" maxlength="500" data-count>{{ old('excerpt', $news->excerpt) }}</textarea></label>
    </div>
    <aside class="surface-card editor-side">
        <label class="drop">Gambar utama<span>Tarik gambar ke sini atau klik untuk memilih</span><img alt="Pratinjau gambar" data-preview @if($news->featured_image) src="{{ asset('storage/'.$news->featured_image) }}" @else hidden @endif><input type="file" name="featured_image" accept="image/png,image/jpeg,image/webp"></label>
        <label>Kategori<select class="input" name="category_id"><option value="">Tanpa kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $news->category_id) == $category->id)>{{ $category->name }}</option>@endforeach</select></label>
        <label>Jadwal terbit (opsional)<input class="input" type="datetime-local" name="published_at" value="{{ old('published_at', optional($news->published_at)->format('Y-m-d\TH:i')) }}"></label>
        <label class="inline"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $news->is_featured))> Jadikan berita utama</label>
        <details><summary>Pengaturan lanjutan</summary>
            <label>Alamat halaman (slug)<input class="input" name="slug" value="{{ old('slug', $news->slug) }}" maxlength="220"></label>
            <label>Gambar kartu berbeda<input class="input" type="file" name="thumbnail" accept="image/png,image/jpeg,image/webp"></label>
            <label>Keterangan gambar<input class="input" name="image_caption" value="{{ old('image_caption', $news->image_caption) }}"></label>
            <label>Tautan video YouTube atau Vimeo<input class="input" type="url" name="video_url" value="{{ old('video_url', $news->video_url) }}"></label>
            <label>Judul untuk mesin pencari<input class="input" name="seo_title" value="{{ old('seo_title', $news->seo_title) }}"></label>
            <label>Deskripsi untuk mesin pencari<textarea class="input" name="meta_description">{{ old('meta_description', $news->meta_description) }}</textarea></label>
        </details>
    </aside>
    <div class="editor-bar"><span data-saved aria-live="polite"></span>
        <button type="button" class="btn btn-secondary" data-show-preview>Pratinjau</button>
        <button class="btn btn-secondary" data-status="draft">Simpan draf</button>
        <button class="btn btn-primary" data-status="published">Terbitkan</button>
    </div>
</form>
<dialog class="preview-dialog" data-preview-dialog><article><h1></h1><div></div></article><form method="dialog"><button class="btn btn-primary">Tutup pratinjau</button></form></dialog>
@endsection
