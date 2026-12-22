@extends('layouts.app')
@section('title', $type->exists ? 'Ubah Jenis Surat' : 'Jenis Surat Baru')
@section('page', 'surat-admin-type-form')
@push('head') @vite(['resources/css/pages/admin.css', 'resources/css/pages/surat-create.css']) @endpush
@section('breadcrumb')<x-breadcrumb :items="['Jenis & Alur' => route('surat.admin.types.index'), ($type->exists ? 'Ubah' : 'Baru') => null]" />@endsection
@section('content')
@php
    $docs = old('documents', $type->exists ? array_map(fn ($d) => ['label' => $d['label'], 'required' => $d['required']], $type->requiredDocuments()) : [['label' => '', 'required' => 1]]);
    $fields = old('fields', $type->exists ? array_map(fn ($f) => ['label' => $f['label'], 'type' => $f['type'], 'required' => $f['required'], 'options' => implode(', ', $f['options'] ?? [])], $type->extraFields()) : []);
@endphp
<x-page-header :title="$type->exists ? 'Ubah: '.$type->name : 'Jenis Surat Baru'" />
<form method="POST" action="{{ $type->exists ? route('surat.admin.types.update', $type) : route('surat.admin.types.store') }}" class="card" style="max-width:60rem">
    @csrf @if ($type->exists) @method('PUT') @endif
    <section class="form-section"><div class="section-title">Informasi dasar</div>
        <div class="form-grid">
            <x-field label="Nama surat" name="name" :value="$type->name" required />
            <x-field label="Kode (untuk nomor surat)" name="code" :value="$type->code" hint="Huruf/angka, mis. SKA" required />
            <div class="full"><x-field label="Deskripsi" name="description" type="textarea" :value="$type->description" /></div>
            <div class="full"><x-field label="Persyaratan (ditampilkan kepada mahasiswa)" name="requirements" type="textarea" :value="$type->requirements" /></div>
            <x-field label="Tujuan pengajuan bawaan" name="default_destination" :value="$type->default_destination" />
            <x-select label="Template surat" name="letter_template_id" :options="$templates->pluck('name', 'id')" :selected="$type->letter_template_id" placeholder="— Template bawaan —" />
            <x-field label="Urutan tampil" name="sort_order" type="number" :value="$type->sort_order ?? 0" />
            <div class="field"><label class="field-label">Status</label><label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $type->is_active))> Aktif (dapat diajukan mahasiswa)</label></div>
        </div></section>
    <section class="form-section"><div class="section-title">Dokumen yang harus diunggah</div>
        <div id="docs">@foreach ($docs as $i => $d)<div class="repeater-row" style="grid-template-columns:1fr auto auto"><input class="input" name="documents[{{ $i }}][label]" value="{{ $d['label'] }}" placeholder="Nama dokumen"><label class="check"><input type="checkbox" name="documents[{{ $i }}][required]" value="1" @checked(! empty($d['required']))> Wajib</label><button type="button" class="icon-btn" data-remove-row aria-label="Hapus"><x-icon name="trash" /></button></div>@endforeach</div>
        <button type="button" class="btn btn-secondary btn-sm" data-add-row="docs"><x-icon name="plus" /> Tambah dokumen</button></section>
    <section class="form-section"><div class="section-title">Formulir tambahan</div>
        <div id="fields">@foreach ($fields as $i => $f)<div class="repeater-row"><input class="input" name="fields[{{ $i }}][label]" value="{{ $f['label'] }}" placeholder="Label isian"><select class="select" name="fields[{{ $i }}][type]">@foreach (['text' => 'Teks', 'textarea' => 'Teks panjang', 'date' => 'Tanggal', 'number' => 'Angka', 'select' => 'Pilihan'] as $v => $l)<option value="{{ $v }}" @selected(($f['type'] ?? 'text') === $v)>{{ $l }}</option>@endforeach</select><label class="check"><input type="checkbox" name="fields[{{ $i }}][required]" value="1" @checked(! empty($f['required']))> Wajib</label><button type="button" class="icon-btn" data-remove-row aria-label="Hapus"><x-icon name="trash" /></button><input class="input" style="grid-column:1/-1" name="fields[{{ $i }}][options]" value="{{ $f['options'] ?? '' }}" placeholder="Opsi pilihan dipisah koma (khusus tipe Pilihan)"></div>@endforeach</div>
        <button type="button" class="btn btn-secondary btn-sm" data-add-row="fields"><x-icon name="plus" /> Tambah isian</button>
        <p class="field-hint">Isian tambahan dapat dipakai di template sebagai <code>@{{extra.kunci}}</code> (kunci dibuat dari label).</p></section>
    <div class="form-actions"><a href="{{ route('surat.admin.types.index') }}" class="btn btn-ghost">Batal</a><button class="btn btn-primary">Simpan</button></div>
</form>
<script>
document.querySelectorAll('[data-add-row]').forEach(b => b.addEventListener('click', () => {
    const box = document.getElementById(b.dataset.addRow), n = box.children.length, key = b.dataset.addRow;
    const row = document.createElement('div'); row.className = 'repeater-row';
    row.innerHTML = key === 'docs'
        ? `<input class="input" name="documents[${n}][label]" placeholder="Nama dokumen"><label class="check"><input type="checkbox" name="documents[${n}][required]" value="1" checked> Wajib</label><button type="button" class="icon-btn" data-remove-row aria-label="Hapus">✕</button>`
        : `<input class="input" name="fields[${n}][label]" placeholder="Label isian"><select class="select" name="fields[${n}][type]"><option value="text">Teks</option><option value="textarea">Teks panjang</option><option value="date">Tanggal</option><option value="number">Angka</option><option value="select">Pilihan</option></select><label class="check"><input type="checkbox" name="fields[${n}][required]" value="1"> Wajib</label><button type="button" class="icon-btn" data-remove-row aria-label="Hapus">✕</button><input class="input" style="grid-column:1/-1" name="fields[${n}][options]" placeholder="Opsi pilihan dipisah koma (khusus tipe Pilihan)">`;
    if (key === 'docs') row.style.gridTemplateColumns = '1fr auto auto';
    box.appendChild(row);
}));
document.addEventListener('click', e => { const r = e.target.closest('[data-remove-row]'); if (r) r.closest('.repeater-row').remove(); });
</script>
@endsection
