@extends('layouts.app')
@section('title', $announcement->exists ? 'Ubah Pengumuman' : 'Pengumuman Baru')
@section('page', 'admin-announcement-form')
@section('breadcrumb')<x-breadcrumb :items="['Pengumuman' => route('admin.announcements.index'), ($announcement->exists ? 'Ubah' : 'Baru') => null]" />@endsection
@section('content')
<x-page-header :title="$announcement->exists ? 'Ubah Pengumuman' : 'Pengumuman Baru'" />
<form method="POST" action="{{ $announcement->exists ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}" class="card card-pad cms-form" style="max-width:64rem" data-no-loading data-editor="announcement-{{ $announcement->id ?? 'baru' }}" enctype="multipart/form-data">
    @csrf @if ($announcement->exists) @method('PUT') @endif
    <x-field label="Judul" name="title" :value="$announcement->title" required />
    <div class="grid-2">
        <x-field label="Nomor pengumuman" name="announcement_number" :value="$announcement->announcement_number" />
        <x-field label="Slug" name="slug" :value="$announcement->slug" />
    </div>
    <x-field label="Ringkasan" name="excerpt" type="textarea" :value="$announcement->excerpt" />
    <x-field label="Isi pengumuman" name="body" type="textarea" :value="$announcement->body" required />
    <div class="grid-2">
        <x-select label="Kategori" name="category" :options="$categories" :selected="$announcement->category" required />
        <x-select label="Prioritas" name="priority" :options="['normal'=>'Normal','important'=>'Penting','urgent'=>'Urgent']" :selected="$announcement->priority" />
        <x-field label="Berakhir pada (opsional)" name="expires_at" type="date" :value="$announcement->expires_at?->toDateString()" />
        <x-field label="Link tambahan" name="external_url" type="url" :value="$announcement->external_url" />
    </div>
    <label class="field"><span>Lampiran</span><input class="input" type="file" name="attachment" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.webp"></label>
    <input type="hidden" name="is_published" value="{{ old('is_published', $announcement->is_published) ? 1 : 0 }}">
    <div class="editor-bar"><span data-saved aria-live="polite"></span>
        <a href="{{ route('admin.announcements.index') }}" class="btn btn-ghost">Batal</a>
        <button class="btn btn-secondary" data-publish="0">Simpan draf</button>
        <button class="btn btn-primary" data-publish="1">Terbitkan</button>
    </div>
</form>
@endsection
