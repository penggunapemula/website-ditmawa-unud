@extends('layouts.app')
@section('title', $news->exists ? 'Ubah Berita' : 'Tambah Berita')
@section('breadcrumb')
<x-breadcrumb :items="[['label'=>'CMS Direktorat'],['label'=>'Berita','route'=>route('operator.news.index')],['label'=>$news->exists?'Ubah Berita':'Tambah Berita']]" />
@endsection
@section('content')
<x-page-header :title="$news->exists?'Ubah Berita':'Tambah Berita'" description="Publikasikan informasi untuk website Direktorat." />
<form class="surface-card cms-form" method="post" action="{{ $news->exists ? route('operator.news.update',$news) : route('operator.news.store') }}" enctype="multipart/form-data">
@csrf @if($news->exists) @method('PUT') @endif
<div class="field-grid">
<label>Judul Berita*<input class="input" name="title" value="{{ old('title',$news->title) }}" required maxlength="200"></label>
<label>Slug<input class="input" name="slug" value="{{ old('slug',$news->slug) }}" maxlength="220"></label>
<label>Kategori<select class="input" name="category_id"><option value="">Tanpa kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id',$news->category_id)==$category->id)>{{ $category->name }}</option>@endforeach</select></label>
<label>Status<select class="input" name="status"><option value="draft" @selected(old('status',$news->status)==='draft')>Draft</option><option value="published" @selected(old('status',$news->status)==='published')>Publikasi</option><option value="archived" @selected(old('status',$news->status)==='archived')>Arsip</option></select></label>
<label>Ringkasan<textarea class="input" name="excerpt" rows="3">{{ old('excerpt',$news->excerpt) }}</textarea></label>
<label>Tanggal Publikasi<input class="input" type="datetime-local" name="published_at" value="{{ old('published_at', optional($news->published_at)->format('Y-m-d\TH:i')) }}"></label>
<label class="full">Isi Berita*
    <div class="rich-editor" data-rich-editor>
        <div class="rich-editor-toolbar" aria-label="Toolbar editor">
            <button type="button" data-command="bold"><b>B</b></button>
            <button type="button" data-command="italic"><i>I</i></button>
            <button type="button" data-command="insertUnorderedList">Daftar</button>
            <button type="button" data-command="formatBlock" data-value="h2">Judul</button>
            <button type="button" data-command="formatBlock" data-value="p">Paragraf</button>
        </div>
        <div class="rich-editor-area" contenteditable="true" role="textbox" aria-multiline="true">{!! old('content',$news->content) !!}</div>
        <textarea name="content" hidden required>{{ old('content',$news->content) }}</textarea>
    </div>
</label>
<label>Thumbnail<input class="input" type="file" name="thumbnail" accept="image/png,image/jpeg,image/webp"></label>
<label>Featured Image<input class="input" type="file" name="featured_image" accept="image/png,image/jpeg,image/webp"></label>
<label>URL Video (YouTube/Vimeo)<input class="input" type="url" name="video_url" value="{{ old('video_url',$news->video_url) }}" placeholder="https://youtu.be/..."></label>
<p class="full muted">Gambar maksimal 100 MB. Batas server saat ini: {{ ini_get('upload_max_filesize') }} per berkas, {{ ini_get('post_max_size') }} per kiriman.</p>
<label>Caption Gambar<input class="input" name="image_caption" value="{{ old('image_caption',$news->image_caption) }}"></label>
<label>SEO Title<input class="input" name="seo_title" value="{{ old('seo_title',$news->seo_title) }}"></label>
<label>Meta Description<textarea class="input" name="meta_description">{{ old('meta_description',$news->meta_description) }}</textarea></label>
<label><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured',$news->is_featured))> Jadikan featured</label>
</div>
<div class="form-actions"><a class="btn btn-secondary" href="{{ route('operator.news.index') }}">Batal</a><button class="btn btn-primary" type="submit">Simpan Berita</button></div>
</form>
@endsection
