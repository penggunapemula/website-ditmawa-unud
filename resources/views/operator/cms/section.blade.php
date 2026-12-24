@extends('layouts.app')
@section('title',$title)
@section('breadcrumb')
<x-breadcrumb :items="[['label'=>'CMS Direktorat'],['label'=>$title]]" />
@endsection
@section('content')
<x-page-header :title="$title" :description="'Kelola '.$title.' yang ditampilkan pada website publik.'" />
<div class="cms-section-grid">
<form class="surface-card cms-form" method="post" action="{{ $edit ? route('operator.cms.update',[$section,$edit->id]) : route('operator.cms.store',$section) }}" enctype="multipart/form-data">
@csrf @if($edit) @method('PUT') @endif
<h2>{{ $edit ? 'Ubah Data' : 'Tambah Data' }}</h2>
<div class="field-grid">
@switch($section)
@case('agenda')
<label>Judul*<input class="input" name="title" value="{{ $edit->title ?? '' }}" required></label>
<label>Lokasi<input class="input" name="location" value="{{ $edit->location ?? '' }}"></label>
<label>Mulai*<input class="input" type="datetime-local" name="start_at" value="{{ optional($edit->start_at ?? null)->format('Y-m-d\TH:i') }}" required></label>
<label>Selesai<input class="input" type="datetime-local" name="end_at" value="{{ optional($edit->end_at ?? null)->format('Y-m-d\TH:i') }}"></label>
<label>URL Pendaftaran<input class="input" type="url" name="registration_url" value="{{ $edit->registration_url ?? '' }}"></label>
<label>Penyelenggara<input class="input" name="organizer" value="{{ $edit->organizer ?? '' }}"></label>
<label>Status<select class="input" name="status"><option value="published" @selected(($edit->status ?? 'published')==='published')>Publikasi</option><option value="draft" @selected(($edit->status ?? '')==='draft')>Draft</option><option value="archived" @selected(($edit->status ?? '')==='archived')>Arsip</option></select></label>
<label class="full">Poster<input class="input" type="file" name="poster" accept="image/png,image/jpeg,image/webp"></label>
<label class="full">Deskripsi<textarea class="input" name="description" rows="5">{{ $edit->description ?? '' }}</textarea></label>
@break
@case('layanan')
<label>Nama*<input class="input" name="name" value="{{ $edit->name ?? '' }}" required></label>
<label>Ikon<input class="input" name="icon" value="{{ $edit->icon ?? '' }}" placeholder="trophy"></label>
<label>Urutan<input class="input" type="number" name="sort_order" value="{{ $edit->sort_order ?? 0 }}"></label>
<label>URL Eksternal<input class="input" type="url" name="external_url" value="{{ $edit->external_url ?? '' }}"></label>
<label class="full">Ringkasan<textarea class="input" name="short_description" rows="3">{{ $edit->short_description ?? '' }}</textarea></label>
<label class="full">Deskripsi<textarea class="input" name="content" rows="5">{{ $edit->content ?? '' }}</textarea></label>
<label>Persyaratan<textarea class="input" name="requirements" rows="4">{{ $edit->requirements ?? '' }}</textarea></label>
<label>Prosedur<textarea class="input" name="procedure" rows="4">{{ $edit->procedure ?? '' }}</textarea></label>
<label class="full">Gambar<input class="input" type="file" name="image" accept="image/png,image/jpeg,image/webp"></label>
<label><input type="checkbox" name="is_active" value="1" @checked($edit?->is_active ?? true)> Aktif</label>
@break
@case('tautan')
<label>Nama*<input class="input" name="name" value="{{ $edit->name ?? '' }}" required></label>
<label>Kategori<input class="input" name="category" value="{{ $edit->category ?? 'portal' }}"></label>
<label>URL*<input class="input" type="url" name="url" value="{{ $edit->url ?? '' }}" required></label>
<label>Target<select class="input" name="target"><option value="_blank" @selected(($edit->target ?? '_blank')==='_blank')>Tab baru</option><option value="_self" @selected(($edit->target ?? '')==='_self')>Tab sama</option></select></label>
<label>Urutan<input class="input" type="number" name="sort_order" value="{{ $edit->sort_order ?? 0 }}"></label>
<label>Logo<input class="input" type="file" name="logo" accept="image/png,image/jpeg,image/webp"></label>
<label class="full">Deskripsi<textarea class="input" name="description" rows="3">{{ $edit->description ?? '' }}</textarea></label>
<label><input type="checkbox" name="is_active" value="1" @checked($edit?->is_active ?? true)> Aktif</label>
@break
@case('organisasi')
<label>Nama*<input class="input" name="name" value="{{ $edit->name ?? '' }}" required></label>
<label>Jabatan*<input class="input" name="title" value="{{ $edit->title ?? '' }}" required></label>
<label>Unit<input class="input" name="unit_name" value="{{ $edit->unit_name ?? '' }}"></label>
<label>Atasan<select class="input" name="parent_id"><option value="">Tidak ada</option>@foreach($items as $item)<option value="{{ $item->id }}" @selected(($edit->parent_id ?? null)===$item->id)>{{ $item->title }} - {{ $item->name }}</option>@endforeach</select></label>
<label>Email<input class="input" type="email" name="email" value="{{ $edit->email ?? '' }}"></label>
<label>Telepon<input class="input" name="phone" value="{{ $edit->phone ?? '' }}"></label>
<label>Urutan<input class="input" type="number" name="sort_order" value="{{ $edit->sort_order ?? 0 }}"></label>
<label>Foto<input class="input" type="file" name="photo" accept="image/png,image/jpeg,image/webp"></label>
<label class="full">Deskripsi<textarea class="input" name="description" rows="4">{{ $edit->description ?? '' }}</textarea></label>
<label><input type="checkbox" name="is_active" value="1" @checked($edit?->is_active ?? true)> Aktif</label>
@break
@case('galeri')
<label>Judul Album*<input class="input" name="title" value="{{ $edit->title ?? '' }}" required></label>
<label>Tanggal Kegiatan<input class="input" type="date" name="event_date" value="{{ optional($edit->event_date ?? null)->format('Y-m-d') }}"></label>
<label class="full">Deskripsi<textarea class="input" name="description" rows="4">{{ $edit->description ?? '' }}</textarea></label>
<label class="full">Cover<input class="input" type="file" name="cover_image" accept="image/png,image/jpeg,image/webp"></label>
<label class="full">Foto Album (maks. 20)<input class="input" type="file" name="images[]" accept="image/png,image/jpeg,image/webp" multiple></label>
<label><input type="checkbox" name="is_published" value="1" @checked($edit?->is_published ?? true)> Publikasi</label>
@break
@case('dokumen')
<label>Judul*<input class="input" name="title" value="{{ $edit->title ?? '' }}" required></label>
<label>Kategori<input class="input" name="category" value="{{ $edit->category ?? 'umum' }}"></label>
<label class="full">File @if(!$edit)* wajib saat membuat @else boleh kosong saat mengubah @endif<input class="input" type="file" name="file" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx" @if(!$edit) required @endif></label>
<label class="full">Deskripsi<textarea class="input" name="description" rows="4">{{ $edit->description ?? '' }}</textarea></label>
<label><input type="checkbox" name="is_public" value="1" @checked($edit?->is_public ?? true)> Dokumen publik</label>
@break
@case('faq')
<label>Pertanyaan*<input class="input" name="question" value="{{ $edit->question ?? '' }}" required></label>
<label>Kategori<input class="input" name="category" value="{{ $edit->category ?? 'umum' }}"></label>
<label>Urutan<input class="input" type="number" name="sort_order" value="{{ $edit->sort_order ?? 0 }}"></label>
<label class="full">Jawaban*<textarea class="input" name="answer" rows="5" required>{{ $edit->answer ?? '' }}</textarea></label>
<label><input type="checkbox" name="is_active" value="1" @checked($edit?->is_active ?? true)> Aktif</label>
@break
@case('banner')
<label>Judul*<input class="input" name="title" value="{{ $edit->title ?? '' }}" required></label>
<label>Subtitle<textarea class="input" name="subtitle" rows="3">{{ $edit->subtitle ?? '' }}</textarea></label>
<label>Teks Tombol<input class="input" name="button_text" value="{{ $edit->button_text ?? '' }}"></label>
<label>URL Tombol<input class="input" type="url" name="button_url" value="{{ $edit->button_url ?? '' }}"></label>
<label>Urutan<input class="input" type="number" name="sort_order" value="{{ $edit->sort_order ?? 0 }}"></label>
<label>Mulai<input class="input" type="datetime-local" name="starts_at" value="{{ optional($edit->starts_at ?? null)->format('Y-m-d\TH:i') }}"></label>
<label>Selesai<input class="input" type="datetime-local" name="ends_at" value="{{ optional($edit->ends_at ?? null)->format('Y-m-d\TH:i') }}"></label>
<label>Gambar<input class="input" type="file" name="image" accept="image/png,image/jpeg,image/webp"></label>
<label><input type="checkbox" name="is_active" value="1" @checked($edit?->is_active ?? true)> Aktif</label>
@break
@case('menu')
<label>Label*<input class="input" name="label" value="{{ $edit->label ?? '' }}" required></label>
<label>URL<input class="input" name="url" value="{{ $edit->url ?? '' }}" placeholder="/berita atau https://..."></label>
<label>Nama Route<input class="input" name="route_name" value="{{ $edit->route_name ?? '' }}" placeholder="public.news.index"></label>
<label>Parent<select class="input" name="parent_id"><option value="">Menu utama</option>@foreach($items as $item)<option value="{{ $item->id }}" @selected(($edit->parent_id ?? null)===$item->id)>{{ $item->label }}</option>@endforeach</select></label>
<label>Urutan<input class="input" type="number" name="sort_order" value="{{ $edit->sort_order ?? 0 }}"></label>
<label><input type="checkbox" name="is_dropdown" value="1" @checked($edit?->is_dropdown ?? false)> Dropdown</label>
<label><input type="checkbox" name="is_active" value="1" @checked($edit?->is_active ?? true)> Aktif</label>
@break
@endswitch
</div>
<div class="form-actions">@if($edit)<a class="btn btn-secondary" href="{{ route('operator.cms.section',$section) }}">Batal</a>@endif<button class="btn btn-primary" type="submit">{{ $edit?'Simpan Perubahan':'Tambah' }}</button></div>
</form>
<div class="surface-card"><h2>Daftar {{ $title }}</h2><div class="cms-list">@forelse($items as $item)<article><div><strong>{{ $item->title ?? $item->name ?? $item->question ?? $item->label ?? '-' }}</strong><span>{{ $item->status ?? ($item->is_active ? 'Aktif' : '') }}</span></div><div><a class="btn btn-secondary btn-sm" href="{{ route('operator.cms.section',[$section,'edit'=>$item->id]) }}">Edit</a><form method="post" action="{{ route('operator.cms.destroy',[$section,$item->id]) }}" data-confirm="Hapus data ini?">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form></div></article>@empty<p>Belum ada data.</p>@endforelse</div><div class="pagination">{{ $items->links() }}</div></div>
</div>
@endsection
